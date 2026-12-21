<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreStockReceiptRequest;
use App\Models\ArchiveAllocation;
use App\Models\Book;
use App\Models\StockMovement;
use App\Models\StockReceipt;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockReceiptController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = StockReceipt::with(['book', 'receiver', 'archiveAllocation']);

        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(function ($q) use ($search): void {
                $q->where('receipt_code', 'like', "%{$search}%")
                    ->orWhere('delivery_note_number', 'like', "%{$search}%")
                    ->orWhereHas('book', fn ($bq) => $bq->where('title', 'like', "%{$search}%"));
            });
        }

        $receipts = $query->latest()->paginate($request->integer('per_page', 15));

        return $this->successResponse($receipts, 'Daftar surat terima berhasil diambil.');
    }

    public function store(StoreStockReceiptRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $receipt = DB::transaction(function () use ($validated, $request): StockReceipt {
            $receiptCode = $this->generateMonthlyCode(StockReceipt::class, 'receipt_code', 'TM');
            $expectedQty = (int) $validated['expected_qty'];
            $physicalQty = (int) $validated['physical_qty'];
            $discrepancy = $physicalQty - $expectedQty;
            $status = $discrepancy === 0 ? 'received' : 'mismatch';

            $receipt = StockReceipt::create([
                'receipt_code' => $receiptCode,
                'delivery_note_number' => $validated['delivery_note_number'],
                'book_id' => $validated['book_id'],
                'received_by' => $request->user()->id,
                'source' => $validated['source'],
                'received_date' => $validated['received_date'],
                'expected_qty' => $expectedQty,
                'physical_qty' => $physicalQty,
                'discrepancy' => $discrepancy,
                'promo_bonus_qty' => (int) ($validated['promo_bonus_qty'] ?? 0),
                'status' => $status,
                'notes' => $validated['notes'] ?? null,
            ]);

            if ($status === 'received') {
                $book = Book::lockForUpdate()->findOrFail($receipt->book_id);
                $stockBefore = $book->stock;
                $stockAfterIn = $stockBefore + $physicalQty;

                StockMovement::create([
                    'book_id' => $book->id,
                    'user_id' => $request->user()->id,
                    'type' => 'in',
                    'qty_change' => $physicalQty,
                    'stock_before' => $stockBefore,
                    'stock_after' => $stockAfterIn,
                    'reference_type' => StockReceipt::class,
                    'reference_id' => $receipt->id,
                    'notes' => "Penerimaan stok dari {$receipt->source} ({$receipt->receipt_code})",
                ]);

                $finalStock = $stockAfterIn;
                $hasArchive = ArchiveAllocation::where('book_id', $book->id)->exists();

                if (! $hasArchive && $physicalQty >= 4) {
                    $archiveAllocation = ArchiveAllocation::create([
                        'book_id' => $book->id,
                        'stock_receipt_id' => $receipt->id,
                        'internal_qty' => 1,
                        'perpusnas_qty' => 3,
                        'status' => 'allocated',
                    ]);

                    $stockAfterArchive = $stockAfterIn - 4;

                    StockMovement::create([
                        'book_id' => $book->id,
                        'user_id' => $request->user()->id,
                        'type' => 'archive',
                        'qty_change' => -4,
                        'stock_before' => $stockAfterIn,
                        'stock_after' => $stockAfterArchive,
                        'reference_type' => ArchiveAllocation::class,
                        'reference_id' => $archiveAllocation->id,
                        'notes' => "Alokasi arsip wajib (1 internal + 3 Perpusnas) dari {$receipt->receipt_code}",
                    ]);

                    $finalStock = $stockAfterArchive;
                }

                $book->update(['stock' => $finalStock]);
            }

            return $receipt->load(['book', 'receiver', 'archiveAllocation']);
        });

        return $this->successResponse($receipt, 'Surat terima berhasil dicatat.', 201);
    }
}
