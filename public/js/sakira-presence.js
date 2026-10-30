const endpoint = document.body.dataset.presenceUrl;
const list = document.querySelector('[data-presence-users]');
const status = document.querySelector('[data-presence-status]');
let busy = false;
async function refreshPresence() {
    if (!endpoint || busy || document.hidden) return;
    busy = true;
    try {
        const response = await fetch(endpoint, { credentials: 'same-origin', headers: { Accept: 'application/json' }, signal: AbortSignal.timeout(10000) });
        if (!response.ok) throw new Error('Presence unavailable');
        const data = await response.json();
        if (!Array.isArray(data.users)) throw new Error('Invalid presence');
        if (list) {
            const fragment = document.createDocumentFragment();
            for (const user of data.users) {
                if (typeof user.name !== 'string') continue;
                const row = document.createElement('li');
                const avatar = document.createElement('span');
                avatar.className = 'db-online-avatar';
                avatar.setAttribute('aria-hidden', 'true');
                avatar.textContent = Array.from(user.name)[0] || '?';
                const name = document.createElement('span');
                name.textContent = user.name;
                const dot = document.createElement('i');
                dot.className = 'db-online-dot';
                dot.setAttribute('aria-label', 'Aktif');
                row.append(avatar, name, dot);
                fragment.append(row);
            }
            list.replaceChildren(fragment);
            const count = document.querySelector('[data-presence-count]');
            if (count) count.textContent = String(list.children.length);
        }
        if (status) status.textContent = data.database_sessions ? 'Aktif dalam 5 menit terakhir' : 'Menampilkan akun Anda';
    } catch {
        if (status) status.textContent = 'Daftar belum diperbarui';
    } finally { busy = false; }
}
if (endpoint) {
    refreshPresence();
    setInterval(refreshPresence, 60000);
    document.addEventListener('visibilitychange', () => { if (!document.hidden) refreshPresence(); });
}
