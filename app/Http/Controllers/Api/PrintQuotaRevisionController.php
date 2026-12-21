<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePrintQuotaRevisionRequest;
use App\Http\Requests\UpdatePrintQuotaRevisionStatusRequest;
use App\Models\PrintQuotaRevision;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PrintQuotaRevisionController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = PrintQuotaRevision::with(['book', 'requester']);

        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }

        if ($request->filled('book_id')) {
            $query->where('book_id', $request->integer('book_id'));
        }

        $revisions = $query->latest()->paginate($request->integer('per_page', 15));

        return $this->successResponse($revisions, 'Daftar revisi kuota cetak berhasil diambil.');
    }

    public function store(StorePrintQuotaRevisionRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $revision = PrintQuotaRevision::create([
            'book_id' => $validated['book_id'],
            'requested_by' => $request->user()->id,
            'additional_qty' => (int) $validated['additional_qty'],
            'reason' => $validated['reason'],
            'status' => 'pending',
        ]);

        return $this->successResponse(
            $revision->load(['book', 'requester']),
            'Pengajuan revisi kuota cetak berhasil dibuat.',
            201,
        );
    }

    public function updateStatus(
        UpdatePrintQuotaRevisionStatusRequest $request,
        PrintQuotaRevision $printQuotaRevision,
    ): JsonResponse {
        if ($printQuotaRevision->status !== 'pending') {
            return $this->errorResponse('Revisi kuota cetak ini sudah diproses sebelumnya.', 422);
        }

        $printQuotaRevision->update([
            'status' => $request->validated('status'),
        ]);

        return $this->successResponse(
            $printQuotaRevision->fresh(['book', 'requester']),
            'Status revisi kuota cetak berhasil diperbarui.',
        );
    }
}
