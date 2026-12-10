(() => {
    const main = document.querySelector("main");
    const itemContainers = Array.from(main?.querySelectorAll(".auction-grid") ?? []);
    if (!main || itemContainers.length === 0) return;

    // Build the dialog from a template so adding it does not recreate the
    // existing main contents or remove their event listeners.
    const dialogTemplate = document.createElement("template");
    dialogTemplate.innerHTML = `
        <dialog class="auction-details-dialog" aria-labelledby="auction-details-title">
            <button class="dialog-close" type="button" aria-label="Close auction details">&times;</button>
            <div class="auction-details-content">
                <p class="section-eyebrow">Auction item details</p>
                <div class="auction-details-picture" role="img" aria-label="Item picture placeholder">ITEM PICTURE</div>
                <div class="auction-details-heading">
                    <h2 id="auction-details-title" data-detail-title></h2>
                    <span class="auction-status" data-detail-status></span>
                </div>
                <p class="auction-details-description" data-detail-description>
                    This is a unique item listed for auction. Review the item and its current auction information before placing a bid. A more specific description will be added for this item later.
                </p>
                <div class="auction-details-prices" data-detail-prices></div>
            </div>
        </dialog>
    `;
    const genericDescription = "This is a unique item listed for auction. Review the item and its current auction information before placing a bid. A more specific description will be added for this item later.";

    const addDetailsButton = (card) => {
        const footer = card.querySelector(".auction-card-footer");
        if (!footer || footer.querySelector(".auction-details-button")) return;
        footer.querySelector("a.view-auction-button")?.remove();
        footer.insertAdjacentHTML(
            "beforeend",
            '<button class="auction-details-button" type="button">View details</button>'
        );
    };

    itemContainers.forEach((container) => container.querySelectorAll(".auction-card").forEach(addDetailsButton));

    main.append(dialogTemplate.content);

    const dialog = main.querySelector(".auction-details-dialog");
    const title = dialog.querySelector("[data-detail-title]");
    const status = dialog.querySelector("[data-detail-status]");
    const prices = dialog.querySelector("[data-detail-prices]");
    const descriptionText = dialog.querySelector("[data-detail-description]");

    // Add a details action to cards inserted after initial page load as well.
    const cardObserver = new MutationObserver((mutations) => {
        mutations.forEach((mutation) => {
            mutation.addedNodes.forEach((node) => {
                if (!(node instanceof Element)) return;
                const containingCard = node.matches(".auction-card")
                    ? node
                    : node.closest(".auction-card");
                if (containingCard && itemContainers.some((container) => container.contains(containingCard))) {
                    addDetailsButton(containingCard);
                }
                node.querySelectorAll(".auction-card").forEach(addDetailsButton);
            });
        });
    });
    itemContainers.forEach((container) => cardObserver.observe(container, { childList: true, subtree: true }));

    // Delegate from main so cards in each section use the same handler.
    main.addEventListener("click", (event) => {
        const detailsButton = event.target.closest(".auction-details-button");
        const itemContainer = detailsButton?.closest(".auction-grid");
        if (!detailsButton || !itemContainers.includes(itemContainer)) return;

        const card = detailsButton.closest(".auction-card");
        if (!card) return;

        title.textContent = card.querySelector(".auction-card-heading h3")?.textContent.trim() ?? "Auction item";

        const cardStatus = card.querySelector(".auction-status");
        status.textContent = cardStatus?.textContent.trim() ?? "Status unavailable";
        status.className = `auction-status ${Array.from(cardStatus?.classList ?? [])
            .filter((className) => className.startsWith("status-")).join(" ")}`;

        prices.replaceChildren();
        const cardPrices = card.querySelector(".auction-prices");
        if (cardPrices) prices.append(cardPrices.cloneNode(true));
        descriptionText.textContent = card.dataset.description || genericDescription;

        dialog.showModal();
    });

    dialog.querySelector(".dialog-close").addEventListener("click", () => dialog.close());

    dialog.addEventListener("click", (event) => {
        if (event.target !== dialog) return;
        const bounds = dialog.getBoundingClientRect();
        const clickedOutside = event.clientX < bounds.left
            || event.clientX > bounds.right
            || event.clientY < bounds.top
            || event.clientY > bounds.bottom;
        if (clickedOutside) dialog.close();
    });
})();
