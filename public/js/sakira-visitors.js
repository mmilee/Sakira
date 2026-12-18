(() => {
    'use strict';
    if (window.sakiraVisitorsStarted) return;
    const script = document.querySelector('script[data-sakira-visitors-endpoint]');
    if (!script?.dataset.sakiraVisitorsEndpoint) return;
    const endpoint = new URL(script.dataset.sakiraVisitorsEndpoint, window.location.href);
    if (endpoint.origin !== window.location.origin) return;
    window.sakiraVisitorsStarted = true;
    const roots = [...document.querySelectorAll('[data-sv-root]')];
    const bytes = new Uint8Array(16);
    if (window.crypto?.getRandomValues) window.crypto.getRandomValues(bytes);
    else for (let i = 0; i < bytes.length; i++) bytes[i] = Math.floor(Math.random() * 256);
    const tab = Array.from(bytes, byte => byte.toString(16).padStart(2, '0')).join('');
    const number = new Intl.NumberFormat('id-ID');
    let busy = false, hadData = false, suspended = false, requested = false, started = false, sequence = 0;
    function placeAboveTransport() {
        for (const root of roots) {
            const anchor = document.getElementById('sakira-transport-scene') || document.getElementById('sakira-global-footer');
            const target = anchor?.parentElement || document.querySelector('.sakira-page-body');
            if (!target) continue;
            if (anchor) { if (root.parentElement !== target || root.nextElementSibling !== anchor) target.insertBefore(root, anchor); }
            else if (target.lastElementChild !== root) target.appendChild(root);
        }
    }
    placeAboveTransport();
    document.addEventListener('DOMContentLoaded', placeAboveTransport, { once: true });
    const pageBody = document.querySelector('.sakira-page-body');
    if (roots.length && pageBody && !document.getElementById('sakira-transport-scene') && 'MutationObserver' in window) {
        const observer = new MutationObserver(() => {
            if (document.getElementById('sakira-transport-scene')) { observer.disconnect(); placeAboveTransport(); }
        });
        observer.observe(pageBody, { childList: true });
    }
    function status(message, error) {
        for (const root of roots) {
            root.classList.toggle('is-error', error);
            root.classList.toggle('is-stale', error && hadData);
            const label = root.querySelector('[data-sv-status]');
            if (label) label.textContent = message;
        }
    }
    function url(state, ticket) {
        const result = new URL(endpoint.href);
        result.searchParams.set('tab', tab);
        result.searchParams.set('state', state);
        result.searchParams.set('seq', String(ticket));
        return result.href;
    }
    async function refresh() {
        if (document.hidden || suspended) return;
        if (busy) { requested = true; return; }
        busy = true; started = true;
        const ticket = ++sequence;
        const abort = new AbortController();
        const timeout = setTimeout(() => abort.abort(), 8000);
        try {
            const response = await fetch(url('visible', ticket), {
                credentials: 'same-origin', cache: 'no-store',
                headers: { Accept: 'application/json' }, signal: abort.signal,
            });
            if (!response.ok) throw new Error('Unavailable');
            const data = await response.json();
            if (ticket !== sequence || document.hidden || suspended) return;
            const fields = ['today', 'total', 'online', 'logged_in'];
            if (!data.available || fields.some(key => !Number.isSafeInteger(data[key]) || data[key] < 0)) throw new Error('Unavailable');
            for (const root of roots) root.querySelectorAll('[data-sv-value]').forEach(node => {
                if (fields.includes(node.dataset.svValue)) node.textContent = number.format(data[node.dataset.svValue]);
            });
            hadData = true;
            const updated = new Date(data.updated_at);
            const time = Number.isFinite(updated.getTime()) ? updated.toLocaleTimeString('id-ID', {timeZone:'Asia/Makassar',hour:'2-digit',minute:'2-digit',second:'2-digit'}) + ' WITA' : 'baru saja';
            status('Diperbarui ' + time + ' · tiap 10 detik', false);
        } catch {
            if (ticket === sequence && !document.hidden && !suspended) status(hadData ? 'Koneksi terputus · angka terakhir' : 'Statistik belum tersedia.', true);
        } finally {
            clearTimeout(timeout); busy = false;
            if (requested) { requested = false; if (!document.hidden && !suspended) refresh(); }
        }
    }
    function release(state) {
        if (!started) return;
        const ticket = ++sequence;
        fetch(url(state, ticket), { credentials:'same-origin', cache:'no-store', keepalive:true, headers:{Accept:'application/json'} }).catch(() => {});
    }
    refresh();
    setInterval(refresh, 10000);
    document.addEventListener('visibilitychange', () => {
        if (document.hidden) release('hidden'); else refresh();
    });
    window.addEventListener('pagehide', () => { suspended = true; release('leave'); });
    window.addEventListener('pageshow', event => {
        if (suspended || event.persisted) { suspended = false; refresh(); }
    });
})();
