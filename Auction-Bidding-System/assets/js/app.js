document.addEventListener('DOMContentLoaded', () => {
    const input = document.getElementById('project-search');
    const status = document.getElementById('status-filter');
    const grid = document.querySelector('.auction-listing .auction-grid');
    if (!input || !grid) return;

    let timer;
    let controller;
    let resultIds = null;
    const statusValues = { active: 'active', ended: 'completed', upcoming: 'pending' };
    let empty = document.querySelector('.auction-no-results');
    if (!empty) {
        empty = document.createElement('p'); empty.className = 'auction-no-results';
        empty.setAttribute('role', 'status'); empty.textContent = 'No auctions match your search.';
        empty.hidden = true; grid.after(empty);
    }
    const apply = () => {
        let count = 0;
        grid.querySelectorAll('.auction-card').forEach(card => {
            const cls = [...(card.querySelector('.auction-status')?.classList ?? [])].find(x => x.startsWith('status-'));
            const state = statusValues[cls?.replace('status-', '')] ?? '';
            const matches = (resultIds === null || resultIds.has(card.dataset.itemId))
                && (!status?.value || state === status.value);
            card.hidden = !matches; if (matches) count++;
        });
        empty.hidden = count > 0;
    };
    input.addEventListener('input', () => {
        clearTimeout(timer);
        timer = setTimeout(async () => {
            controller?.abort(); controller = new AbortController();
            try {
                const res = await fetch(window.AUCTION_API_URL, {
                    method: 'POST', signal: controller.signal,
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify({ action: 'search', query: input.value.trim(), csrf_token: window.AUCTION_CSRF_TOKEN })
                });
                const data = await res.json();
                if (!res.ok || !data.ok) throw new Error(data.message || 'Search failed.');
                resultIds = new Set(data.items.map(item => String(item.item_id)));
                apply();
            } catch (error) {
                if (error.name !== 'AbortError') console.error(error);
            }
        }, 500);
    });
    status?.addEventListener('change', apply);
});
