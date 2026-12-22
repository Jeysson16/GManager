<x-guest-layout>
    <!-- Hero Editorial -->
    <section class="relative overflow-hidden border-b border-slate-200/80 bg-gradient-to-b from-white via-red-50/40 to-slate-50 dark:border-slate-800 dark:from-slate-900 dark:via-slate-900 dark:to-slate-950">
        <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8 lg:py-20">
            <div class="mx-auto max-w-3xl text-center">
                <span class="inline-flex items-center gap-2 rounded-full border border-red-200 bg-red-50 px-3.5 py-1 text-xs font-bold uppercase tracking-wider text-red-700 dark:border-red-500/30 dark:bg-red-500/10 dark:text-red-300">
                    <span class="h-1.5 w-1.5 rounded-full bg-red-600"></span>
                    Catálogo Editorial & CMS · Laravel + FilamentPHP
                </span>
                <h1 class="mt-5 text-4xl font-extrabold tracking-tight text-slate-900 sm:text-5xl lg:text-6xl dark:text-white">
                    Servicios Especializados para tu <span class="text-red-600 dark:text-red-400">Calzado</span>
                </h1>
                <p class="mt-5 text-lg leading-relaxed text-slate-600 dark:text-slate-300">
                    Explora nuestras líneas técnicas, guías de servicio y tarifas actualizadas directamente desde nuestro panel administrativo <strong class="font-semibold text-slate-800 dark:text-white">FilamentPHP</strong>. Precisión, calidad e innovación en cada lote.
                </p>
                <div class="mt-8 flex flex-wrap items-center justify-center gap-3">
                    <a href="{{ route('services.index') }}"
                       class="inline-flex items-center gap-2 rounded-full bg-red-600 px-6 py-3 text-sm font-bold text-white shadow-lg shadow-red-600/25 transition hover:bg-red-700">
                        Explorar Catálogo & Blog
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                        </svg>
                    </a>
                    <a href="/mantenimiento"
                       class="inline-flex items-center gap-2 rounded-full border border-slate-300 bg-white px-6 py-3 text-sm font-bold text-slate-800 shadow-sm transition hover:border-red-300 hover:text-red-600 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100">
                        Gestionar en FilamentPHP
                    </a>
                </div>
            </div>

            <!-- Quick Highlights -->
            <div class="mx-auto mt-12 grid max-w-4xl grid-cols-1 gap-4 sm:grid-cols-3">
                <div class="rounded-2xl border border-slate-200/80 bg-white/90 p-5 text-left shadow-sm dark:border-slate-800 dark:bg-slate-900/90">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Categorías activas</p>
                    <p class="mt-1 text-3xl font-extrabold text-slate-900 dark:text-white">{{ $categories->count() }}</p>
                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Publicadas con editor enriquecido</p>
                </div>
                <div class="rounded-2xl border border-slate-200/80 bg-white/90 p-5 text-left shadow-sm dark:border-slate-800 dark:bg-slate-900/90">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Catálogo público</p>
                    <p class="mt-1 text-3xl font-extrabold text-red-600 dark:text-red-400">{{ $featuredServices->count() }}+</p>
                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Servicios visibles por slug SEO</p>
                </div>
                <div class="rounded-2xl border border-slate-200/80 bg-white/90 p-5 text-left shadow-sm dark:border-slate-800 dark:bg-slate-900/90">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Backoffice integrado</p>
                    <p class="mt-1 text-3xl font-extrabold text-slate-900 dark:text-white">Filament 3</p>
                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">CMS, pedidos PE y exportación Excel</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Categorías del Blog / Catálogo -->
    <section id="categorias" class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-widest text-red-600 dark:text-red-400">Líneas de especialidad</p>
                <h2 class="mt-1 text-3xl font-extrabold tracking-tight text-slate-900 dark:text-white">Categorías publicadas</h2>
            </div>
            <a href="{{ route('services.index') }}" class="text-sm font-bold text-red-600 transition hover:text-red-700 dark:text-red-400">
                Ver todas las publicaciones →
            </a>
        </div>

        <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($categories as $category)
                <article class="group flex flex-col justify-between rounded-2xl border border-slate-200/90 bg-white p-6 shadow-sm transition duration-200 hover:-translate-y-1 hover:border-red-200 hover:shadow-xl dark:border-slate-800 dark:bg-slate-900">
                    <div>
                        <div class="flex items-center justify-between gap-2">
                            <span class="inline-flex items-center rounded-full bg-red-50 px-3 py-1 text-xs font-bold text-red-700 dark:bg-red-500/15 dark:text-red-300">
                                /categories/{{ $category->slug }}
                            </span>
                            <span class="text-xs font-semibold text-slate-400">
                                {{ $category->public_services_count ?? 0 }} servicios
                            </span>
                        </div>
                        <h3 class="mt-4 text-2xl font-extrabold tracking-tight text-slate-900 transition group-hover:text-red-600 dark:text-white dark:group-hover:text-red-400">
                            {{ $category->title }}
                        </h3>
                        <div class="rich-content mt-3 line-clamp-4 text-sm text-slate-600 dark:text-slate-300">
                            {!! $category->description !!}
                        </div>
                    </div>

                    <div class="mt-6 flex items-center justify-between border-t border-slate-100 pt-4 dark:border-slate-800">
                        <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">
                            {{ $category->stereotypes_count ?? 0 }} estereotipos técnicos
                        </span>
                        <a href="{{ route('categories.show', $category->slug) }}"
                           class="inline-flex items-center gap-1.5 text-sm font-bold text-red-600 transition group-hover:translate-x-0.5 hover:text-red-700 dark:text-red-400">
                            Leer publicación
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                            </svg>
                        </a>
                    </div>
                </article>
            @empty
                <div class="col-span-full rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center dark:border-slate-700 dark:bg-slate-900">
                    <p class="text-base font-bold text-slate-800 dark:text-white">Aún no hay categorías publicadas</p>
                    <p class="mt-1 text-sm text-slate-500">Crea la primera categoría desde el panel administrativo FilamentPHP en <code class="font-semibold text-red-600">/mantenimiento</code>.</p>
                </div>
            @endforelse
        </div>
    </section>

    <!-- Últimas Publicaciones del Catálogo (Servicios Públicos) -->
    @if ($featuredServices->isNotEmpty())
        <section class="mx-auto max-w-7xl px-4 pb-6 sm:px-6 lg:px-8">
            <div class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-sm sm:p-10 dark:border-slate-800 dark:bg-slate-900">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-widest text-red-600 dark:text-red-400">Publicaciones recientes · CMS</p>
                        <h2 class="mt-1 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl dark:text-white">Catálogo público de servicios</h2>
                    </div>
                    <a href="{{ route('services.index') }}" class="inline-flex items-center gap-1 text-sm font-bold text-slate-700 hover:text-red-600 dark:text-slate-300">
                        Explorar todo el catálogo →
                    </a>
                </div>

                <div class="mt-8 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($featuredServices as $service)
                        <a href="{{ route('services.show', $service->slug) }}"
                           class="group flex flex-col overflow-hidden rounded-2xl border border-slate-200/80 bg-slate-50/70 transition hover:border-red-300 hover:bg-white hover:shadow-md dark:border-slate-800 dark:bg-slate-950/60">
                            <div class="flex h-40 items-end justify-between bg-gradient-to-br from-slate-900 via-red-950 to-red-700 p-4">
                                @if ($service->image)
                                    <img src="{{ asset('storage/' . $service->image) }}" alt="{{ $service->title }}" class="h-full w-full rounded-xl object-cover" />
                                @else
                                    <span class="rounded-full bg-white/15 px-3 py-1 text-xs font-bold text-white backdrop-blur-sm">
                                        {{ $service->category?->title ?? 'Servicio Técnico' }}
                                    </span>
                                    <span class="rounded-full bg-white px-3 py-1 text-xs font-extrabold text-red-700 shadow-sm">
                                        S/ {{ number_format((float) $service->price, 2) }}
                                    </span>
                                @endif
                            </div>
                            <div class="flex flex-1 flex-col justify-between p-5">
                                <div>
                                    <h3 class="text-lg font-extrabold text-slate-900 group-hover:text-red-600 dark:text-white dark:group-hover:text-red-400">
                                        {{ $service->title }}
                                    </h3>
                                    <p class="mt-2 line-clamp-3 text-sm text-slate-600 dark:text-slate-400">
                                        {{ \Illuminate\Support\Str::limit(strip_tags((string) $service->description), 120) }}
                                    </p>
                                </div>
                                <div class="mt-4 flex items-center justify-between pt-3 text-xs font-bold text-red-600 dark:text-red-400">
                                    <span>Ficha técnica completa</span>
                                    <span>→</span>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
</x-guest-layout>
