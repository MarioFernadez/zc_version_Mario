@section('meta_title', ($page->meta_title ?: $page->title) . ' | ' . ($globalSettings['site_name'] ?? 'ZonaCompras'))
@section('meta_description', $page->meta_description ?: ($globalSettings['site_description'] ?? ''))

<div class="bg-surface text-on-surface min-h-screen">
    <div class="border-b border-outline-variant bg-surface py-12">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <span class="font-mono text-[11px] font-bold uppercase tracking-wider text-primary block mb-2">INFORMACIÓN LEGAL Y DE PLATAFORMA</span>
            @if($page->title)
                <h1 class="font-display text-3xl md:text-5xl font-bold text-on-surface tracking-tight">{{ $page->title }}</h1>
            @endif
        </div>
    </div>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="bg-surface border border-outline-variant p-8 md:p-12">
            <div class="prose prose-slate max-w-none font-body text-on-surface-variant leading-relaxed trix-content">
                {!! $page->content !!}
            </div>
        </div>
    </div>
</div>
