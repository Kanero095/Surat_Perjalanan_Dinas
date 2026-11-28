const NAV_DELAY_MS = 120;

export function initLoadingManager() {
    const progressBar = document.getElementById('app-progress-bar');
    const progressFill = document.getElementById('app-progress-fill');
    const overlay = document.getElementById('app-loading-overlay');
    const overlayTitle = document.getElementById('app-loading-title');
    const overlaySubtitle = document.getElementById('app-loading-subtitle');
    const toast = document.getElementById('app-status-toast');
    const toastText = document.getElementById('app-status-toast-text');
    const toastSpinner = document.getElementById('app-status-toast-spinner');
    const toastIconSuccess = document.getElementById('app-status-toast-success');
    const toastIconError = document.getElementById('app-status-toast-error');

    if (!progressBar || !overlay || !toast) {
        return;
    }

    let navTimer = null;
    let toastHideTimer = null;
    let activeButtons = [];

    function showProgressBar() {
        progressBar.classList.remove('opacity-0', 'pointer-events-none');
        progressBar.classList.add('opacity-100');
        if (progressFill) {
            progressFill.classList.add('animate-civic-progress');
        }
    }

    function hideProgressBar() {
        if (progressFill) {
            progressFill.classList.remove('animate-civic-progress');
        }
        progressBar.classList.remove('opacity-100');
        progressBar.classList.add('opacity-0', 'pointer-events-none');
    }

    function showOverlay(title, subtitle = 'Mohon tunggu sebentar...') {
        if (overlayTitle) {
            overlayTitle.textContent = title;
        }
        if (overlaySubtitle) {
            overlaySubtitle.textContent = subtitle;
        }
        overlay.classList.remove('hidden');
        overlay.classList.add('flex');
        document.body.setAttribute('aria-busy', 'true');
    }

    function hideOverlay() {
        overlay.classList.add('hidden');
        overlay.classList.remove('flex');
        document.body.removeAttribute('aria-busy');
    }

    function showToast(message, type = 'loading', autoHideMs = 0) {
        if (toastHideTimer) {
            clearTimeout(toastHideTimer);
            toastHideTimer = null;
        }

        if (toastText) {
            toastText.textContent = message;
        }

        toastSpinner?.classList.toggle('hidden', type !== 'loading');
        toastIconSuccess?.classList.toggle('hidden', type !== 'success');
        toastIconError?.classList.toggle('hidden', type !== 'error');

        toast.classList.remove('border-slate-300', 'border-emerald-300', 'border-rose-300', 'bg-white', 'bg-emerald-50', 'bg-rose-50', 'text-slate-800', 'text-emerald-900', 'text-rose-900');

        if (type === 'success') {
            toast.classList.add('border-emerald-300', 'bg-emerald-50', 'text-emerald-900');
        } else if (type === 'error') {
            toast.classList.add('border-rose-300', 'bg-rose-50', 'text-rose-900');
        } else {
            toast.classList.add('border-slate-300', 'bg-white', 'text-slate-800');
        }

        toast.classList.remove('hidden');
        toast.classList.add('flex');

        if (autoHideMs > 0) {
            toastHideTimer = setTimeout(() => {
                hideToast();
            }, autoHideMs);
        }
    }

    function hideToast() {
        if (toastHideTimer) {
            clearTimeout(toastHideTimer);
            toastHideTimer = null;
        }
        toast.classList.add('hidden');
        toast.classList.remove('flex');
    }

    function restoreButtons() {
        for (const entry of activeButtons) {
            entry.button.disabled = false;
            entry.button.classList.remove('opacity-75', 'cursor-wait');
            entry.button.innerHTML = entry.originalHtml;
        }
        activeButtons = [];

        document.querySelectorAll('form[data-submitting="true"]').forEach((form) => {
            delete form.dataset.submitting;
        });
    }

    function resetAll() {
        if (navTimer) {
            clearTimeout(navTimer);
            navTimer = null;
        }
        hideProgressBar();
        hideOverlay();
        hideToast();
        restoreButtons();
    }

    function setButtonLoading(button, label = 'Memproses...') {
        if (!button || button.disabled) {
            return;
        }

        const originalHtml = button.innerHTML;
        activeButtons.push({ button, originalHtml });

        const spinnerSvg = '<svg class="w-4 h-4 animate-spin shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg>';

        queueMicrotask(() => {
            button.disabled = true;
            button.classList.add('opacity-75', 'cursor-wait');
            button.innerHTML = `<span class="inline-flex items-center gap-1.5">${spinnerSvg}<span>${label}</span></span>`;
        });
    }

    function isSameOriginNavLink(link, event) {
        if (!link || event.defaultPrevented) {
            return false;
        }

        if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey || event.button !== 0) {
            return false;
        }

        if (link.hasAttribute('download') || link.hasAttribute('data-no-loading') || link.hasAttribute('data-export-download')) {
            return false;
        }

        if (link.hasAttribute('onclick')) {
            return false;
        }

        const target = (link.getAttribute('target') || '').toLowerCase();
        if (target && target !== '_self') {
            return false;
        }

        const rawHref = (link.getAttribute('href') || '').trim();
        if (!rawHref || rawHref.startsWith('#') || rawHref.startsWith('javascript:') || rawHref.startsWith('mailto:') || rawHref.startsWith('tel:')) {
            return false;
        }

        try {
            const url = new URL(link.href, window.location.href);
            if (url.origin !== window.location.origin) {
                return false;
            }
            if (url.pathname === window.location.pathname && url.search === window.location.search && url.hash) {
                return false;
            }

            return true;
        } catch {
            return false;
        }
    }

    async function handleExportDownload(link, event) {
        if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey || event.button !== 0) {
            return;
        }

        event.preventDefault();

        const url = link.href;
        const label = link.dataset.exportLabel || 'Menyiapkan dokumen cetak...';
        const subtitle = link.dataset.exportSubtitle || 'Menyusun tata letak dokumen secara otomatis, mohon tunggu...';
        const fallbackFilename = link.dataset.exportFilename || 'Ceklis-SPM';

        showProgressBar();
        showOverlay(label, subtitle);

        try {
            const response = await fetch(url, {
                method: 'GET',
                credentials: 'same-origin',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });

            if (response.redirected && response.url.includes('/login')) {
                window.location.href = response.url;

                return;
            }

            if (!response.ok) {
                throw new Error(`HTTP ${response.status}`);
            }

            const contentType = (response.headers.get('Content-Type') || '').toLowerCase();
            if (contentType.includes('text/html')) {
                window.location.href = url;

                return;
            }

            const disposition = response.headers.get('Content-Disposition') || '';
            const filenameMatch = disposition.match(/filename\*?=(?:UTF-8''|"?)([^";\n]+)"?/i);
            const filename = filenameMatch ? decodeURIComponent(filenameMatch[1].trim()) : fallbackFilename;

            const blob = await response.blob();
            const objectUrl = URL.createObjectURL(blob);
            const tempLink = document.createElement('a');
            tempLink.href = objectUrl;
            tempLink.download = filename;
            tempLink.style.display = 'none';
            document.body.appendChild(tempLink);
            tempLink.click();
            document.body.removeChild(tempLink);

            setTimeout(() => URL.revokeObjectURL(objectUrl), 1500);

            hideProgressBar();
            hideOverlay();
            showToast(`Dokumen ${filename} siap diunduh.`, 'success', 2600);
        } catch {
            hideProgressBar();
            hideOverlay();
            showToast('Gagal membuat dokumen. Silakan coba lagi.', 'error', 3500);
        }
    }

    // 1. Handle initial page load progress completion
    const bootBar = document.getElementById('app-boot-progress');
    if (bootBar) {
        bootBar.style.width = '100%';
        setTimeout(() => {
            bootBar.style.opacity = '0';
            setTimeout(() => bootBar.remove(), 250);
        }, 120);
    }

    // 2. Intercept navigation & export download links
    document.addEventListener('click', (event) => {
        const exportLink = event.target.closest('a[data-export-download]');
        if (exportLink) {
            handleExportDownload(exportLink, event);

            return;
        }

        const link = event.target.closest('a');
        if (!isSameOriginNavLink(link, event)) {
            return;
        }

        showProgressBar();

        if (navTimer) {
            clearTimeout(navTimer);
        }

        navTimer = setTimeout(() => {
            showToast('Memuat halaman...', 'loading');
        }, NAV_DELAY_MS);
    });

    // 3. Intercept all form submissions (save, edit, delete, login, filter, logout)
    document.addEventListener('submit', (event) => {
        const form = event.target;
        if (!(form instanceof HTMLFormElement) || event.defaultPrevented || form.hasAttribute('data-no-loading')) {
            return;
        }

        if (form.dataset.submitting === 'true') {
            event.preventDefault();

            return;
        }

        form.dataset.submitting = 'true';

        const method = (form.getAttribute('method') || 'GET').toUpperCase();
        const isGetForm = method === 'GET';
        const customMessage = form.dataset.loadingText || (isGetForm ? 'Memuat data...' : 'Menyimpan perubahan...');
        const customSubtitle = form.dataset.loadingSubtitle || 'Sedang memproses permintaan Anda ke server...';

        showProgressBar();

        const submitter = event.submitter instanceof HTMLButtonElement
            ? event.submitter
            : form.querySelector('button[type="submit"]');

        if (submitter) {
            const btnLabel = submitter.dataset.loadingButton || (isGetForm ? 'Memuat...' : 'Memproses...');
            setButtonLoading(submitter, btnLabel);
        }

        if (isGetForm) {
            showToast(customMessage, 'loading');
        } else {
            showOverlay(customMessage, customSubtitle);
        }
    });

    // 4. Reset loading state when navigating via Browser Back/Forward (bfcache)
    window.addEventListener('pageshow', () => {
        resetAll();
    });

    // Expose helper globally if needed by custom Alpine triggers
    window.appLoading = {
        showOverlay,
        hideOverlay,
        showToast,
        hideToast,
        showProgressBar,
        hideProgressBar,
        resetAll,
    };
}
