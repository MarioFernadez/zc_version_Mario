<footer class="bg-inverse-surface text-inverse-on-surface border-t border-outline">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 grid grid-cols-1 md:grid-cols-12 gap-10">
        {{-- Brand & Merchant CTA --}}
        <div class="md:col-span-5 flex flex-col gap-4">
            <a href="{{ route('home') }}" class="inline-flex items-center">
                <img src="{{ asset('logo-fullZC.webp') }}" alt="ZonaCompras" class="h-7 w-auto object-contain brightness-0 invert">
            </a>
            <p class="font-body text-sm text-surface-container-highest max-w-sm leading-relaxed">
                {{ $globalSettings['footer_text'] ?? 'Directorio comercial y comparador de precios líder en Encarnación y la región.' }}
            </p>
            <div class="flex flex-wrap items-center gap-3 pt-2">
                @auth
                    <a href="{{ route('dashboard') }}" class="px-5 py-2.5 bg-primary text-on-primary rounded-none font-label text-xs font-semibold uppercase tracking-wider hover:bg-primary-container transition-colors">
                        Administrar mi tienda
                    </a>
                @else
                    <a href="{{ route('register') }}" class="px-5 py-2.5 bg-primary text-on-primary rounded-none font-label text-xs font-semibold uppercase tracking-wider hover:bg-primary-container transition-colors">
                        Registrar mi tienda
                    </a>
                    <a href="{{ route('login') }}" class="px-5 py-2.5 bg-transparent text-inverse-on-surface border border-outline rounded-none font-label text-xs font-semibold uppercase tracking-wider hover:border-inverse-on-surface transition-colors">
                        Ingresar
                    </a>
                @endauth
            </div>
        </div>

        {{-- Enlaces Rápidos --}}
        <div class="md:col-span-4 flex flex-col gap-4">
            <h3 class="font-mono text-[11px] font-bold uppercase tracking-wider text-surface-container-highest">ENLACES RÁPIDOS</h3>
            <ul class="flex flex-col gap-2.5">
                @foreach(($globalMenus ?? [])->where('location', 'footer') as $m)
                    <li>
                        <a href="{{ $m->url }}" class="font-body text-sm text-inverse-on-surface/90 hover:text-primary-container transition-colors">
                            {{ $m->label }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>

        {{-- Contacto --}}
        <div class="md:col-span-3 flex flex-col gap-4">
            <h3 class="font-mono text-[11px] font-bold uppercase tracking-wider text-surface-container-highest">CONTACTO</h3>
            <ul class="flex flex-col gap-3">
                @if($globalSettings['site_email'] ?? false)
                <li>
                    <a href="mailto:{{ $globalSettings['site_email'] }}" class="inline-flex items-center gap-2.5 font-body text-sm text-inverse-on-surface/90 hover:text-primary-container transition-colors">
                        <svg class="h-4 w-4 text-surface-container-highest shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                        <span>{{ $globalSettings['site_email'] }}</span>
                    </a>
                </li>
                @endif
                <li>
                    <a href="https://wa.me/{{ preg_replace('/\D/', '', $globalSettings['contact_whatsapp'] ?? '595981762444') }}" target="_blank" class="inline-flex items-center gap-2.5 font-mono text-sm text-inverse-on-surface/90 hover:text-primary-container transition-colors tabular-nums">
                        <svg class="h-4 w-4 text-secondary-container shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.246 2.248 3.484 5.232 3.481 8.412-.003 6.557-5.338 11.892-11.893 11.892-1.997-.001-3.951-.5-5.688-1.448l-6.306 1.656zm6.29-4.143c1.589.943 3.197 1.441 4.747 1.441 5.383 0 9.765-4.382 9.767-9.764.001-2.607-1.011-5.059-2.846-6.895s-4.288-2.848-6.891-2.848c-5.385 0-9.767 4.382-9.767 9.764-.001 1.836.486 3.515 1.407 5.034l-.949 3.468 3.579-.94z" /></svg>
                        <span>{{ $globalSettings['contact_whatsapp'] ?? '+595 981 762 444' }}</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>

    {{-- Bottom Legal Bar --}}
    <div class="border-t border-outline/40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex flex-col sm:flex-row items-center justify-between gap-3">
            <p class="font-mono text-[11px] uppercase tracking-wider text-surface-container-highest">
                © {{ date('Y') }} {{ $globalSettings['site_name'] ?? 'ZONACOMPRAS' }} — ENCARNACIÓN, PARAGUAY.
            </p>
            <div class="flex flex-wrap items-center gap-4 sm:gap-6">
                <a href="{{ route('app.download') }}" class="font-mono text-[11px] uppercase tracking-wider text-primary-container hover:text-inverse-on-surface transition-colors font-bold">App Android</a>
                <a href="{{ route('legal.privacy') }}" class="font-mono text-[11px] uppercase tracking-wider text-inverse-on-surface hover:text-primary-container transition-colors">Privacidad</a>
                <a href="{{ route('terms') }}" class="font-mono text-[11px] uppercase tracking-wider text-inverse-on-surface hover:text-primary-container transition-colors">Términos</a>
                <a href="{{ route('legal.refunds') }}" class="font-mono text-[11px] uppercase tracking-wider text-inverse-on-surface hover:text-primary-container transition-colors">Devoluciones</a>
                <a href="{{ route('legal.cookies') }}" class="font-mono text-[11px] uppercase tracking-wider text-inverse-on-surface hover:text-primary-container transition-colors">Cookies</a>
                <a href="{{ route('legal.account-deletion') }}" class="font-mono text-[11px] uppercase tracking-wider text-inverse-on-surface hover:text-primary-container transition-colors">Eliminar Cuenta</a>
                @if($globalSettings['instagram_url'] ?? false)
                    <a href="{{ $globalSettings['instagram_url'] }}" target="_blank" rel="noopener noreferrer" class="font-mono text-[11px] uppercase tracking-wider text-inverse-on-surface hover:text-primary-container transition-colors">Instagram</a>
                @endif
                @if($globalSettings['facebook_url'] ?? false)
                    <a href="{{ $globalSettings['facebook_url'] }}" target="_blank" rel="noopener noreferrer" class="font-mono text-[11px] uppercase tracking-wider text-inverse-on-surface hover:text-primary-container transition-colors">Facebook</a>
                @endif
                @if($globalSettings['tiktok_url'] ?? false)
                    <a href="{{ $globalSettings['tiktok_url'] }}" target="_blank" rel="noopener noreferrer" class="font-mono text-[11px] uppercase tracking-wider text-inverse-on-surface hover:text-primary-container transition-colors">TikTok</a>
                @endif
            </div>
        </div>
    </div>
</footer>
