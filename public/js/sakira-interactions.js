(() => {
  'use strict';
  const progress = document.getElementById('sakira-top-progress');
  const progressFill = progress?.querySelector('span');
  const pullIndicator = document.getElementById('sakira-pull-indicator');
  const pullText = pullIndicator?.querySelector('.sakira-pull-text');
  const toastRegion = document.getElementById('sakira-toast-region');
  let progressTimer = null;
  let progressValue = 0;
  let pullStartY = 0;
  let pullDistance = 0;
  let refreshing = false;
  let toastCounter = 0;

  function startProgress() {
    if (!progress || !progressFill) return;
    clearInterval(progressTimer);
    progressValue = 12;
    progress.classList.add('is-active');
    progressFill.style.width = progressValue + '%';
    progressTimer = setInterval(() => {
      if (progressValue < 88) {
        progressValue += Math.max(1, (88 - progressValue) * 0.08);
        progressFill.style.width = progressValue + '%';
      }
    }, 180);
  }
  function finishProgress() {
    if (!progress || !progressFill) return;
    clearInterval(progressTimer);
    progressFill.style.width = '100%';
    setTimeout(() => {
      progress.classList.remove('is-active');
      progressFill.style.width = '0%';
    }, 260);
  }
  window.SaKiRaUI = window.SaKiRaUI || {};
  window.SaKiRaUI.startProgress = startProgress;
  window.SaKiRaUI.finishProgress = finishProgress;

  window.SaKiRaUI.toast = function (message, type = 'success', title = '') {
    if (!toastRegion) return;
    const validTypes = ['success', 'error', 'info', 'warning'];
    type = validTypes.includes(type) ? type : 'info';
    const defaults = {success:['✓','Berhasil'],error:['×','Terjadi kesalahan'],info:['i','Informasi'],warning:['!','Perhatian']};
    const [symbol, defaultTitle] = defaults[type];
    const toast = document.createElement('div');
    toast.className = `sakira-toast sakira-toast--${type}`;
    toast.setAttribute('role', type === 'error' ? 'alert' : 'status');
    const icon = document.createElement('div'); icon.className = 'sakira-toast-icon'; icon.textContent = symbol;
    const content = document.createElement('div');
    const heading = document.createElement('div'); heading.className = 'sakira-toast-title'; heading.textContent = title || defaultTitle;
    const body = document.createElement('div'); body.className = 'sakira-toast-message'; body.textContent = String(message ?? '');
    content.append(heading, body);
    const close = document.createElement('button'); close.className = 'sakira-toast-close'; close.type = 'button'; close.setAttribute('aria-label','Tutup notifikasi'); close.textContent = '×';
    const remove = () => { if (!toast.isConnected) return; toast.classList.add('is-leaving'); setTimeout(() => toast.remove(), 210); };
    close.addEventListener('click', remove);
    toast.append(icon, content, close); toastRegion.appendChild(toast);
    const id = ++toastCounter;
    toast.dataset.toastId = String(id);
    setTimeout(remove, 4500);
    return id;
  };

  // Navigation progress for normal same-site links and form submissions.
  document.addEventListener('click', (event) => {
    const link = event.target.closest('a[href]');
    if (!link || event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
    const href = link.getAttribute('href');
    if (!href || href.startsWith('#') || href.startsWith('javascript:') || link.target === '_blank' || link.hasAttribute('download')) return;
    try { const url = new URL(href, location.href); if (url.origin === location.origin) startProgress(); } catch (_) {}
  });
  document.addEventListener('submit', (event) => { if (event.target.matches('form')) startProgress(); }, true);
  window.addEventListener('pageshow', finishProgress);
  window.addEventListener('load', finishProgress);

  // Pull-to-refresh is enabled on touch screens when the page is already at scroll top.
  // The refresh callback can be replaced by defining window.sakiraRefreshData before this script runs.
  const isTouch = ('ontouchstart' in window) || navigator.maxTouchPoints > 0;
  if (isTouch && pullIndicator) {
    document.addEventListener('touchstart', (event) => {
      if (window.scrollY <= 0 && event.touches.length === 1 && !refreshing) {
        pullStartY = event.touches[0].clientY; pullDistance = 0;
      } else pullStartY = 0;
    }, {passive:true});
    document.addEventListener('touchmove', (event) => {
      if (!pullStartY || refreshing || window.scrollY > 0 || event.touches.length !== 1) return;
      const delta = event.touches[0].clientY - pullStartY;
      if (delta <= 0) { pullDistance = 0; pullIndicator.classList.remove('is-visible','is-ready'); return; }
      pullDistance = Math.min(delta, 100);
      if (pullDistance > 10) {
        pullIndicator.classList.add('is-visible');
        pullIndicator.classList.toggle('is-ready', pullDistance >= 68);
        pullIndicator.style.top = Math.min(12 + pullDistance * .28, 38) + 'px';
        if (pullText) pullText.textContent = pullDistance >= 68 ? 'Lepaskan untuk menyegarkan data' : 'Tarik ke bawah untuk menyegarkan data';
      }
    }, {passive:true});
    document.addEventListener('touchend', async () => {
      const shouldRefresh = pullStartY && pullDistance >= 68 && window.scrollY <= 0;
      pullStartY = 0; pullDistance = 0;
      if (!shouldRefresh || refreshing) { if (!refreshing) hidePull(); return; }
      refreshing = true; pullIndicator.classList.add('is-visible','is-refreshing'); pullIndicator.classList.remove('is-ready');
      if (pullText) pullText.textContent = 'Memperbarui data...';
      startProgress();
      try {
        if (typeof window.sakiraRefreshData === 'function') await window.sakiraRefreshData();
        else { await new Promise(resolve => setTimeout(resolve, 450)); location.reload(); return; }
        window.SaKiRaUI.toast('Data berhasil diperbarui.','success');
      } catch (error) {
        window.SaKiRaUI.toast('Data belum berhasil diperbarui. Coba lagi.','error');
      } finally { refreshing = false; finishProgress(); hidePull(); }
    }, {passive:true});
  }
  function hidePull() {
    if (!pullIndicator) return;
    pullIndicator.classList.remove('is-visible','is-ready','is-refreshing');
    pullIndicator.style.top = '8px';
    if (pullText) pullText.textContent = 'Tarik ke bawah untuk menyegarkan data';
  }

  // Optional Laravel flash-message support: session(['success' => '...']) etc.
  const flash = window.SAKIRA_FLASH;
  if (flash && flash.message) window.SaKiRaUI.toast(flash.message, flash.type || 'success', flash.title || '');
})();
