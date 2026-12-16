<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UploadController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        abort_unless($request->user()?->role === 'admin', 403);

        $request->validate([
            'file' => ['required', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'mimetypes:image/jpeg,image/png,image/webp', 'max:3072'],
        ], [
            'file.required' => 'Debes seleccionar una imagen para subir.',
            'file.image' => 'El archivo debe ser una imagen válida.',
            'file.mimes' => 'Solo se permiten formatos JPG, JPEG, PNG o WEBP.',
            'file.mimetypes' => 'El contenido del archivo no corresponde a una imagen válida.',
            'file.max' => 'La imagen no puede superar los 3 MB.',
        ]);

        // Verificación binaria real de cabecera de imagen (bloquea scripts/PHP renombrados a .jpg)
        $uploaded = $request->file('file');
        $imageInfo = @getimagesize($uploaded->getRealPath());
        if ($imageInfo === false || ! in_array($imageInfo[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP], true)) {
            return response()->json([
                'message' => 'El contenido del archivo no corresponde a una imagen válida.',
                'errors' => ['file' => ['El contenido del archivo no corresponde a una imagen válida.']],
            ], 422);
        }

        $path = $uploaded->store('cms', 'public');

        return response()->json([
            'url' => asset('storage/' . $path),
        ]);
    }
}
