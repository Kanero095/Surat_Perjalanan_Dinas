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

        <div class="min-h-screen grid grid-cols-1 lg:grid-cols-12">
            <!-- Left Institutional Precision Panel -->
            <div class="hidden lg:flex lg:col-span-6 xl:col-span-7 bg-civic-900 text-white relative overflow-hidden flex-col justify-between p-12 border-r border-civic-800">
                <!-- Subtle Swiss Architectural Grid Overlay -->
                <div class="absolute inset-0 opacity-[0.07] pointer-events-none"
                     style="background-image: linear-gradient(to right, #ffffff 1px, transparent 1px), linear-gradient(to bottom, #ffffff 1px, transparent 1px); background-size: 40px 40px;">
                </div>

                <div class="relative z-10 flex items-center gap-3">
                    <x-application-logo class="w-10 h-10 text-sky-300 shrink-0" />
                    <div>
                        <div class="text-sm font-bold tracking-tight text-white">Ceklis SPM</div>
                        <div class="text-xs text-blue-200/80">Sub Bagian Keuangan</div>
                    </div>
                </div>

                <div class="relative z-10 max-w-xl flex flex-col gap-6">
                    <div class="inline-flex items-center gap-2 self-start rounded border border-sky-300/30 bg-white/5 px-3 py-1 text-[11px] font-semibold uppercase tracking-widest text-sky-200">
                        <span class="h-1.5 w-1.5 rounded-full bg-sky-300"></span>
                        Portal Internal Pemeriksaan SPM
                    </div>

                    <div class="flex flex-col gap-3">
                        <h1 class="text-3xl xl:text-4xl font-bold tracking-tight leading-tight text-white">
                            Aplikasi Generator Ceklis Penerbitan SPM
                        </h1>
                        <p class="text-base text-blue-100/85 leading-relaxed">
                            Dinas Perumahan dan Kawasan Permukiman Provinsi Sumatera Selatan
                        </p>
                    </div>

                    <div class="grid grid-cols-3 gap-3 pt-4 border-t border-white/15">
                        <div class="rounded-md bg-white/5 border border-white/10 p-3.5">
                            <div class="font-numeric text-lg font-bold text-sky-300">18 &amp; 26</div>
                            <div class="text-xs text-blue-100/80 mt-0.5">Poin ceklis Surat 1 &amp; Surat 2 terstandar</div>
                        </div>
                        <div class="rounded-md bg-white/5 border border-white/10 p-3.5">
                            <div class="font-numeric text-lg font-bold text-sky-300">A4 / F4</div>
                            <div class="text-xs text-blue-100/80 mt-0.5">Ekspor presisi 1 halaman PDF &amp; Word</div>
                        </div>
                        <div class="rounded-md bg-white/5 border border-white/10 p-3.5">
                            <div class="font-numeric text-lg font-bold text-sky-300">Auto</div>
                            <div class="text-xs text-blue-100/80 mt-0.5">Sinkronisasi data &amp; hitung sisa pagu</div>
                        </div>
                    </div>
                </div>

                <div class="relative z-10 text-xs text-blue-200/70 flex items-center justify-between">
                    <span>Dinas Perumahan dan Kawasan Permukiman Prov. Sumsel</span>
                    <span class="font-numeric">v1.0</span>
                </div>
            </div>

            <!-- Right Auth Form Column -->
            <div class="lg:col-span-6 xl:col-span-5 flex flex-col justify-center items-center px-6 py-10 sm:px-10 bg-canvas">
                <div class="w-full max-w-md flex flex-col gap-6">
                    <!-- Mobile Brand Header -->
                    <div class="flex lg:hidden flex-col items-center text-center gap-2">
                        <div class="h-12 w-12 rounded-lg bg-civic-900 flex items-center justify-center shadow-xs">
                            <x-application-logo class="w-8 h-8 text-sky-300" />
                        </div>
                        <div>
                            <h1 class="text-lg font-bold text-slate-900">Aplikasi Ceklis Penerbitan SPM</h1>
                            <p class="text-xs text-slate-600">Dinas Perumahan dan Kawasan Permukiman Prov. Sumsel</p>
                        </div>
                    </div>

                    <div class="bg-white border border-slate-200 rounded-lg shadow-xs p-7 sm:p-8">
                        {{ $slot }}
                    </div>

                    <div class="rounded-md bg-civic-50/70 border border-civic-200/80 px-4 py-3 text-xs text-slate-600 leading-relaxed text-center">
                        Akses sistem bersifat <strong class="text-slate-800">internal terbatas</strong>. Hubungi Administrator Sub Bagian Keuangan apabila Anda memerlukan akun baru atau pemulihan akses.
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>
