<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Cafeteria MIS') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link rel="preconnect" href="https://images.unsplash.com">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-slate-900 antialiased bg-[#fff8ed]">
        <div class="min-h-screen grid lg:grid-cols-[1.1fr_.9fr]">
            <div class="hidden lg:flex relative overflow-hidden bg-cover bg-center" style="background-image: linear-gradient(120deg, rgba(23,32,38,.78), rgba(15,118,110,.42)), url('https://images.unsplash.com/photo-1555396273-367ea4eb4db5?auto=format&fit=crop&w=1600&q=80');">
                <div class="relative z-10 mt-auto p-12 text-white max-w-xl">
                    <div class="inline-flex items-center gap-2 rounded-full border border-white/25 bg-white/15 px-4 py-2 text-sm font-semibold backdrop-blur">
                        <span class="h-2 w-2 rounded-full bg-amber-300"></span>
                        Cafeteria MIS
                    </div>
                    <h1 class="mt-5 text-5xl font-black leading-tight">A better way to run a busy cafeteria.</h1>
                    <p class="mt-4 text-white/75">Sign in to manage food, orders, inventory, and sales from one polished workspace.</p>
                </div>
            </div>

            <div class="flex flex-col justify-center items-center py-10 px-4">
                <div class="w-full sm:max-w-md">
                    <div class="text-center mb-6">
                    <a href="/" class="inline-flex items-center justify-center text-3xl font-semibold tracking-tight text-slate-900">
                        <x-application-logo class="w-14 h-14" />
                        <span class="ms-3">Cafeteria MIS</span>
                    </a>
                    <p class="mt-3 text-sm text-slate-600">Login or register to manage food, inventory, orders, and sales.</p>
                </div>

                <div class="bg-white/95 shadow-2xl shadow-slate-300/30 border border-white rounded-2xl p-8">
                    {{ $slot }}
                </div>
                </div>
            </div>
        </div>
    </body>
    @stack('scripts')
</html>
