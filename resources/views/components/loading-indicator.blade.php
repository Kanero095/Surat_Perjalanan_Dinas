<!-- Initial Page Boot Progress Bar (fades out automatically once loaded) -->
<div
    id="app-boot-progress"
    class="fixed top-0 left-0 z-[80] h-[3px] w-1/3 bg-sky-400 transition-all duration-300 ease-out pointer-events-none"
></div>

<!-- Navigation / Action Top Progress Bar -->
<div
    id="app-progress-bar"
    class="fixed top-0 inset-x-0 z-[75] h-[3px] bg-civic-200/40 overflow-hidden opacity-0 pointer-events-none transition-opacity duration-150"
>
    <div id="app-progress-fill" class="h-full w-2/3 bg-gradient-to-r from-sky-400 via-civic-500 to-sky-300 rounded-r-full"></div>
</div>

<!-- Subtle Bottom-Right Status Toast (Page Transitions, Filters, Download Feedback) -->
<div
    id="app-status-toast"
    role="status"
    aria-live="polite"
    class="hidden fixed bottom-5 right-5 z-[70] items-center gap-2.5 px-4 py-2.5 rounded-lg border border-slate-300 bg-white text-slate-800 shadow-lg text-xs font-semibold max-w-sm"
>
    <svg id="app-status-toast-spinner" class="w-4 h-4 text-civic-600 animate-spin shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
    </svg>

    <svg id="app-status-toast-success" class="hidden w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
    </svg>

    <svg id="app-status-toast-error" class="hidden w-4 h-4 text-rose-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
    </svg>

    <span id="app-status-toast-text">Memuat halaman...</span>
</div>

<!-- Centered Processing Overlay (Saving Forms, Deleting, Export PDF/Word) -->
<div
    id="app-loading-overlay"
    role="alertdialog"
    aria-modal="true"
    aria-labelledby="app-loading-title"
    class="hidden fixed inset-0 z-[70] items-center justify-center bg-civic-950/35 backdrop-blur-[2px] px-4"
>
    <div class="bg-white border border-slate-200 rounded-lg shadow-xl px-6 py-5 max-w-sm w-full flex items-center gap-4">
        <div class="h-10 w-10 rounded-full bg-civic-50 border border-civic-200 flex items-center justify-center shrink-0">
            <svg class="w-5 h-5 text-civic-600 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
            </svg>
        </div>
        <div class="min-w-0">
            <div id="app-loading-title" class="text-sm font-bold text-slate-900">Memproses...</div>
            <div id="app-loading-subtitle" class="text-xs text-slate-500 mt-0.5 leading-snug">Mohon tunggu sebentar...</div>
        </div>
    </div>
</div>
