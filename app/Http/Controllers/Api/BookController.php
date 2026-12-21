<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBookRequest;
use App\Http\Requests\UpdateBookRequest;
use App\Models\Book;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Book::with('category');

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->integer('category_id'));
        }

        if ($request->filled('print_type')) {
            $query->where('print_type', $request->string('print_type')->toString());
        }

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(function ($q) use ($search): void {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%")
                    ->orWhere('isbn', 'like', "%{$search}%")
                    ->orWhere('author', 'like', "%{$search}%");
            });
        }

        $books = $query->latest()->paginate($request->integer('per_page', 15));

        return $this->successResponse($books, 'Daftar buku berhasil diambil.');
    }

    public function show(Book $book): JsonResponse
    {
        $book->load([
            'category',
            'stockMovements' => fn ($query) => $query->latest()->limit(10),
        ]);

        return $this->successResponse($book, 'Detail buku berhasil diambil.');
    }

    public function store(StoreBookRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $book = Book::create([
            ...$validated,
            'stock' => $validated['stock'] ?? 0,
            'min_stock' => $validated['min_stock'] ?? 10,
        ]);

        return $this->successResponse(
            $book->load('category'),
            'Buku berhasil ditambahkan.',
            201,
        );
    }

    public function update(UpdateBookRequest $request, Book $book): JsonResponse
    {
        $book->update($request->validated());

        return $this->successResponse(
            $book->fresh('category'),
            'Data buku berhasil diperbarui.',
        );
    }

    public function destroy(Book $book): JsonResponse
    {
        $hasTransactions = $book->stockReceipts()->exists()
            || $book->shipments()->exists()
            || $book->stockMovements()->exists();

        if ($hasTransactions) {
            return $this->errorResponse(
                'Buku tidak dapat dihapus karena sudah memiliki riwayat transaksi.',
                422,
            );
        }

        $book->delete();

        return $this->successResponse(null, 'Buku berhasil dihapus.');
    }
}
