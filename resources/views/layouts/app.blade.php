<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Ceklis SPM') }} — Dinas Perkim Prov. Sumsel</title>

        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-slate-900 antialiased bg-canvas">
        <x-loading-indicator />

        <div class="min-h-screen flex flex-col">
            @include('layouts.navigation')

            @isset($header)
                <header class="bg-white border-b border-slate-200">
                    <div class="max-w-[1360px] mx-auto py-3.5 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <main class="flex-1">
                {{ $slot }}
            </main>

            <footer class="border-t border-slate-200 bg-white/80 mt-auto">
                <div class="max-w-[1360px] mx-auto px-4 sm:px-6 lg:px-8 py-3 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1 text-xs text-slate-500">
                    <span>Aplikasi Ceklis Penerbitan SPM — <strong class="font-medium text-slate-700">Dinas Perumahan dan Kawasan Permukiman Prov. Sumsel</strong></span>
                    <span class="font-numeric text-[11px] text-slate-400">PDF &amp; Word On-the-Fly · A4 / F4</span>
                </div>
            </footer>
        </div>
    </body>
</html>
