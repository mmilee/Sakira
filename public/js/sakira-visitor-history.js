(() => {
    'use strict';
    const panels = document.querySelectorAll('[data-sv-history]');
    const numbers = new Intl.NumberFormat('id-ID');
    const dates = new Intl.DateTimeFormat('id-ID', {day:'numeric', month:'long', year:'numeric', timeZone:'UTC'});
    const parts = new Intl.DateTimeFormat('en-GB', {timeZone:'Asia/Makassar', year:'numeric', month:'2-digit', day:'2-digit'}).formatToParts(new Date());
    const part = key => parts.find(item => item.type === key).value;
    const today = `${part('year')}-${part('month')}-${part('day')}`;
    const prior = days => {
        const value = new Date(today + 'T00:00:00Z');
        value.setUTCDate(value.getUTCDate() - days);
        return value.toISOString().slice(0,10);
    };

    for (const panel of panels) {
        if (panel.dataset.historyStarted) continue;
        let endpoint;
        try { endpoint = new URL(panel.dataset.endpoint, window.location.href); } catch { continue; }
        if (endpoint.origin !== window.location.origin) continue;
        panel.dataset.historyStarted = 'true';
        const form = panel.querySelector('[data-sv-history-form]');
        const start = form.elements.namedItem('start'), end = form.elements.namedItem('end');
        const message = panel.querySelector('[data-sv-history-message]');
        const wrap = panel.querySelector('[data-sv-history-table-wrap]');
        const rows = panel.querySelector('[data-sv-history-rows]');
        const caption = panel.querySelector('[data-sv-history-caption]');
        start.max = end.max = today;
        start.value = prior(6); end.value = today;
        let sequence = 0, controller;

        async function load() {
            const ticket = ++sequence;
            controller?.abort();
            panel.removeAttribute('aria-busy');
            if (!form.reportValidity()) return;
            const first = new Date(start.value + 'T00:00:00Z'), last = new Date(end.value + 'T00:00:00Z');
            const difference = (last - first) / 86400000;
            if (!Number.isFinite(difference) || difference < 0 || difference > 30 || end.value > today) {
                message.textContent = 'Pilih maksimal 31 hari, berurutan dan tidak melewati hari ini.';
                wrap.hidden = true; return;
            }
            const requestController = new AbortController();
            controller = requestController;
            const timeout = setTimeout(() => requestController.abort(), 8000);
            const url = new URL(endpoint.href);
            url.searchParams.set('start', start.value); url.searchParams.set('end', end.value);
            const selectedStart = start.value, selectedEnd = end.value;
            message.textContent = 'Memuat riwayat…'; wrap.hidden = true;
            panel.setAttribute('aria-busy', 'true');
            try {
                const response = await fetch(url.href, {credentials:'same-origin', cache:'no-store', headers:{Accept:'application/json'}, signal:requestController.signal});
                const data = await response.json();
                if (ticket !== sequence) return;
                if (!response.ok || !data.available) throw new Error(data.message || 'Riwayat belum tersedia. Coba lagi.');
                if (data.start !== selectedStart || data.end !== selectedEnd || !Array.isArray(data.days) || data.days.length !== difference + 1
                    || !Number.isSafeInteger(data.range_total) || data.range_total < 0
                    || data.days.some(item => !/^\d{4}-\d{2}-\d{2}$/.test(item.date) || (item.visitors !== null && (!Number.isSafeInteger(item.visitors) || item.visitors < 0)))) {
                    throw new Error('Riwayat tidak dapat dibaca. Coba lagi.');
                }
                rows.replaceChildren();
                for (const day of data.days) {
                    const tr = document.createElement('tr');
                    const label = document.createElement('td'), value = document.createElement('td');
                    label.textContent = dates.format(new Date(day.date + 'T00:00:00Z'));
                    value.textContent = day.visitors === null ? 'Belum tercatat' : numbers.format(day.visitors);
                    if (day.visitors === null) value.className = 'sv-history-unknown';
                    tr.append(label, value); rows.appendChild(tr);
                }
                caption.textContent = dates.format(first) + ' – ' + dates.format(last) + ' · WITA';
                message.textContent = data.recording_since === null ? 'Belum ada kunjungan yang tercatat.' : 'Total kunjungan pada periode ini: ' + numbers.format(data.range_total) + '.';
                wrap.hidden = false;
            } catch (error) {
                if (ticket === sequence) {
                    message.textContent = error.name === 'AbortError' ? 'Koneksi terlalu lama. Tekan Tampilkan untuk mencoba lagi.' : (error.message || 'Riwayat belum tersedia. Coba lagi.');
                }
            } finally {
                clearTimeout(timeout);
                if (ticket === sequence) panel.removeAttribute('aria-busy');
            }
        }
        form.addEventListener('submit', event => { event.preventDefault(); load(); });
        panel.addEventListener('toggle', () => { if (panel.open) load(); });
        panel.querySelectorAll('[data-sv-history-recent]').forEach(button => button.addEventListener('click', () => {
            start.value = prior(Number(button.dataset.svHistoryRecent) - 1); end.value = today; load();
        }));
    }
})();
