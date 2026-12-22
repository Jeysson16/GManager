<x-guest-layout>
    <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <!-- Header + Search -->
        <div class="flex flex-col gap-6 rounded-3xl border border-slate-200/90 bg-white p-6 shadow-sm sm:p-8 lg:flex-row lg:items-end lg:justify-between dark:border-slate-800 dark:bg-slate-900">
            <div class="max-w-2xl">
                <span class="inline-flex items-center rounded-full bg-red-50 px-3 py-1 text-xs font-bold uppercase tracking-wider text-red-700 dark:bg-red-500/15 dark:text-red-300">
                    Catálogo & Blog · Publicación Laravel + FilamentPHP
                </span>
                <h1 class="mt-3 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl dark:text-white">
                    Catálogo de Servicios y Publicaciones
                </h1>
                <p class="mt-2 text-sm leading-relaxed text-slate-600 dark:text-slate-300">
                    Cada ficha técnica y servicio publicado aquí se redacta con editor enriquecido y se habilita en un clic desde el panel administrativo FilamentPHP.
                </p>
            </div>

            <form method="GET" action="{{ route('services.index') }}" class="flex w-full gap-2 lg:w-96">
                @if ($selectedCategory)
                    <input type="hidden" name="categoria" value="{{ $selectedCategory }}">
                @endif
                <input type="search" name="q" value="{{ $search }}" placeholder="Buscar servicio, proceso o material..."
                       class="w-full rounded-full border border-slate-300 bg-slate-50 px-4 py-2.5 text-sm text-slate-900 focus:border-red-500 focus:ring-red-500 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                <button type="submit" class="shrink-0 rounded-full bg-red-600 px-5 py-2.5 text-sm font-bold text-white transition hover:bg-red-700">
                    Buscar
                </button>
            </form>
        </div>

        <!-- Category Filter Chips -->
        <div class="mt-6 flex flex-wrap items-center gap-2">
            <a href="{{ route('services.index', $search ? ['q' => $search] : []) }}"
               class="rounded-full px-4 py-2 text-xs font-bold transition {{ !$selectedCategory ? 'bg-slate-900 text-white dark:bg-red-600' : 'border border-slate-200 bg-white text-slate-600 hover:border-red-300 hover:text-red-600 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300' }}">
                Todas las categorías
            </a>
            @foreach ($categories as $cat)
                <a href="{{ route('services.index', array_filter(['categoria' => $cat->slug, 'q' => $search])) }}"
                   class="rounded-full px-4 py-2 text-xs font-bold transition {{ $selectedCategory === $cat->slug ? 'bg-red-600 text-white shadow-sm' : 'border border-slate-200 bg-white text-slate-600 hover:border-red-300 hover:text-red-600 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300' }}">
                    {{ $cat->title }} ({{ $cat->public_services_count }})
                </a>
            @endforeach
        </div>

        <!-- Catalog / Blog Grid -->
        <div class="mt-8 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @forelse ($services as $service)
                <article class="group flex flex-col overflow-hidden rounded-2xl border border-slate-200/90 bg-white shadow-sm transition hover:-translate-y-1 hover:border-red-200 hover:shadow-xl dark:border-slate-800 dark:bg-slate-900">
                    <div class="relative h-44 bg-gradient-to-br from-slate-900 via-red-950 to-red-700 p-4 flex flex-col justify-between">
                        @if ($service->image)
                            <img src="{{ asset('storage/' . $service->image) }}" alt="{{ $service->title }}" class="absolute inset-0 h-full w-full object-cover opacity-90 transition group-hover:scale-105" />
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/75 via-transparent to-slate-950/20"></div>
                        @endif
                        <div class="relative flex items-center justify-between">
                            <span class="rounded-full bg-white/90 px-3 py-1 text-xs font-bold text-slate-900 shadow-sm">
                                {{ $service->category?->title ?? 'General' }}
                            </span>
                            <span class="rounded-full bg-red-600 px-3 py-1 text-xs font-extrabold text-white shadow-sm">
                                S/ {{ number_format((float) $service->price, 2) }}
                            </span>
                        </div>
                        <p class="relative text-[11px] font-semibold text-white/85">
                            /servicios/{{ $service->slug }}
                        </p>
                    </div>

                    <div class="flex flex-1 flex-col justify-between p-6">
                        <div>
                            <h2 class="text-xl font-extrabold text-slate-900 group-hover:text-red-600 dark:text-white dark:group-hover:text-red-400">
                                {{ $service->title }}
                            </h2>
                            <p class="mt-2.5 line-clamp-3 text-sm leading-relaxed text-slate-600 dark:text-slate-400">
                                {{ \Illuminate\Support\Str::limit(strip_tags((string) $service->description), 140) }}
                            </p>
                        </div>

                        <div class="mt-6 flex items-center justify-between border-t border-slate-100 pt-4 dark:border-slate-800">
                            <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">
                                {{ $service->material?->title ? 'Material: ' . $service->material->title : 'Servicio estándar' }}
                            </span>
                            <a href="{{ route('services.show', $service->slug) }}" class="text-sm font-bold text-red-600 hover:text-red-700 dark:text-red-400">
                                Leer ficha →
                            </a>
                        </div>
                    </div>
                </article>
            @empty
                <div class="col-span-full rounded-2xl border border-dashed border-slate-300 bg-white p-12 text-center dark:border-slate-700 dark:bg-slate-900">
                    <p class="text-base font-bold text-slate-900 dark:text-white">No se encontraron publicaciones con ese filtro</p>
                    <p class="mt-1 text-sm text-slate-500">Prueba limpiando la búsqueda o publica un nuevo servicio marcando <strong>Visible Públicamente</strong> en FilamentPHP.</p>
                </div>
            @endforelse
        </div>
    </section>
</x-guest-layout>
