<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Illuminate\Pagination\LengthAwarePaginator;

abstract class BaseApiController extends Controller
{
    /**
     * Respuesta exitosa estandarizada (HTTP 200 por defecto).
     */
    protected function success(
        mixed $data = null,
        string $message = 'OK',
        int $status = 200,
        array $meta = []
    ): JsonResponse {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data,
            'meta' => $this->buildMeta($meta),
        ], $status);
    }

    /**
     * Respuesta para creación de recursos (HTTP 201).
     */
    protected function created(
        mixed $data = null,
        string $message = 'Recurso creado correctamente.',
        array $meta = []
    ): JsonResponse {
        return $this->success($data, $message, 201, $meta);
    }

    /**
     * Respuesta sin contenido (HTTP 204).
     */
    protected function noContent(): JsonResponse
    {
        return response()->json(null, 204);
    }

    /**
     * Respuesta paginada uniforme compatible con API Resources y paginadores Eloquent.
     */
    protected function paginated(
        LengthAwarePaginator $paginator,
        ?string $resourceClass = null,
        string $message = 'OK',
        array $extraMeta = []
    ): JsonResponse {
        $items = $resourceClass
            ? $resourceClass::collection($paginator->getCollection())
            : $paginator->items();

        $paginationMeta = [
            'pagination' => [
                'current_page' => $paginator->currentPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
                'last_page' => $paginator->lastPage(),
                'from' => $paginator->firstItem(),
                'to' => $paginator->lastItem(),
                'has_more' => $paginator->hasMorePages(),
            ],
        ];

        return $this->success($items, $message, 200, array_merge($paginationMeta, $extraMeta));
    }

    /**
     * Respuesta de error de negocio/validación estandarizada.
     */
    protected function error(
        string $message,
        int $status = 400,
        string $errorCode = 'BAD_REQUEST',
        mixed $errors = null,
        array $meta = []
    ): JsonResponse {
        return response()->json([
            'success' => false,
            'message' => $message,
            'error_code' => $errorCode,
            'errors' => $errors,
            'meta' => $this->buildMeta($meta),
        ], $status);
    }

    /**
     * Helper para normalizar precios en Guaraníes (PYG, sin decimales).
     *
     * @return array{amount: int, currency: string, formatted: string}
     */
    protected function formatPyg(float|int|string|null $amount): array
    {
        $intAmount = (int) round((float) ($amount ?? 0));

        return [
            'amount' => $intAmount,
            'currency' => 'PYG',
            'formatted' => 'Gs. ' . number_format($intAmount, 0, ',', '.'),
        ];
    }

    /**
     * Construye metadatos estándar de la API (versión, moneda base y timestamp ISO-8601).
     */
    private function buildMeta(array $extra = []): array
    {
        return array_merge([
            'api_version' => 'v1',
            'currency' => 'PYG',
            'timestamp' => now()->toIso8601String(),
        ], $extra);
    }
}
