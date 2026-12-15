<?php

namespace App\Http\Controllers;

use App\Models\SubscriptionRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SubscriptionProofController extends Controller
{
    /**
     * Sirve el comprobante de pago de una suscripción únicamente al administrador
     * o al dueño de la tienda correspondiente (evita exposición pública de vouchers).
     */
    public function show(Request $request, SubscriptionRequest $subscriptionRequest): StreamedResponse
    {
        $user = $request->user();
        $subscriptionRequest->loadMissing('store:id,owner_id');

        $isAdmin = $user && $user->role === 'admin';
        $isOwner = $user && $subscriptionRequest->store && $subscriptionRequest->store->owner_id === $user->id;

        abort_unless($isAdmin || $isOwner, 403, 'No tienes permiso para ver este comprobante.');

        $path = $subscriptionRequest->proof_path;
        abort_if(! $path, 404, 'Comprobante no encontrado.');

        // Prioriza disco privado ('local'); mantiene compatibilidad con comprobantes legacy en 'public'
        if (Storage::disk('local')->exists($path)) {
            return Storage::disk('local')->response($path);
        }

        if (Storage::disk('public')->exists($path)) {
            return Storage::disk('public')->response($path);
        }

        abort(404, 'El archivo del comprobante no existe.');
    }
}
