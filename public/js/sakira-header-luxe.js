(() => {
  function decorate() {
    const body = document.querySelector('.sakira-page-body');
    const title = body?.querySelector('h1');
    if (!title || title.closest('dialog,[role="dialog"],.report-paper')) return;
    const selectors = '.sp-heading,.page-header,.pa-hero,.pd-hero,.pm-hero,.rh-hero,.ip-hero,.ea-hero,.yk-heading,.kn-hero,.pkm-hero,.report-portal-header,.hero,.mh-hero,.mm-hero,.mp-hero,.cp-hero,.sk-hero';
    let panel = title.closest(selectors);
    if (!panel) {
      const parent = title.parentElement;
      if (parent.matches('header') && !parent.querySelector('table,form,article')) panel = parent;
      else {
        panel = document.createElement('div');
        title.before(panel);
        panel.append(title);
      }
    }
    panel.classList.add('sakira-luxe-heading');
    title.classList.add('sakira-luxe-title');
    const copy = title.querySelector('small');
    if (copy && panel.matches('.sp-heading')) {
      const subtitle = document.createElement('p');
      subtitle.className = 'sakira-luxe-subtitle';
      subtitle.textContent = 'Ringkasan kinerja dalam satu tampilan.';
      copy.remove();
      title.after(subtitle);
    }
    if (panel.matches('.sp-heading') && !panel.querySelector('.sakira-luxe-eyebrow')) {
      const label = document.createElement('span');
      label.className = 'sakira-luxe-eyebrow';
      label.textContent = 'SAKIRA / BERANDA';
      panel.prepend(label);
    }
    const tools = document.querySelector('.sx-tools');
    if (tools && !panel.contains(tools)) {
      const row = tools.closest('.sx-global-row');
      panel.append(tools);
      if (row && !row.children.length) row.remove();
    }
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', decorate, { once: true });
  else decorate();
})();
