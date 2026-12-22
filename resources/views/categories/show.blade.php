<x-guest-layout>
    <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <!-- Breadcrumb -->
        <nav class="flex items-center gap-2 text-xs font-semibold text-slate-500 dark:text-slate-400" aria-label="Breadcrumb">
            <a href="{{ route('categories.index') }}" class="hover:text-red-600">Inicio</a>
            <span>/</span>
            <a href="{{ route('services.index') }}" class="hover:text-red-600">Catálogo & Blog</a>
            <span>/</span>
            <span class="text-slate-900 dark:text-white">{{ $category->title }}</span>
        </nav>

        <!-- Category Switcher Pills -->
        <div class="mt-5 flex flex-wrap gap-2">
            @foreach ($allCategories as $item)
                <a href="{{ route('categories.show', $item->slug) }}"
                   class="rounded-full px-3.5 py-1.5 text-xs font-bold transition {{ $item->id === $category->id ? 'bg-red-600 text-white shadow-sm' : 'border border-slate-200 bg-white text-slate-600 hover:border-red-300 hover:text-red-600 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300' }}">
                    {{ $item->title }}
                </a>
            @endforeach
        </div>

        <!-- Editorial Article Header & Rich Content -->
        <article class="mt-8 overflow-hidden rounded-3xl border border-slate-200/90 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <div class="border-b border-slate-100 bg-gradient-to-r from-slate-900 via-red-950 to-red-800 px-6 py-10 text-white sm:px-10">
                <span class="inline-flex items-center rounded-full bg-white/15 px-3 py-1 text-xs font-bold uppercase tracking-wider text-red-100">
                    Publicación CMS · /categories/{{ $category->slug }}
                </span>
                <h1 class="mt-3 text-3xl font-extrabold tracking-tight sm:text-4xl">{{ $category->title }}</h1>
                <p class="mt-2 text-sm text-red-100/90">
                    Actualizado el {{ $category->updated_at?->format('d/m/Y') ?? now()->format('d/m/Y') }} · Gestionado desde FilamentPHP
                </p>
            </div>
            <div class="px-6 py-8 sm:px-10">
                <div class="rich-content max-w-4xl text-base text-slate-700 dark:text-slate-300">
                    {!! $category->description !!}
                </div>
            </div>
        </article>

        <!-- Stereotypes / Tarifario Base -->
        @if ($category->stereotypes->isNotEmpty())
            <div class="mt-10">
                <h2 class="text-2xl font-extrabold tracking-tight text-slate-900 dark:text-white">Estereotipos y tarifas base</h2>
                <div class="mt-5 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($category->stereotypes as $stereotype)
                        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                            <div class="flex items-start justify-between gap-3">
                                <h3 class="text-lg font-bold text-slate-900 dark:text-white">{{ $stereotype->title }}</h3>
                                <span class="shrink-0 rounded-full bg-red-50 px-3 py-1 text-sm font-extrabold text-red-700 dark:bg-red-500/15 dark:text-red-300">
                                    S/ {{ number_format((float) $stereotype->price, 2) }}
                                </span>
                            </div>
                            <div class="rich-content mt-3 text-sm text-slate-600 dark:text-slate-400">
                                {!! $stereotype->description !!}
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Public Services in this Category -->
        <div class="mt-12">
            <div class="flex items-center justify-between">
                <h2 class="text-2xl font-extrabold tracking-tight text-slate-900 dark:text-white">Servicios publicados en {{ $category->title }}</h2>
                <a href="{{ route('services.index', ['categoria' => $category->slug]) }}" class="text-sm font-bold text-red-600 hover:text-red-700">
                    Filtrar en catálogo →
                </a>
            </div>
            <div class="mt-5 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @forelse ($publicServices as $service)
                    <a href="{{ route('services.show', $service->slug) }}"
                       class="group rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-0.5 hover:border-red-300 hover:shadow-md dark:border-slate-800 dark:bg-slate-900">
                        <div class="flex items-center justify-between">
                            <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-bold text-slate-600 dark:bg-slate-800 dark:text-slate-300">Público</span>
                            <span class="text-sm font-extrabold text-red-600 dark:text-red-400">S/ {{ number_format((float) $service->price, 2) }}</span>
                        </div>
                        <h3 class="mt-4 text-lg font-extrabold text-slate-900 group-hover:text-red-600 dark:text-white">{{ $service->title }}</h3>
                        <p class="mt-2 line-clamp-3 text-sm text-slate-600 dark:text-slate-400">
                            {{ \Illuminate\Support\Str::limit(strip_tags((string) $service->description), 120) }}
                        </p>
                        <p class="mt-4 text-xs font-bold text-red-600">Ver ficha completa →</p>
                    </a>
                @empty
                    <div class="col-span-full rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center text-sm text-slate-500 dark:border-slate-700 dark:bg-slate-900">
                        No hay servicios públicos registrados aún en esta categoría. Activa <strong>Visible Públicamente</strong> en FilamentPHP para publicarlos aquí.
                    </div>
                @endforelse
            </div>
        </div>
    </section>
</x-guest-layout>
