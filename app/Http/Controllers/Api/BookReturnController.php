<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBookReturnRequest;
use App\Http\Requests\UpdateBookReturnStatusRequest;
use App\Models\Book;
use App\Models\BookReturn;
use App\Models\StockMovement;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class BookReturnController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = BookReturn::with(['book', 'shipment', 'recorder']);

        if ($request->filled('replacement_status')) {
            $query->where('replacement_status', $request->string('replacement_status')->toString());
        }

        if ($request->filled('issue_type')) {
            $query->where('issue_type', $request->string('issue_type')->toString());
        }

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(function ($q) use ($search): void {
                $q->where('description', 'like', "%{$search}%")
                    ->orWhereHas('book', fn ($bq) => $bq
                        ->where('title', 'like', "%{$search}%")
                        ->orWhere('code', 'like', "%{$search}%"));
            });
        }

        $returns = $query->latest()
            ->paginate($request->integer('per_page', 15))
            ->through(fn (BookReturn $return): BookReturn => $this->appendPhotoUrl($return));

        return $this->successResponse($returns, 'Daftar retur & komplain berhasil diambil.');
    }

    public function store(StoreBookReturnRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $photoPath = $request->hasFile('photo')
            ? $request->file('photo')->store('returns', 'public')
            : null;

        $bookReturn = BookReturn::create([
            'book_id' => $validated['book_id'],
            'shipment_id' => $validated['shipment_id'] ?? null,
            'recorded_by' => $request->user()->id,
            'qty' => (int) $validated['qty'],
            'issue_type' => $validated['issue_type'],
            'description' => $validated['description'],
            'photo_path' => $photoPath,
            'replacement_status' => 'open',
        ]);

        return $this->successResponse(
            $this->appendPhotoUrl($bookReturn->load(['book', 'shipment', 'recorder'])),
            'Laporan retur & komplain berhasil dicatat.',
            201,
        );
    }

    public function updateStatus(UpdateBookReturnStatusRequest $request, BookReturn $bookReturn): JsonResponse
    {
        $newStatus = $request->validated('replacement_status');
        $wasReplaced = $bookReturn->replacement_status === 'replaced';

        DB::transaction(function () use ($bookReturn, $newStatus, $wasReplaced, $request): void {
            if ($newStatus === 'replaced' && ! $wasReplaced) {
                $book = Book::lockForUpdate()->findOrFail($bookReturn->book_id);
                $stockBefore = $book->stock;
                $stockAfter = $stockBefore + $bookReturn->qty;

                $book->update(['stock' => $stockAfter]);

                StockMovement::create([
                    'book_id' => $book->id,
                    'user_id' => $request->user()->id,
                    'type' => 'return',
                    'qty_change' => $bookReturn->qty,
                    'stock_before' => $stockBefore,
                    'stock_after' => $stockAfter,
                    'reference_type' => BookReturn::class,
                    'reference_id' => $bookReturn->id,
                    'notes' => "Penggantian stok retur buku #{$bookReturn->id}",
                ]);
            }

            $bookReturn->update(['replacement_status' => $newStatus]);
        });

        return $this->successResponse(
            $this->appendPhotoUrl($bookReturn->fresh(['book', 'shipment', 'recorder'])),
            'Status retur berhasil diperbarui.',
        );
    }

    private function appendPhotoUrl(BookReturn $bookReturn): BookReturn
    {
        $bookReturn->setAttribute(
            'photo_url',
            $bookReturn->photo_path ? Storage::disk('public')->url($bookReturn->photo_path) : null,
        );

        return $bookReturn;
    }
}
