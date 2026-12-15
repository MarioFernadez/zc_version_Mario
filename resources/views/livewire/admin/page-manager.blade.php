<div class="py-12 bg-slate-50 min-h-screen">
    <!-- Load Trix Editor Globally for this component -->
    <link rel="stylesheet" href="https://unpkg.com/trix@2.0.8/dist/trix.css">
    <script src="https://unpkg.com/trix@2.0.8/dist/trix.umd.min.js"></script>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @if(!$showForm)
            <!-- View: Pages List -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
                <div>
                    <h2 class="text-3xl font-black text-slate-900">Gestión de Páginas (CMS)</h2>
                    <p class="text-slate-500 mt-1 font-medium">Administra el contenido de las páginas de tu tienda</p>
                </div>
                <button wire:click="createNew" class="bg-indigo-600 text-white px-6 py-3 rounded-2xl font-black hover:bg-indigo-700 transition flex items-center justify-center space-x-2 shadow-lg shadow-indigo-100 transform active:scale-95 shrink-0">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4" /></svg>
                    <span>Nueva Página</span>
                </button>
            </div>

            @if(session()->has('message'))
                <div class="p-6 bg-indigo-600 text-white rounded-[2rem] font-bold shadow-xl shadow-indigo-100 mb-8 flex items-center gap-3 animate-fade-in">
                    <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    {{ session('message') }}
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                @forelse($pages as $p)
                    <div class="bg-white p-6 rounded-[2.5rem] border border-slate-200 hover:border-indigo-300 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col group">
                        <div class="flex items-start justify-between mb-4">
                            <div class="h-14 w-14 {{ $p->is_active ? 'bg-indigo-50 text-indigo-600 shadow-indigo-100' : 'bg-slate-100 text-slate-400 shadow-slate-100' }} rounded-2xl flex items-center justify-center shrink-0 shadow-inner group-hover:scale-110 transition duration-300">
                                <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                            </div>
                            <div class="flex space-x-1">
                                <a href="{{ route('privacy', ['slug' => $p->slug]) }}" target="_blank" class="p-2.5 bg-slate-50 text-slate-400 rounded-xl hover:text-indigo-600 hover:bg-indigo-50 transition" title="Ver Página">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                                </a>
                                <button wire:click="edit({{ $p->id }})" class="p-2.5 bg-slate-50 text-slate-400 rounded-xl hover:text-indigo-600 hover:bg-indigo-50 transition" title="Editar">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" /></svg>
                                </button>
                                <button wire:click="delete({{ $p->id }})" onclick="confirm('¿Estás seguro de que deseas eliminar esta página del sistema?') || event.stopImmediatePropagation()" class="p-2.5 bg-slate-50 text-slate-400 rounded-xl hover:text-red-600 hover:bg-red-50 transition" title="Eliminar">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                </button>
                            </div>
                        </div>

                        <div class="flex-grow">
                            <h4 class="text-xl font-black text-slate-900 group-hover:text-indigo-600 transition mb-2">{{ $p->title }}</h4>
                            <p class="text-slate-400 text-sm mb-4 line-clamp-2">{{ $p->meta_description ?: strip_tags($p->content) }}</p>
                        </div>
                        
                        <div class="flex items-center justify-between mt-auto pt-4 border-t border-slate-100">
                            <span class="text-slate-400 text-[11px] font-bold bg-slate-50 px-3 py-1 rounded-lg truncate max-w-[150px]">/{{ $p->slug }}</span>
                            @if($p->is_active)
                                <span class="bg-emerald-50 text-emerald-600 text-[10px] font-black uppercase tracking-widest px-2.5 py-1 rounded-lg border border-emerald-100">Visible</span>
                            @else
                                <span class="bg-slate-50 text-slate-500 text-[10px] font-black uppercase tracking-widest px-2.5 py-1 rounded-lg border border-slate-200">Borrador</span>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="col-span-full bg-white p-20 rounded-[3rem] border border-slate-200 text-center shadow-sm">
                        <div class="h-24 w-24 bg-slate-50 text-indigo-400 rounded-full flex items-center justify-center mx-auto mb-6 shadow-inner">
                            <svg class="h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        </div>
                        <h4 class="text-2xl font-black text-slate-800">No hay páginas creadas</h4>
                        <p class="text-slate-500 mt-2 font-medium">¡Crea tu primera página institucional o de políticas hoy mismo!</p>
                        <button wire:click="createNew" class="mt-8 bg-indigo-50 text-indigo-600 px-8 py-3 rounded-2xl font-bold hover:bg-indigo-100 transition shadow-sm border border-indigo-100">
                            Crear mi primera página
                        </button>
                    </div>
                @endforelse
            </div>

        @else
            <!-- View: Full Screen Editor -->
            <div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4 animate-fade-in max-w-5xl mx-auto">
                <div>
                    <h2 class="text-3xl font-black text-slate-900 tracking-tight">{{ $isEditing ? 'Editar Página ' : 'Nueva Página' }}</h2>
                </div>
                 <button type="button" wire:click="resetFields" class="bg-white text-slate-600 font-bold px-6 py-3 rounded-2xl hover:bg-slate-50 transition shadow-sm border border-slate-200 flex items-center gap-2">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                    Volver al Listado
                 </button>
            </div>

            <div class="bg-white p-8 md:p-12 rounded-[2.5rem] shadow-xl shadow-slate-200/50 border border-slate-100 animate-fade-in max-w-5xl mx-auto">
                <form wire:submit.prevent="save" class="space-y-8">
                    <div>
                        <label class="block text-sm font-black text-slate-700 mb-2 uppercase tracking-widest">Título de la Página</label>
                        <input wire:model.lazy="title" type="text" class="w-full rounded-2xl border-slate-200 focus:ring-indigo-500 focus:border-indigo-500 font-bold" placeholder="Ej: Política de Envíos">
                        @error('title') <span class="text-red-500 text-xs italic">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-black text-slate-700 mb-2 uppercase tracking-widest">URL Slug (Ej: politica-de-envios)</label>
                        <input wire:model="slug" type="text" class="w-full rounded-xl border-slate-200 bg-slate-50 text-slate-500 text-sm italic" placeholder="auto-generado">
                        @error('slug') <span class="text-red-500 text-xs italic">{{ $message }}</span> @enderror
                    </div>

                    {{-- EDITOR WITH HTML TOGGLE --}}
                    <div x-data="{ 
                            showHtml: false,
                            htmlContent: $wire.entangle('content')
                        }" 
                        x-init="
                            $watch('showHtml', value => {
                                if(!value) {
                                    const trix = document.querySelector('trix-editor');
                                    if(trix && trix.editor) {
                                        trix.editor.loadHTML(htmlContent || '');
                                    }
                                }
                            });
                        "
                    >
                        <div class="flex items-center justify-between mb-2">
                            <label class="block text-sm font-black text-slate-700 uppercase tracking-widest">Contenido</label>
                            <button type="button" @click="showHtml = !showHtml" class="text-xs bg-indigo-100 text-indigo-700 px-4 py-2 rounded-xl font-bold hover:bg-indigo-200 transition">
                                <span x-text="showHtml ? 'Volver al Editor Visual' : 'Ver Código HTML'"></span>
                            </button>
                        </div>
                        
                        <!-- Visual Editor (Trix) -->
                        <div x-show="!showHtml" wire:ignore>
                            <input id="x" type="hidden" name="content" x-model="htmlContent">
                            <trix-editor input="x" 
                                class="trix-content min-h-[400px] border-slate-200 rounded-2xl shadow-inner bg-slate-50/30 p-4 prose max-w-none"
                                x-on:trix-change="htmlContent = $event.target.value"
                            ></trix-editor>
                        </div>

                        <!-- HTML Source Editor -->
                        <div x-show="showHtml" style="display: none;">
                            <textarea 
                                x-model="htmlContent" 
                                class="w-full min-h-[400px] font-mono text-sm bg-slate-900 text-emerald-400 p-6 rounded-2xl border-transparent focus:ring-4 focus:ring-indigo-500/20 focus:border-indigo-500 shadow-inner"
                                placeholder="<h1>Escribe tu código HTML aquí...</h1>"></textarea>
                        </div>

                        @error('content') <span class="text-red-500 text-xs italic font-bold block mt-2">{{ $message }}</span> @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-4 border-t border-slate-100">
                        <div>
                            <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">SEO: Título (Meta Title)</label>
                            <input wire:model="meta_title" type="text" class="w-full rounded-2xl border-slate-200 focus:ring-indigo-500 font-bold" placeholder="Si queda vacío, se usa el título normal">
                        </div>
                        <div>
                            <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">SEO: Descripción (Meta Description)</label>
                            <textarea wire:model="meta_description" class="w-full rounded-2xl border-slate-200 focus:ring-indigo-500 font-bold" placeholder="Resumen para Google..."></textarea>
                        </div>
                    </div>

                    <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                        <label class="flex items-center cursor-pointer group">
                             <div class="relative">
                                <input type="checkbox" wire:model="is_active" class="sr-only">
                                <div class="w-12 h-7 bg-slate-200 rounded-full shadow-inner transition-colors group-hover:bg-slate-300" :class="{ 'bg-indigo-600': @js($is_active) }"></div>
                                <div class="absolute left-1 top-1 bg-white w-5 h-5 rounded-full shadow transition-transform" style="transform: translateX({{ $is_active ? '1.25rem' : '0' }});"></div>
                            </div>
                            <span class="ml-3 text-sm font-black text-slate-700 uppercase tracking-widest">Página Activa</span>
                        </label>

                        <div class="flex items-center space-x-3">
                             <button type="submit" class="bg-slate-900 hover:bg-black text-white px-10 py-4 rounded-2xl font-black text-sm uppercase tracking-widest transition shadow-lg shadow-slate-300 transform active:scale-95">
                                {{ $isEditing ? 'Guardar Cambios' : 'Publicar Página' }}
                            </button>
                            <button type="button" wire:click="resetFields" class="bg-slate-50 text-slate-500 font-bold border border-slate-200 px-8 py-4 rounded-2xl hover:bg-slate-100 transition transform">
                                Cancelar
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        @endif
    </div>

    @script
    <script>
        $wire.on('trix-initialize', ({ content }) => {
            setTimeout(() => {
                const trixEditor = document.querySelector("trix-editor");
                if (trixEditor && trixEditor.editor) {
                    trixEditor.editor.loadHTML(content);
                }
            }, 50);
        });

        $wire.on('trix-reset', () => {
            setTimeout(() => {
                const trixEditor = document.querySelector("trix-editor");
                if (trixEditor && trixEditor.editor) {
                    trixEditor.editor.loadHTML('');
                }
            }, 50);
        });
        window.addEventListener('trix-attachment-add', function(event) {
            if (event.attachment.file) {
                uploadFile(event.attachment);
            }
        });

        function uploadFile(attachment) {
            var file = attachment.file;
            var form = new FormData();
            form.append('Content-Type', file.type);
            form.append('file', file);

            var xhr = new XMLHttpRequest();
            xhr.open('POST', '{{ route("admin.upload") }}', true);
            xhr.setRequestHeader('X-CSRF-TOKEN', '{{ csrf_token() }}');

            xhr.upload.onprogress = function(event) {
                var progress = event.loaded / event.total * 100;
                attachment.setUploadProgress(progress);
            };

            xhr.onload = function() {
                if (xhr.status === 200) {
                    var data = JSON.parse(xhr.responseText);
                    return attachment.setAttributes({
                        url: data.url,
                        href: data.url
                    });
                }
            };

            xhr.send(form);
        }
    </script>
    @endscript
</div>
