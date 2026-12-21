<?php

namespace App\Http\Controllers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;

abstract class Controller
{
    protected function successResponse(mixed $data = null, string $message = 'Berhasil.', int $status = 200): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data,
        ], $status);
    }

    protected function errorResponse(string $message, int $status = 400, mixed $errors = null): JsonResponse
    {
        $payload = [
            'success' => false,
            'message' => $message,
        ];

        if ($errors !== null) {
            $payload['errors'] = $errors;
        }

        return response()->json($payload, $status);
    }

    /**
     * Generate a unique monthly sequential code (e.g. TM-2612-001).
     *
     * @param  class-string<Model>  $modelClass
     */
    protected function generateMonthlyCode(string $modelClass, string $column, string $prefix): string
    {
        $monthPrefix = $prefix.'-'.now()->format('ym').'-';

        $lastCode = $modelClass::query()
            ->where($column, 'like', $monthPrefix.'%')
            ->lockForUpdate()
            ->orderByDesc($column)
            ->value($column);

        $nextNumber = $lastCode ? ((int) substr($lastCode, -3)) + 1 : 1;

        return $monthPrefix.str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);
    }
}
