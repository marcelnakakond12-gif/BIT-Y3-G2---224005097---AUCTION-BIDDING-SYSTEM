(() => {
    const api = window.AUCTION_API_URL;
    const csrf = window.AUCTION_CSRF_TOKEN;
    const notify = (message, error = false) => {
        let node = document.querySelector('.ajax-notice');
        if (!node) { node = document.createElement('p'); node.className = `flash-message ajax-notice ${error ? 'flash-error' : 'flash-success'}`; node.setAttribute('role', error ? 'alert' : 'status'); document.querySelector('main')?.prepend(node); }
        node.className = `flash-message ajax-notice ${error ? 'flash-error' : 'flash-success'}`;
        node.textContent = message;
    };
    const request = async (payload) => {
        if (!api) throw new Error('Dashboard actions are temporarily unavailable. Refresh the page and try again.');
        const response = await fetch(api, { method: 'POST', headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' }, body: JSON.stringify({ ...payload, csrf_token: csrf }) });
        const data = await response.json();
        if (!response.ok || !data.ok) throw new Error(data.message || 'Request failed.');
        return data;
    };
    const formAction = { edit_bid: 'edit_bid', delete_bid: 'delete_bid', edit_item: 'edit_item', delete_item: 'delete_item' };

    document.addEventListener('click', event => {
        if (!(event.target instanceof Element)) return;
        const closeButton = event.target.closest('[data-close-dialog]');
        if (closeButton) {
            closeButton.closest('dialog')?.close();
            return;
        }

        const bidButton = event.target.closest('[data-bid-action]');
        if (bidButton) {
            const card = bidButton.closest('[data-bid-id]');
            const isEdit = bidButton.dataset.bidAction === 'edit';
            const dialog = document.getElementById(isEdit ? 'edit-bid-dialog' : 'delete-bid-dialog');
            if (!card || !dialog) return;
            const form = dialog.querySelector('form');
            form.elements.bid_id.value = card.dataset.bidId;
            dialog.querySelector('.dashboard-dialog-item').textContent = card.querySelector('h3')?.textContent.trim() || 'this auction';
            if (isEdit) {
                const bidAmount = card.querySelectorAll('.auction-prices strong')[1]?.textContent.replace(/[^\d.]/g, '') || '';
                form.elements.amount.value = bidAmount;
            }
            dialog.showModal();
            if (isEdit) dialog.querySelector('[name="amount"]')?.focus({ preventScroll: true });
            return;
        }

        const itemButton = event.target.closest('[data-owned-action]');
        if (!itemButton) return;
        const card = itemButton.closest('[data-item-id]');
        const isEdit = itemButton.dataset.ownedAction === 'edit';
        const dialog = document.getElementById(isEdit ? 'edit-owned-item-dialog' : 'delete-owned-item-dialog');
        if (!card || !dialog) return;
        const form = dialog.querySelector('form');
        form.elements.item_id.value = card.dataset.itemId;
        if (isEdit) {
            form.elements.title.value = card.querySelector('h3')?.textContent.trim() || '';
            form.elements.description.value = card.dataset.description || '';
            form.elements.starting_price.value = card.querySelector('.auction-prices strong')?.textContent.replace(/[^\d.]/g, '') || '';
            form.elements.end_time.value = card.dataset.endTime || '';
        } else {
            dialog.querySelector('.dashboard-dialog-item').textContent = card.querySelector('h3')?.textContent.trim() || 'this item';
        }
        dialog.showModal();
        if (isEdit) form.elements.title.focus({ preventScroll: true });
    });

    document.addEventListener('submit', async event => {
        const form = event.target;
        if (!(form instanceof HTMLFormElement)) return;
        const type = form.elements.form_type?.value;
        const action = formAction[type];
        const closeForm = form.querySelector('input[name="item_id"]') && form.action.includes('close-auction');
        const bidForm = form.id === 'bid-form';
        if (!action && !closeForm && !bidForm) return;
        event.preventDefault();
        const submit = form.querySelector('[type="submit"]');
        if (submit) submit.disabled = true;
        try {
            const values = Object.fromEntries(new FormData(form).entries());
            const payload = action ? { ...values, action } : closeForm
                ? { action: 'close_auction', item_id: values.item_id }
                : { action: 'place_bid', item_id: values.item_id, amount: values.bid_amount };
            const data = await request(payload);
            const cardSelector = action?.endsWith('_bid') ? `[data-bid-id="${CSS.escape(values.bid_id)}"]` : `[data-item-id="${CSS.escape(values.item_id)}"]`;
            const card = document.querySelector(cardSelector);
            if (action === 'delete_bid' || action === 'delete_item') card?.remove();
            else if (action === 'edit_bid' && card) {
                const prices = card.querySelectorAll('.auction-prices strong');
                if (prices[1]) prices[1].textContent = `Rwf ${Number(data.amount).toFixed(2)}`;
                if (prices[2]) prices[2].textContent = `Rwf ${Number(data.highest_bid).toFixed(2)}`;
            } else if (action === 'edit_item' && card) {
                card.querySelector('h3').textContent = data.item.title;
                card.dataset.description = data.item.description;
                card.dataset.endTime = data.item.end_time;
                const price = card.querySelector('.auction-prices strong'); if (price) price.textContent = `Rwf ${Number(data.item.starting_price).toFixed(2)}`;
                card.querySelector('.time-badge').textContent = `Ends ${new Date(data.item.end_time).toLocaleString()}`;
            } else if (bidForm) {
                const itemCard = document.querySelector(`.auction-home [data-item-id="${CSS.escape(values.item_id)}"]`);
                if (itemCard) {
                    const vals = itemCard.querySelectorAll('.auction-prices strong');
                    if (vals[1]) vals[1].textContent = `Rwf ${Number(data.highest_bid).toFixed(2)}`;
                    const count = itemCard.querySelector('.auction-card-footer > span'); if (count) count.textContent = `${data.bid_count} bids`;
                }
                form.reset(); document.getElementById('place-bid')?.close();
            } else if (closeForm && card) {
                card.querySelector('.auction-card-footer')?.replaceChildren(document.createTextNode('Auction result recorded'));
            }
            if (!closeForm && !bidForm) form.closest('dialog')?.close();
            notify(data.message);
        } catch (error) { notify(error.message, true); }
        finally { if (submit) submit.disabled = false; }
    });

    document.addEventListener('click', event => {
        const trigger = event.target.closest('[data-bid-item]');
        if (!trigger) return;
        const card = trigger.closest('[data-item-id]');
        const dialog = document.getElementById('place-bid');
        if (!dialog) return;
        document.getElementById('bid-item-id').value = trigger.dataset.bidItem;
        document.getElementById('bid-item-name').textContent = `Place a bid on ${card?.querySelector('h3')?.textContent.trim() || 'this item'}.`;
        dialog.showModal(); document.getElementById('bid-amount')?.focus({ preventScroll: true });
    });
    document.getElementById('close-bid-dialog')?.addEventListener('click', () => document.getElementById('place-bid')?.close());
})();
