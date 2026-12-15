<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pages = [
            [
                'title' => 'Quiénes somos',
                'slug' => 'quienes-somos',
                'content' => <<<'HTML'
<div class="bg-gray-50 text-gray-800">
    <section class="relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-b from-indigo-50/30 via-white to-white"></div>
        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 pt-16 pb-10">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div>
                    <span class="inline-flex items-center gap-2 rounded-full bg-indigo-50 text-indigo-600 px-4 py-1.5 text-xs font-black uppercase tracking-widest border border-indigo-100">
                        Directorio + Comparador de precios
                    </span>
                    <h1 class="mt-6 text-4xl sm:text-6xl font-black tracking-tighter text-slate-900 leading-tight">
                        Quiénes somos
                    </h1>
                    <p class="mt-6 text-xl leading-relaxed text-slate-600">
                        Somos una plataforma que conecta a los
                        <strong class="text-slate-900">comercios de Encarnación</strong> con compradores locales
                        y con el público de <strong class="text-slate-900">Argentina</strong>. Brindamos
                        visibilidad confiable, <strong class="text-slate-900">comparación de precios</strong> y
                        contacto directo por <strong class="text-slate-900 font-black">WhatsApp</strong>. No vendemos
                        productos ni gestionamos cobros o envíos.
                    </p>
                    <div class="mt-8 flex flex-wrap items-center gap-3">
                        <div class="inline-flex items-center gap-2 rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-bold shadow-sm text-slate-700">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-indigo-500" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M9 12l2 2 4-4 1.5 1.5L11 17l-4.5-4.5L9 12z" />
                            </svg>
                            Negocios verificados
                        </div>
                        <div class="inline-flex items-center gap-2 rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-bold shadow-sm text-slate-700">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-indigo-500" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M3 4h18v2H3V4zm0 7h18v2H3v-2zm0 7h18v2H3v-2z" />
                            </svg>
                            Listas de precios públicas
                        </div>
                        <div class="inline-flex items-center gap-2 rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-bold shadow-sm text-slate-700">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-indigo-500" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M20 2H4a2 2 0 00-2 2v16l4-4h14a2 2 0 002-2V4a2 2 0 00-2-2z" />
                            </svg>
                            Contacto directo por WhatsApp
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
HTML
                ,
                'meta_description' => 'Conocé más sobre ZonaCompras, el directorio comercial de Encarnación.',
            ],
            [
                'title' => 'Política de Privacidad',
                'slug' => 'politica-de-privacidad',
                'content' => <<<'HTML'
<div class="bg-gray-50 text-gray-800 pb-20">
    <section class="relative overflow-hidden pt-16 pb-12">
        <div class="absolute inset-0 bg-gradient-to-b from-indigo-50/50 via-white to-white"></div>
        <div class="relative mx-auto max-w-4xl px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl sm:text-6xl font-black tracking-tighter text-slate-900 leading-tight mb-8">
                Política de Privacidad
            </h1>
            <p class="text-xl leading-relaxed text-slate-600 max-w-2xl mx-auto">
                En <strong class="text-indigo-600">ZonaCompras</strong> valoramos tu privacidad y nos comprometemos a proteger tus datos personales.
            </p>
        </div>
    </section>
</div>
HTML
                ,
                'meta_description' => 'Cómo protegemos tus datos en ZonaCompras.',
            ],
            [
                'title' => 'Preguntas Frecuentes',
                'slug' => 'preguntas-frecuentes',
                'content' => <<<'HTML'
<div class="bg-gray-50 text-gray-800 pb-32">
    <section class="relative overflow-hidden pt-20 pb-16 text-center">
        <h1 class="text-4xl sm:text-6xl font-black tracking-tighter text-slate-900 leading-tight mb-8">
            Preguntas Frecuentes (FAQ)
        </h1>
    </section>
</div>
HTML
                ,
                'meta_description' => 'Resolvé tus dudas sobre ZonaCompras.',
            ],
            [
                'title' => 'Términos y Condiciones',
                'slug' => 'terminos-y-condiciones',
                'content' => <<<'HTML'
<div class="bg-gray-50 text-gray-800 pb-20">
    <section class="relative overflow-hidden pt-16 pb-12 text-center">
        <h1 class="text-4xl sm:text-6xl font-black tracking-tighter text-slate-900 leading-tight mb-8">
            Términos y Condiciones
        </h1>
    </section>
</div>
HTML
                ,
                'meta_description' => 'Reglas de uso de la plataforma ZonaCompras.',
            ],
        ];

        foreach ($pages as $page) {
            \App\Models\Page::updateOrCreate(['slug' => $page['slug']], $page);
        }
    }
}
