<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreShipmentRequest;
use App\Http\Requests\UpdateTrackingRequest;
use App\Models\Book;
use App\Models\Shipment;
use App\Models\StockMovement;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ShipmentController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Shipment::with(['book', 'creator', 'approver', 'shipper']);

        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }

        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->string('payment_status')->toString());
        }

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(function ($q) use ($search): void {
                $q->where('shipment_code', 'like', "%{$search}%")
                    ->orWhere('destination', 'like', "%{$search}%")
                    ->orWhere('tracking_number', 'like', "%{$search}%")
                    ->orWhereHas('book', fn ($bq) => $bq->where('title', 'like', "%{$search}%"));
            });
        }

        $shipments = $query->latest()->paginate($request->integer('per_page', 15));

        return $this->successResponse($shipments, 'Daftar pengiriman berhasil diambil.');
    }

    public function store(StoreShipmentRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $shipment = DB::transaction(function () use ($validated, $request): Shipment {
            $shipmentCode = $this->generateMonthlyCode(Shipment::class, 'shipment_code', 'TK');

            $shipment = Shipment::create([
                'shipment_code' => $shipmentCode,
                'book_id' => $validated['book_id'],
                'created_by' => $request->user()->id,
                'destination' => $validated['destination'],
                'qty' => (int) $validated['qty'],
                'promo_bonus_qty' => (int) ($validated['promo_bonus_qty'] ?? 0),
                'shipment_date' => $validated['shipment_date'],
                'payment_status' => 'unpaid',
                'status' => 'hold',
                'notes' => $validated['notes'] ?? null,
            ]);

            return $shipment->load(['book', 'creator', 'approver', 'shipper']);
        });

        return $this->successResponse($shipment, 'Pengiriman berhasil dibuat dengan status hold.', 201);
    }

    public function approve(Request $request, Shipment $shipment): JsonResponse
    {
        if ($shipment->status === 'shipped') {
            return $this->errorResponse('Pengiriman yang sudah dikirim tidak dapat disetujui.', 422);
        }

        $shipment->update([
            'payment_status' => 'paid',
            'status' => 'ready',
            'approved_by' => $request->user()->id,
            'approved_at' => now(),
        ]);

        return $this->successResponse(
            $shipment->fresh(['book', 'creator', 'approver', 'shipper']),
            'Pengiriman berhasil disetujui dan siap dikirim.',
        );
    }

    public function tracking(UpdateTrackingRequest $request, Shipment $shipment): JsonResponse
    {
        if ($shipment->status !== 'ready' || $shipment->payment_status !== 'paid') {
            return $this->errorResponse(
                'Pengiriman masih berstatus hold atau ongkos kirim belum lunas.',
                403,
            );
        }

        $validated = $request->validated();

        $result = DB::transaction(function () use ($shipment, $validated, $request): JsonResponse|Shipment {
            $book = Book::lockForUpdate()->findOrFail($shipment->book_id);

            if ($book->stock < $shipment->qty) {
                return $this->errorResponse('Stok buku tidak mencukupi.', 422);
            }

            $stockBefore = $book->stock;
            $stockAfter = $stockBefore - $shipment->qty;

            $book->update(['stock' => $stockAfter]);

            StockMovement::create([
                'book_id' => $book->id,
                'user_id' => $request->user()->id,
                'type' => 'out',
                'qty_change' => -$shipment->qty,
                'stock_before' => $stockBefore,
                'stock_after' => $stockAfter,
                'reference_type' => Shipment::class,
                'reference_id' => $shipment->id,
                'notes' => "Pengiriman ke {$shipment->destination} ({$shipment->shipment_code})",
            ]);

            $shipment->update([
                'status' => 'shipped',
                'tracking_number' => $validated['tracking_number'],
                'check_title' => true,
                'check_qty' => true,
                'check_condition' => true,
                'shipped_by' => $request->user()->id,
                'shipped_at' => now(),
            ]);

            return $shipment->fresh(['book', 'creator', 'approver', 'shipper']);
        });

        if ($result instanceof JsonResponse) {
            return $result;
        }

        return $this->successResponse($result, 'Nomor resi berhasil diperbarui dan pengiriman ditandai terkirim.');
    }
}
