/**
 * DVD catalog filter chips: swap the catalog without a full page reload.
 * Avoids the flash, the scroll jump and the chip bar snapping back on phones.
 * Without JS (or on any fetch error) the chips stay plain links.
 */
async function loadCatalog(url, { push = true } = {}) {
    const current = document.querySelector('[data-catalog]');
    if (!current) return false;

    const response = await fetch(url, { headers: { Accept: 'text/html' }, credentials: 'same-origin' });
    if (!response.ok || response.redirected) throw new Error('catalog fetch failed');

    const doc = new DOMParser().parseFromString(await response.text(), 'text/html');
    const next = doc.querySelector('[data-catalog]');
    if (!next) throw new Error('catalog markup missing');

    const chipScroll = current.querySelector('[data-catalog-chips]')?.scrollLeft ?? 0;
    current.replaceWith(next);
    const chips = next.querySelector('[data-catalog-chips]');
    if (chips) chips.scrollLeft = chipScroll;

    if (push) history.pushState({ catalog: true }, '', url);
    document.title = doc.title;
    return true;
}

export function initCatalogFilter() {
    document.addEventListener('click', async (event) => {
        const link = event.target.closest('a[data-catalog-filter]');
        if (!link || event.defaultPrevented || event.button !== 0
            || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;

        event.preventDefault();
        if (link.getAttribute('aria-current') === 'true') return;
        try {
            await loadCatalog(link.href);
            document.querySelector('[data-catalog] [data-catalog-filter][aria-current="true"]')?.focus({ preventScroll: true });
        } catch {
            window.location.href = link.href;
        }
    });

    window.addEventListener('popstate', async () => {
        if (!document.querySelector('[data-catalog]')) return;
        try {
            await loadCatalog(window.location.href, { push: false });
        } catch {
            window.location.reload();
        }
    });
}
