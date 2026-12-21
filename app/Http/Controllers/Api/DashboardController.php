<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ArchiveAllocation;
use App\Models\Book;
use App\Models\BookReturn;
use App\Models\PrintQuotaRevision;
use App\Models\Shipment;
use App\Models\StockMovement;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    public function index(): JsonResponse
    {
        $data = [
            'books' => [
                'total_titles' => Book::count(),
                'total_stock' => (int) Book::sum('stock'),
                'reguler_count' => Book::where('print_type', 'reguler')->count(),
                'pod_count' => Book::where('print_type', 'pod')->count(),
                'low_stock_count' => Book::whereColumn('stock', '<=', 'min_stock')->count(),
            ],
            'shipments' => [
                'hold_count' => Shipment::where('status', 'hold')->count(),
                'ready_count' => Shipment::where('status', 'ready')->count(),
                'shipped_count' => Shipment::where('status', 'shipped')->count(),
            ],
            'returns' => [
                'open_count' => BookReturn::where('replacement_status', 'open')->count(),
                'in_process_count' => BookReturn::where('replacement_status', 'in_process')->count(),
                'replaced_count' => BookReturn::where('replacement_status', 'replaced')->count(),
            ],
            'print_quota_revisions' => [
                'pending_count' => PrintQuotaRevision::where('status', 'pending')->count(),
            ],
            'archives' => [
                'allocated_count' => ArchiveAllocation::where('status', 'allocated')->count(),
                'handed_over_count' => ArchiveAllocation::where('status', 'handed_over')->count(),
            ],
            'low_stock_books' => Book::whereColumn('stock', '<=', 'min_stock')
                ->orderByRaw('(CAST(stock AS SIGNED) - CAST(min_stock AS SIGNED)) asc')
                ->limit(5)
                ->get(['id', 'code', 'title', 'stock', 'min_stock', 'print_type']),
            'recent_movements' => StockMovement::with([
                'book:id,code,title',
                'user:id,name,role',
            ])
                ->latest()
                ->limit(10)
                ->get(),
        ];

        return $this->successResponse($data, 'Ringkasan dashboard berhasil diambil.');
    }
}
