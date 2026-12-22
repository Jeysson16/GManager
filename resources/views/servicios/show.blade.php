<x-guest-layout>
    <section class="mx-auto max-w-5xl px-4 py-10 sm:px-6 lg:px-8">
        <!-- Breadcrumb -->
        <nav class="flex flex-wrap items-center gap-2 text-xs font-semibold text-slate-500 dark:text-slate-400">
            <a href="{{ route('categories.index') }}" class="hover:text-red-600">Inicio</a>
            <span>/</span>
            <a href="{{ route('services.index') }}" class="hover:text-red-600">Catálogo & Blog</a>
            @if ($service->category)
                <span>/</span>
                <a href="{{ route('categories.show', $service->category->slug) }}" class="hover:text-red-600">{{ $service->category->title }}</a>
            @endif
            <span>/</span>
            <span class="text-slate-900 dark:text-white">{{ $service->title }}</span>
        </nav>

        <article class="mt-6 overflow-hidden rounded-3xl border border-slate-200/90 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <div class="bg-gradient-to-br from-slate-900 via-red-950 to-red-700 px-6 py-10 text-white sm:px-10">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <span class="rounded-full bg-white/15 px-3.5 py-1 text-xs font-bold uppercase tracking-wider text-red-100">
                        {{ $service->category?->title ?? 'Servicio Especializado' }}
                    </span>
                    <span class="rounded-full bg-white px-4 py-1.5 text-base font-extrabold text-red-700 shadow-sm">
                        S/ {{ number_format((float) $service->price, 2) }}
                    </span>
                </div>
                <h1 class="mt-4 text-3xl font-extrabold tracking-tight sm:text-4xl">{{ $service->title }}</h1>
                <p class="mt-2 text-xs font-medium text-red-100/80">
                    URL amigable: /servicios/{{ $service->slug }} · Publicado desde FilamentPHP
                </p>
            </div>

            <div class="grid gap-8 p-6 sm:p-10 lg:grid-cols-[1.6fr_1fr]">
                <div>
                    <h2 class="text-sm font-bold uppercase tracking-wider text-slate-400">Descripción del servicio</h2>
                    <div class="rich-content mt-4 text-base text-slate-700 dark:text-slate-300">
                        {!! $service->description ?: '<p>Servicio técnico especializado de GM Estilos configurado desde el panel administrativo.</p>' !!}
                    </div>
                </div>

                <aside class="space-y-4 rounded-2xl border border-slate-200/80 bg-slate-50 p-5 dark:border-slate-800 dark:bg-slate-950/60">
                    <h3 class="text-sm font-extrabold uppercase tracking-wider text-slate-900 dark:text-white">Ficha técnica</h3>
                    <dl class="space-y-3 text-sm">
                        <div class="flex justify-between border-b border-slate-200/70 pb-2 dark:border-slate-800">
                            <dt class="text-slate-500">Categoría</dt>
                            <dd class="font-bold text-slate-900 dark:text-white">{{ $service->category?->title ?? 'General' }}</dd>
                        </div>
                        <div class="flex justify-between border-b border-slate-200/70 pb-2 dark:border-slate-800">
                            <dt class="text-slate-500">Tarifa referencial</dt>
                            <dd class="font-bold text-red-600 dark:text-red-400">S/ {{ number_format((float) $service->price, 2) }}</dd>
                        </div>
                        @if ($service->material)
                            <div class="flex justify-between border-b border-slate-200/70 pb-2 dark:border-slate-800">
                                <dt class="text-slate-500">Material base</dt>
                                <dd class="font-bold text-slate-900 dark:text-white">{{ $service->material->title }}</dd>
                            </div>
                        @endif
                        <div class="flex justify-between">
                            <dt class="text-slate-500">Estado CMS</dt>
                            <dd class="font-bold text-emerald-600 dark:text-emerald-400">Visible públicamente</dd>
                        </div>
                    </dl>
                    <a href="/mantenimiento/orders/create"
                       class="mt-4 block w-full rounded-xl bg-red-600 px-4 py-2.5 text-center text-sm font-bold text-white transition hover:bg-red-700">
                        Registrar orden PE en Filament
                    </a>
                </aside>
            </div>
        </article>

        @if ($relatedServices->isNotEmpty())
            <div class="mt-12">
                <h2 class="text-xl font-extrabold text-slate-900 dark:text-white">Otros servicios de {{ $service->category?->title }}</h2>
                <div class="mt-4 grid gap-5 sm:grid-cols-3">
                    @foreach ($relatedServices as $related)
                        <a href="{{ route('services.show', $related->slug) }}"
                           class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:border-red-300 dark:border-slate-800 dark:bg-slate-900">
                            <p class="text-xs font-bold text-red-600">S/ {{ number_format((float) $related->price, 2) }}</p>
                            <h3 class="mt-2 font-bold text-slate-900 dark:text-white">{{ $related->title }}</h3>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </section>
</x-guest-layout>
