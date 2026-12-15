<?php

namespace App\Exceptions;

use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * The list of the inputs that are never flashed to the session on validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     */
    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            //
        });

        // Respuestas JSON estandarizadas para todas las rutas /api/*
        $this->renderable(function (Throwable $e, Request $request) {
            if (! $request->is('api/*') && ! $request->expectsJson()) {
                return null;
            }

            return $this->renderApiException($e);
        });
    }

    /**
     * Normaliza cualquier excepción HTTP/Dominio en un sobre JSON uniforme.
     */
    protected function renderApiException(Throwable $e)
    {
        $meta = [
            'api_version' => 'v1',
            'timestamp' => now()->toIso8601String(),
        ];

        if ($e instanceof ValidationException) {
            return response()->json([
                'success' => false,
                'message' => 'Los datos enviados no son válidos.',
                'error_code' => 'VALIDATION_ERROR',
                'errors' => $e->errors(),
                'meta' => $meta,
            ], 422);
        }

        if ($e instanceof AuthenticationException) {
            return response()->json([
                'success' => false,
                'message' => 'No autenticado. Inicia sesión o proporciona un token válido.',
                'error_code' => 'UNAUTHENTICATED',
                'errors' => null,
                'meta' => $meta,
            ], 401);
        }

        if ($e instanceof AuthorizationException) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage() ?: 'No tienes permisos para realizar esta acción.',
                'error_code' => 'FORBIDDEN',
                'errors' => null,
                'meta' => $meta,
            ], 403);
        }

        if ($e instanceof ModelNotFoundException || $e instanceof NotFoundHttpException) {
            return response()->json([
                'success' => false,
                'message' => 'El recurso solicitado no fue encontrado.',
                'error_code' => 'NOT_FOUND',
                'errors' => null,
                'meta' => $meta,
            ], 404);
        }

        if ($e instanceof MethodNotAllowedHttpException) {
            return response()->json([
                'success' => false,
                'message' => 'Método HTTP no permitido para este endpoint.',
                'error_code' => 'METHOD_NOT_ALLOWED',
                'errors' => null,
                'meta' => $meta,
            ], 405);
        }

        if ($e instanceof ThrottleRequestsException) {
            return response()->json([
                'success' => false,
                'message' => 'Demasiadas peticiones. Intenta nuevamente en unos momentos.',
                'error_code' => 'TOO_MANY_REQUESTS',
                'errors' => null,
                'meta' => $meta,
            ], 429, $e->getHeaders());
        }

        if ($e instanceof HttpExceptionInterface) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage() ?: 'Error en la petición.',
                'error_code' => 'HTTP_ERROR_' . $e->getStatusCode(),
                'errors' => null,
                'meta' => $meta,
            ], $e->getStatusCode(), $e->getHeaders());
        }

        $payload = [
            'success' => false,
            'message' => config('app.debug')
                ? $e->getMessage()
                : 'Ocurrió un error interno en el servidor.',
            'error_code' => 'INTERNAL_SERVER_ERROR',
            'errors' => null,
            'meta' => $meta,
        ];

        if (config('app.debug')) {
            $payload['debug'] = [
                'exception' => get_class($e),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ];
        }

        return response()->json($payload, 500);
    }
}
