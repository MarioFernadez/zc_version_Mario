<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class AppDownloadController extends Controller
{
    private const APK_RELATIVE_PATH = 'downloads/ZonaCompras.apk';

    /**
     * Página pública con botón de descarga e instrucciones paso a paso para Android.
     */
    public function index(): View
    {
        $apkFullPath = public_path(self::APK_RELATIVE_PATH);
        $apkAvailable = file_exists($apkFullPath);
        $apkSizeMb = $apkAvailable
            ? number_format(filesize($apkFullPath) / 1048576, 1, ',', '.')
            : null;
        $apkUpdatedAt = $apkAvailable
            ? date('d/m/Y', filemtime($apkFullPath))
            : null;

        return view('app-download', [
            'apkAvailable' => $apkAvailable,
            'apkSizeMb' => $apkSizeMb,
            'apkUpdatedAt' => $apkUpdatedAt,
            'apkVersion' => '1.1',
        ]);
    }

    /**
     * Descarga directa del archivo APK con encabezados Android correctos.
     */
    public function download(): BinaryFileResponse|Response
    {
        $apkFullPath = public_path(self::APK_RELATIVE_PATH);

        if (! file_exists($apkFullPath)) {
            abort(404, 'El archivo APK de ZonaCompras aún no está disponible para descarga.');
        }

        return response()->download($apkFullPath, 'ZonaCompras.apk', [
            'Content-Type' => 'application/vnd.android.package-archive',
            'Cache-Control' => 'no-cache, must-revalidate',
        ]);
    }
}
