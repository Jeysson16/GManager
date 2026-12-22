<?php

use App\Livewire\Actions\Logout;
use Livewire\Volt\Component;

new class extends Component
{
    public function logout(Logout $logout): void
    {
        $logout();

        $this->redirect('/gracias', navigate: true);
    }
}; ?>

<nav x-data="{ open: false }" class="fixed inset-x-0 top-0 z-50 border-b border-slate-200/80 bg-white/85 backdrop-blur-md dark:border-slate-800 dark:bg-slate-900/85">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between gap-4">
            <!-- Brand -->
            <a href="{{ route('categories.index') }}" class="flex items-center gap-2.5 shrink-0">
                <img src="{{ asset('imagenes/gmestilos-logo.png') }}" alt="GM Estilos" class="h-9 w-9 rounded-xl border border-red-100 bg-white object-contain p-1 shadow-sm dark:border-slate-700" />
                <div class="leading-tight">
                    <span class="text-lg font-extrabold tracking-tight text-red-600 dark:text-red-400">GM</span>
                    <span class="text-lg font-extrabold tracking-tight text-slate-900 dark:text-white">Estilos</span>
                    <span class="hidden sm:block text-[10px] font-semibold uppercase tracking-widest text-slate-400">Servicios para Calzado</span>
                </div>
            </a>

            <!-- Desktop Navigation -->
            <div class="hidden md:flex md:items-center md:gap-1">
                <a href="{{ route('categories.index') }}"
                   class="rounded-full px-4 py-2 text-sm font-semibold transition {{ request()->routeIs('categories.index') ? 'bg-red-50 text-red-700 dark:bg-red-500/15 dark:text-red-300' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-white' }}">
                    Inicio
                </a>
                <a href="{{ route('services.index') }}"
                   class="rounded-full px-4 py-2 text-sm font-semibold transition {{ request()->routeIs('services.*') ? 'bg-red-50 text-red-700 dark:bg-red-500/15 dark:text-red-300' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-white' }}">
                    Catálogo y Servicios
                </a>
                <a href="{{ route('categories.index') }}#categorias"
                   class="rounded-full px-4 py-2 text-sm font-semibold transition {{ request()->routeIs('categories.show') ? 'bg-red-50 text-red-700 dark:bg-red-500/15 dark:text-red-300' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-white' }}">
                    Categorías
                </a>
                @auth
                    <a href="/mantenimiento"
                       class="ml-1 inline-flex items-center gap-1.5 rounded-full bg-slate-900 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-red-600 dark:bg-red-600 dark:hover:bg-red-500">
                        Mantenimiento
                    </a>
                @endauth
            </div>

            <!-- Right Actions -->
            <div class="flex items-center gap-2">
                <button id="theme-toggle" type="button" aria-label="Cambiar tema"
                        class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-slate-200 bg-white text-slate-600 transition hover:border-red-300 hover:text-red-600 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300">
                    <span id="theme-toggle-dark-icon" class="hidden text-sm">🌙</span>
                    <span id="theme-toggle-light-icon" class="hidden text-sm">☀️</span>
                </button>

                @auth
                    <div class="relative hidden sm:block" x-data="{ userOpen: false }">
                        <button @click="userOpen = !userOpen" type="button"
                                class="flex items-center gap-2 rounded-full border border-slate-200 bg-white py-1 pl-1.5 pr-3 text-sm font-semibold text-slate-700 transition hover:border-red-300 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200">
                            <span class="flex h-7 w-7 items-center justify-center rounded-full bg-red-600 text-xs font-bold text-white">
                                {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                            </span>
                            <span class="max-w-[110px] truncate">{{ auth()->user()->name }}</span>
                        </button>
                        <div x-show="userOpen" @click.away="userOpen = false" x-cloak
                             class="absolute right-0 mt-2 w-52 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xl dark:border-slate-700 dark:bg-slate-800">
                            <div class="border-b border-slate-100 px-4 py-3 dark:border-slate-700">
                                <p class="text-sm font-bold text-slate-900 dark:text-white">{{ auth()->user()->name }}</p>
                                <p class="truncate text-xs text-slate-500 dark:text-slate-400">{{ auth()->user()->email }}</p>
                            </div>
                            <div class="p-1.5">
                                <a href="/mantenimiento" class="block rounded-xl px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100 dark:text-slate-200 dark:hover:bg-slate-700">Mantenimiento</a>
                                <a href="/profile" class="block rounded-xl px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100 dark:text-slate-200 dark:hover:bg-slate-700">Mi Perfil</a>
                                <button wire:click="logout" class="w-full rounded-xl px-3 py-2 text-left text-sm font-medium text-red-600 hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-500/10">Cerrar sesión</button>
                            </div>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="hidden sm:inline-flex items-center rounded-full border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 transition hover:border-red-300 hover:text-red-600 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200">
                        Ingresar
                    </a>
                @endauth

                <!-- Mobile Hamburger -->
                <button @click="open = !open" type="button" aria-label="Abrir menú"
                        class="inline-flex h-9 w-9 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-700 md:hidden dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path x-show="!open" stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        <path x-show="open" stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Navigation Drawer -->
    <div x-show="open" @click.away="open = false" x-cloak class="border-t border-slate-200 bg-white px-4 py-4 md:hidden dark:border-slate-800 dark:bg-slate-900">
        <div class="flex flex-col gap-1.5">
            <a href="{{ route('categories.index') }}" class="rounded-xl px-3.5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-red-50 hover:text-red-700 dark:text-slate-200 dark:hover:bg-slate-800">Inicio</a>
            <a href="{{ route('services.index') }}" class="rounded-xl px-3.5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-red-50 hover:text-red-700 dark:text-slate-200 dark:hover:bg-slate-800">Catálogo y Servicios</a>
            <a href="{{ route('categories.index') }}#categorias" class="rounded-xl px-3.5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-red-50 hover:text-red-700 dark:text-slate-200 dark:hover:bg-slate-800">Categorías</a>
            @auth
                <a href="/mantenimiento" class="mt-2 rounded-xl bg-red-600 px-3.5 py-2.5 text-center text-sm font-bold text-white">Mantenimiento</a>
            @else
                <a href="{{ route('login') }}" class="mt-2 rounded-xl bg-slate-900 px-3.5 py-2.5 text-center text-sm font-bold text-white">Ingresar</a>
            @endauth
        </div>
    </div>
</nav>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const themeToggleButton = document.getElementById('theme-toggle');
        const darkIcon = document.getElementById('theme-toggle-dark-icon');
        const lightIcon = document.getElementById('theme-toggle-light-icon');
        if (!themeToggleButton || !darkIcon || !lightIcon) return;

        const syncIcons = () => {
            const isDark = document.documentElement.classList.contains('dark');
            darkIcon.classList.toggle('hidden', !isDark);
            lightIcon.classList.toggle('hidden', isDark);
        };
        syncIcons();

        themeToggleButton.addEventListener('click', () => {
            const isDark = document.documentElement.classList.toggle('dark');
            localStorage.setItem('color-theme', isDark ? 'dark' : 'light');
            syncIcons();
        });
    });
</script>
