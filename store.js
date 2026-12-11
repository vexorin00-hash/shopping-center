(() => {
    const apiUrl = document.body.dataset.storeApi || "customer/store-api.php";
    const loginUrl = document.body.dataset.loginUrl || "login.php?return=index.php";
    let state = { cart: [], favorites: [], saved: [] };
    let loginRequired = false;
    let toastTimer;

    const element = (tag, className, text) => {
        const node = document.createElement(tag);
        if (className) node.className = className;
        if (text !== undefined) node.textContent = text;
        return node;
    };

    function showMessage(message, isError = false) {
        let notice = document.getElementById("store-message");
        if (!notice) {
            notice = element("div", "store-toast");
            notice.id = "store-message";
            notice.setAttribute("role", "status");
            document.body.append(notice);
        }
        notice.textContent = message;
        notice.hidden = false;
        notice.classList.toggle("is-error", isError);
        window.clearTimeout(toastTimer);
        toastTimer = window.setTimeout(() => { notice.hidden = true; }, 3500);
    }

    function redirectToLogin() {
        window.location.href = loginUrl;
    }

    async function sendRequest(action, productId, extra = {}) {
        const options = { method: action ? "POST" : "GET", credentials: "same-origin", headers: {} };
        if (action) {
            options.headers["Content-Type"] = "application/json";
            options.body = JSON.stringify({ action, product_id: productId, ...extra });
        }
        const response = await fetch(apiUrl, options);
        let result;
        try {
            result = await response.json();
        } catch (_) {
            throw new Error("The store could not be reached. Please try again.");
        }
        if (response.status === 401 || result.login_required) {
            loginRequired = true;
            if (action) redirectToLogin();
            return result;
        }
        if (!response.ok || !result.success) {
            throw new Error(result.message || "Your change could not be saved.");
        }
        return result;
    }

    function updateCounts() {
        const cartCount = state.cart.reduce((total, item) => total + Number(item.quantity || 0), 0);
        const wishlistCount = state.favorites.length + state.saved.length;
        document.querySelectorAll("[data-cart-count]").forEach(node => { node.textContent = String(cartCount); });
        document.querySelectorAll("[data-wishlist-count]").forEach(node => { node.textContent = String(wishlistCount); });
    }

    function syncProductButtons() {
        const favoriteIds = new Set(state.favorites.map(item => String(item.id)));
        const savedIds = new Set(state.saved.map(item => String(item.id)));
        document.querySelectorAll("[data-store-action][data-product-id]").forEach(button => {
            const id = String(button.dataset.productId);
            const action = button.dataset.storeAction;
            const active = action === "favorite_toggle" ? favoriteIds.has(id)
                : action === "save_toggle" ? savedIds.has(id) : false;
            if (action === "favorite_toggle" || action === "save_toggle") {
                button.classList.toggle("active", active);
                button.setAttribute("aria-pressed", active ? "true" : "false");
                if (action === "favorite_toggle") {
                    const verb = active ? "Remove" : "Add";
                    button.setAttribute("aria-label", `${verb} ${button.dataset.productName} ${active ? "from" : "to"} favorites`);
                } else if (button.lastChild && button.lastChild.nodeType === Node.TEXT_NODE) {
                    button.lastChild.textContent = active ? " Saved" : " Save";
                }
                const icon = button.querySelector("i");
                if (icon) {
                    const iconName = action === "favorite_toggle" ? "heart" : "bookmark";
                    icon.className = `${active ? "fa-solid" : "fa-regular"} fa-${iconName}`;
                }
            }
        });
    }

    function addLoginPrompt(container, title, description) {
        const empty = element("div", "empty-collection login-collection-prompt");
        empty.append(element("span", "", "♙"));
        empty.append(element("h2", "", title));
        empty.append(element("p", "", description));
        const link = element("a", "button button-dark", "Sign in to continue →");
        link.href = loginUrl;
        empty.append(link);
        container.append(empty);
    }

    function renderCollection(list) {
        const kind = list.dataset.collectionList;
        list.replaceChildren();
        if (loginRequired) {
            const prompt = kind === "cart" ? "Your cart is linked to your account" : "Your saved products are linked to your account";
            addLoginPrompt(list, prompt, "Sign in to view and manage your products across pages.");
            return;
        }

        const items = state[kind] || [];
        if (items.length === 0) {
            const empty = element("div", "empty-collection");
            empty.append(element("span", "", kind === "cart" ? "▣" : "♡"));
            const title = kind === "cart" ? "Your cart is empty" : kind === "favorites" ? "No favorites yet" : "Nothing saved for later";
            const body = kind === "cart" ? "When you find something you like, add it here." : "Tap the heart or bookmark on a product to save it here.";
            empty.append(element("h2", "", title));
            empty.append(element("p", "", body));
            const link = element("a", "button button-dark", "Browse products →");
            link.href = document.body.dataset.shopUrl || "../index.php#catalogue";
            empty.append(link);
            list.append(empty);
            return;
        }

        items.forEach(item => {
            const row = element("article", "collection-item");
            if (item.image) {
                const image = element("img");
                image.src = item.image;
                image.alt = item.product_name;
                image.loading = "lazy";
                row.append(image);
            } else {
                row.append(element("span", "collection-image-placeholder", "✦"));
            }

            const details = element("div", "collection-item-details");
            details.append(element("h3", "", item.product_name));
            const stock = Math.max(0, Number(item.stock) || 0);
            const availability = stock > 0 ? `${stock} in stock` : "Out of stock";
            details.append(element("p", "", `Rs. ${Number(item.rate || 0).toFixed(2)} · ${availability}`));
            const controls = element("div", "item-controls");

            if (kind === "cart") {
                const quantity = element("div", "quantity-control");
                const currentQuantity = Number(item.quantity) || 1;
                const decrease = element("button", "", "−");
                decrease.type = "button";
                decrease.dataset.storeAction = "cart_quantity";
                decrease.dataset.productId = item.id;
                decrease.dataset.nextQuantity = String(Math.max(0, currentQuantity - 1));
                decrease.setAttribute("aria-label", `Remove one ${item.product_name}`);
                quantity.append(decrease, element("span", "", String(currentQuantity)));
                const increase = element("button", "", "+");
                increase.type = "button";
                increase.dataset.storeAction = "cart_quantity";
                increase.dataset.productId = item.id;
                increase.dataset.nextQuantity = String(currentQuantity + 1);
                increase.disabled = currentQuantity >= stock;
                increase.setAttribute("aria-label", `Add one ${item.product_name}`);
                quantity.append(increase);
                controls.append(quantity);
            } else {
                const addToCart = element("button", "add-to-cart", "Add to cart  +");
                addToCart.type = "button";
                addToCart.dataset.storeAction = "cart_add";
                addToCart.dataset.productId = item.id;
                addToCart.disabled = stock < 1;
                controls.append(addToCart);
            }

            const remove = element("button", "remove-item", "×");
            remove.type = "button";
            remove.dataset.storeAction = kind === "cart" ? "cart_remove" : kind === "favorites" ? "favorite_toggle" : "save_toggle";
            remove.dataset.productId = item.id;
            remove.setAttribute("aria-label", `Remove ${item.product_name}`);
            controls.append(remove);
            details.append(controls);
            row.append(details);
            const lineTotal = Number(item.rate || 0) * (kind === "cart" ? Number(item.quantity || 1) : 1);
            row.append(element("strong", "item-price", `Rs. ${lineTotal.toFixed(2)}`));
            list.append(row);
        });
    }

    function renderAll() {
        updateCounts();
        syncProductButtons();
        document.querySelectorAll("[data-collection-list]").forEach(renderCollection);
        const cartCount = state.cart.reduce((total, item) => total + Number(item.quantity || 0), 0);
        const cartTotal = state.cart.reduce((total, item) => total + Number(item.rate || 0) * Number(item.quantity || 0), 0);
        document.querySelectorAll("[data-summary-count]").forEach(node => { node.textContent = String(cartCount); });
        document.querySelectorAll("[data-summary-total]").forEach(node => { node.textContent = `Rs. ${cartTotal.toFixed(2)}`; });
    }

    async function loadState() {
        try {
            const result = await sendRequest();
            if (result.login_required) {
                loginRequired = true;
                state = { cart: [], favorites: [], saved: [] };
            } else {
                state = result.state;
            }
            renderAll();
        } catch (error) {
            document.querySelectorAll("[data-collection-list]").forEach(list => {
                list.replaceChildren(element("p", "store-message is-error", error.message));
            });
            showMessage(error.message, true);
        }
    }

    async function performAction(button) {
        const action = button.dataset.storeAction;
        const productId = Number(button.dataset.productId);
        const extra = action === "cart_quantity" ? { quantity: Number(button.dataset.nextQuantity) } : {};
        button.disabled = true;
        try {
            const result = await sendRequest(action, productId, extra);
            if (result.login_required) return;
            state = result.state;
            renderAll();
            if (action === "cart_add") showMessage("Added to your cart.");
        } catch (error) {
            showMessage(error.message, true);
        } finally {
            if (button.isConnected) button.disabled = false;
        }
    }

    document.addEventListener("click", event => {
        const button = event.target.closest("button[data-store-action]");
        if (button) performAction(button);
    });

    loadState();
})();
