<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $title ?? 'GM Estilos · Servicios Especializados para tu Calzado' }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <script>
            (function () {
                const stored = localStorage.getItem('color-theme');
                const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
                if (stored === 'dark' || (!stored && prefersDark)) {
                    document.documentElement.classList.add('dark');
                } else {
                    document.documentElement.classList.remove('dark');
                }
            })();
        </script>
        <style>
            .rich-content p {
                margin-top: 0.65rem;
                line-height: 1.7;
            }
            .rich-content p:first-child {
                margin-top: 0;
            }
            .rich-content ul,
            .rich-content ol {
                margin-top: 0.75rem;
                padding-left: 1.25rem;
                list-style-type: disc;
            }
            .rich-content h2,
            .rich-content h3 {
                margin-top: 1.25rem;
                font-weight: 700;
            }
            .rich-content strong {
                font-weight: 700;
            }
        </style>
    </head>
    <body class="font-sans text-slate-900 antialiased bg-slate-50 dark:bg-slate-950 dark:text-slate-100 min-h-screen flex flex-col">
        <livewire:layout.navigation />

        <main class="flex-1 pt-20">
            {{ $slot }}
        </main>

        <footer class="mt-20 border-t border-slate-200/80 bg-white dark:border-slate-800 dark:bg-slate-900/80">
            <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
                <div class="flex flex-col gap-6 md:flex-row md:items-center md:justify-between">
                    <div class="flex items-center gap-3">
                        <img src="{{ asset('imagenes/gmestilos-logo.png') }}" alt="GM Estilos" class="h-10 w-10 rounded-xl border border-red-100 bg-white object-contain p-1 dark:border-slate-700" />
                        <div>
                            <p class="text-base font-extrabold tracking-tight text-slate-900 dark:text-white">
                                <span class="text-red-600 dark:text-red-400">GM</span> Estilos
                            </p>
                            <p class="text-xs text-slate-500 dark:text-slate-400">Servicios especializados de diseño, corte láser y producción para calzado</p>
                        </div>
                    </div>
                    <div class="flex flex-wrap items-center gap-5 text-sm font-medium text-slate-600 dark:text-slate-300">
                        <a href="{{ route('categories.index') }}" class="transition hover:text-red-600 dark:hover:text-red-400">Inicio</a>
                        <a href="{{ route('services.index') }}" class="transition hover:text-red-600 dark:hover:text-red-400">Servicios</a>
                        <a href="{{ route('categories.index') }}#categorias" class="transition hover:text-red-600 dark:hover:text-red-400">Categorías</a>
                        @auth
                            <a href="/mantenimiento" class="inline-flex items-center gap-1.5 rounded-full bg-red-50 px-3.5 py-1.5 text-xs font-bold text-red-700 ring-1 ring-inset ring-red-200 transition hover:bg-red-100 dark:bg-red-500/10 dark:text-red-300 dark:ring-red-500/30">
                                Administración
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </footer>

        <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.2.0/flowbite.min.js"></script>
    </body>
</html>
