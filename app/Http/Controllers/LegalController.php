<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class LegalController extends Controller
{
    /**
     * Política de Privacidad pública (no requiere autenticación).
     * URL oficial para Google Play Console: https://zc.soteweb.com/privacidad
     */
    public function privacy(): View
    {
        return view('legal.privacy');
    }

    /**
     * Instrucciones públicas de eliminación de cuenta y datos personales.
     * URL oficial para Google Play Console: https://zc.soteweb.com/eliminar-cuenta
     */
    public function accountDeletion(): View
    {
        return view('legal.account-deletion');
    }

    /**
     * Términos y Condiciones de Uso del servicio (Web y App Android).
     */
    public function terms(): View
    {
        return view('legal.terms');
    }

    /**
     * Política de Devoluciones, Cancelaciones y Reembolsos.
     */
    public function refunds(): View
    {
        return view('legal.refunds');
    }

    /**
     * Política de Cookies y Almacenamiento Local.
     */
    public function cookies(): View
    {
        return view('legal.cookies');
    }
}
