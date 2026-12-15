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
            'file' => ['required', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
        ], [
            'file.required' => 'Debes seleccionar una imagen para subir.',
            'file.image' => 'El archivo debe ser una imagen válida.',
            'file.mimes' => 'Solo se permiten formatos JPG, JPEG, PNG o WEBP.',
            'file.max' => 'La imagen no puede superar los 3 MB.',
        ]);

        $path = $request->file('file')->store('cms', 'public');

        return response()->json([
            'url' => asset('storage/' . $path),
        ]);
    }
}
