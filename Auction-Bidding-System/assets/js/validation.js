(() => {
    const rules = {
        register: {
            username: (value) => value.trim().length >= 3 ? "" : "Username must be at least 3 characters.",
            email: (value, input) => {
                if (!value.trim()) return "Email address is required.";
                return input.validity.typeMismatch ? "Enter a valid email address." : "";
            },
            password: (value) => value.length >= 8 ? "" : "Password must be at least 8 characters.",
            role: (value) => value ? "" : "Please select a role.",
            "creation-date": (value) => value ? "" : "Please select a creation date."
        },
        login: {
            "login-email": (value, input) => {
                if (!value.trim()) return "Email address is required.";
                return input.validity.typeMismatch ? "Enter a valid email address." : "";
            },
            "login-password": (value) => value.length >= 8 ? "" : "Password must be at least 8 characters."
        },
        auction: {
            email: (value, input) => {
                if (!value.trim()) return "Contact email is required.";
                if (input.validity.typeMismatch || value.trim().length > 254) return "Enter a valid email address.";
                return "";
            },
            "item-title": (value) => {
                const title = value.trim();
                if (!title) return "Enter an item title.";
                if (title.length < 3) return "Title must be at least 3 characters.";
                return title.length > 100 ? "Title must be 100 characters or fewer." : "";
            },
            "item-description": (value) => value.trim().length >= 20
                ? (value.trim().length > 2000 ? "Description must be 2000 characters or fewer." : "")
                : (value.trim() ? "Description must be at least 20 characters." : "Enter an item description."),
            "starting-price": (value) => {
                if (!value) return "Enter a starting price.";
                return /^\d+(?:\.\d{1,2})?$/.test(value)
                    && Number.isFinite(Number(value)) && Number(value) > 0
                    ? ""
                    : "Starting price must be a valid number greater than 0.00.";
            },
            "end-time": (value) => value ? "" : "Select an end time."
        },
        bid: {
            "bid-amount": (value) => {
                if (!value.trim()) return "Enter a bid amount.";
                return /^\d+(?:\.\d{1,2})?$/.test(value)
                    && Number.isFinite(Number(value)) && Number(value) > 0
                    ? ""
                    : "Bid amount must be a valid number greater than 0.00.";
            }
        }
    };

    document.querySelectorAll("form[data-validate]").forEach((form) => {
        const formRules = rules[form.dataset.validate];
        if (!formRules) return;

        const validateField = (field) => {
            const rule = formRules[field.id];
            if (!rule) return true;

            let message = rule(field.value, field);
            if (!message && !field.checkValidity()) message = field.validationMessage;
            const error = field.closest(".form-field")?.querySelector(".field-error");
            field.setAttribute("aria-invalid", String(Boolean(message)));
            if (error) error.textContent = message;
            return !message;
        };

        Object.keys(formRules).forEach((id) => {
            const field = form.querySelector(`#${id}`);
            if (!field) return;
            const eventName = field.tagName === "SELECT" ? "change" : "input";
            field.addEventListener(eventName, () => validateField(field));
            field.addEventListener("blur", () => validateField(field));
        });

        form.addEventListener("submit", (event) => {
            const fields = Object.keys(formRules)
                .map((id) => form.querySelector(`#${id}`))
                .filter(Boolean);
            const valid = fields.map(validateField).every(Boolean);
            if (!valid) {
                event.preventDefault();
                fields.find((field) => field.getAttribute("aria-invalid") === "true")?.focus();
            }
        });
    });
})();
