(() => {
    const dialog = document.getElementById("registration-dialog");
    const openButton = document.getElementById("open-registration");
    const closeButton = dialog?.querySelector(".dialog-close");

    if (!dialog || !openButton || !closeButton) return;

    openButton.addEventListener("click", () => {
        dialog.showModal();
        dialog.querySelector("#username")?.focus();
    });

    closeButton.addEventListener("click", () => dialog.close());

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

(() => {
    const bidSection = document.getElementById("place-bid");
    const bidItemName = document.getElementById("bid-item-name");
    const bidInput = document.getElementById("bid-amount");
    const bidItemId = document.getElementById("bid-item-id");
    const bidFeedback = document.getElementById("bid-feedback");
    const closeBidDialog = document.getElementById("close-bid-dialog");

    if (!bidSection || !bidItemName || !bidInput || !bidItemId || !closeBidDialog) return;

    document.querySelectorAll(".auction-card .view-auction-button").forEach((button) => {
        button.addEventListener("click", () => {
            const card = button.closest(".auction-card");
            const itemTitle = card?.querySelector(".auction-card-heading h3")?.textContent.trim();
            if (!itemTitle) return;

            bidItemName.textContent = `Bidding on: ${itemTitle}`;
            bidItemId.value = button.dataset.bidItem || card?.dataset.itemId || "";
            bidInput.value = "";
            bidInput.setCustomValidity("");
            if (bidFeedback) bidFeedback.textContent = "";
            bidSection.showModal();
            bidInput.focus({ preventScroll: true });
        });
    });

    closeBidDialog.addEventListener("click", () => bidSection.close());

    bidSection.addEventListener("click", (event) => {
        if (event.target !== bidSection) return;
        const bounds = bidSection.getBoundingClientRect();
        const clickedOutside = event.clientX < bounds.left
            || event.clientX > bounds.right
            || event.clientY < bounds.top
            || event.clientY > bounds.bottom;
        if (clickedOutside) bidSection.close();
    });
})();
