
document.addEventListener("DOMContentLoaded", function () {

    // ==========================================
    // CAFÉ ETHEREAL PRODUCT AND CART SYSTEM
    // ==========================================

    const CART_KEY = "cafeEtherealCart";
    const CHECKOUT_URL = "/checkout";

    const products = document.querySelectorAll(".product-items > div");
    const countText = document.getElementById("total-items");
    const totalText = document.getElementById("total-price");
    const payButton = document.getElementById("pay-btn");
    const cartBadge = document.getElementById("cart-count");

    // ==========================================
    // CART STORAGE
    // ==========================================

    function getCart() {
        try {
            const cart = JSON.parse(localStorage.getItem(CART_KEY));

            if (!Array.isArray(cart)) {
                return [];
            }

            return cart.filter(item =>
                item &&
                typeof item.id === "string" &&
                typeof item.name === "string" &&
                Number.isFinite(Number(item.price)) &&
                Number(item.price) > 0 &&
                Number.isInteger(Number(item.quantity)) &&
                Number(item.quantity) > 0
            ).map(item => ({
                id: item.id,
                name: item.name,
                price: Number(item.price),
                quantity: Number(item.quantity),
                image: item.image || ""
            }));

        } catch (error) {
            console.error("Unable to read cart:", error);
            return [];
        }
    }

    function saveCart(cart) {
        try {
            localStorage.setItem(CART_KEY, JSON.stringify(cart));

            // Notify scripts on the current page.
            window.dispatchEvent(new Event("cartUpdated"));

        } catch (error) {
            console.error("Unable to save cart:", error);
            alert("Unable to save your cart. Please check your browser storage.");
        }
    }

    // ==========================================
    // NAVIGATION CART COUNTER
    // ==========================================

    function updateNavigationCart() {

        const badge = document.getElementById("cart-count");

        if (!badge) return;

        const cart = getCart();

        const totalQuantity = cart.reduce(
            (total, item) => total + item.quantity,
            0
        );

        badge.textContent = totalQuantity;

        // Hide badge when cart is empty.
        badge.style.display = totalQuantity > 0 ? "flex" : "none";
    }

    // ==========================================
    // PRODUCT INFORMATION
    // ==========================================

    function createProductId(name) {
        return name
            .toLowerCase()
            .trim()
            .replace(/[^a-z0-9]+/g, "-")
            .replace(/^-|-$/g, "");
    }

    function getProductInformation(card) {

        const nameElement = card.querySelector("h3");
        const priceElement = card.querySelector("p");
        const imageElement = card.querySelector("img");

        if (!nameElement || !priceElement || !imageElement) {
            return null;
        }

        const name = nameElement.textContent.trim();

        // Supports ₱360, ₱1,500 and ₱2600.
        const price = Number(
            priceElement.textContent.replace(/[^\d.]/g, "")
        );

        if (!name || !Number.isFinite(price) || price <= 0) {
            console.error("Invalid product information:", name);
            return null;
        }

        return {
            id: createProductId(name),
            name: name,
            price: price,
            image: imageElement.src
        };
    }

    // ==========================================
    // CART TOTALS
    // ==========================================

    function updateTotals() {

        const cart = getCart();

        let totalItems = 0;
        let totalPrice = 0;

        cart.forEach(item => {
            totalItems += item.quantity;
            totalPrice += item.price * item.quantity;
        });

        if (countText) {
            countText.textContent = totalItems;
        }

        if (totalText) {
            totalText.textContent = totalPrice.toLocaleString(
                "en-PH",
                {
                    minimumFractionDigits: 0,
                    maximumFractionDigits: 2
                }
            );
        }

        updateProductCards(cart);
        updateNavigationCart();
    }

    // ==========================================
    // RESTORE SELECTED PRODUCT QUANTITIES
    // ==========================================

    function updateProductCards(cart) {

        products.forEach(card => {

            const product = getProductInformation(card);

            if (!product) return;

            const cartItem = cart.find(
                item => item.id === product.id
            );

            const quantity = cartItem ? cartItem.quantity : 0;

            card.dataset.qty = quantity;

            const quantityElement = card.querySelector(".qty");

            if (quantityElement) {
                quantityElement.textContent = quantity;
            }

            if (quantity > 0) {
                card.classList.add("selected");
            } else {
                card.classList.remove("selected");
            }
        });
    }

    // ==========================================
    // ADD PRODUCT TO CART
    // ==========================================

    function addToCart(product) {

        const cart = getCart();

        const existingItem = cart.find(
            item => item.id === product.id
        );

        if (existingItem) {

            existingItem.quantity += 1;

        } else {

            cart.push({
                id: product.id,
                name: product.name,
                price: product.price,
                quantity: 1,
                image: product.image
            });

        }

        saveCart(cart);
        updateTotals();
    }

    // ==========================================
    // REMOVE ONE PRODUCT QUANTITY
    // ==========================================

    function removeFromCart(productId) {

        let cart = getCart();

        const existingItem = cart.find(
            item => item.id === productId
        );

        if (!existingItem) return;

        existingItem.quantity -= 1;

        if (existingItem.quantity <= 0) {

            cart = cart.filter(
                item => item.id !== productId
            );

        }

        saveCart(cart);
        updateTotals();
    }

    // ==========================================
    // INITIALIZE PRODUCT CARDS
    // ==========================================

    products.forEach(card => {

        const product = getProductInformation(card);
        const plusButton = card.querySelector("h1");

        if (!product || !plusButton) {
            console.warn(
                "Product card is missing required elements:",
                card
            );
            return;
        }

        // Create minus button.
        let minusButton = card.querySelector(".minus");

        if (!minusButton) {

            minusButton = document.createElement("span");
            minusButton.className = "minus";
            minusButton.textContent = "−";

            minusButton.setAttribute("role", "button");
            minusButton.setAttribute("tabindex", "0");

            minusButton.setAttribute(
                "aria-label",
                "Remove one " + product.name
            );

            plusButton.parentNode.insertBefore(minusButton, plusButton);
        }

        // Create quantity display.
        let quantityElement = card.querySelector(".qty");

        if (!quantityElement) {

            quantityElement = document.createElement("span");
            quantityElement.className = "qty";
            quantityElement.textContent = "0";

            plusButton.parentNode.insertBefore(quantityElement, plusButton);
        }

        // Configure plus button.
        plusButton.setAttribute("role", "button");
        plusButton.setAttribute("tabindex", "0");

        plusButton.setAttribute(
            "aria-label",
            "Add " + product.name
        );

        // Add product.
        plusButton.addEventListener("click", function () {
            addToCart(product);
        });

        plusButton.addEventListener("keydown", function (event) {

            if (event.key === "Enter" || event.key === " ") {
                event.preventDefault();
                addToCart(product);
            }

        });

        // Remove product quantity.
        minusButton.addEventListener("click", function () {
            removeFromCart(product.id);
        });

        minusButton.addEventListener("keydown", function (event) {

            if (event.key === "Enter" || event.key === " ") {
                event.preventDefault();
                removeFromCart(product.id);
            }

        });

        // Preserve image enlargement feature.
        const image = card.querySelector("img");

        if (image) {

            image.addEventListener("click", function () {
                image.classList.toggle("active");
            });

        }

    });

    // ==========================================
    // PAY HERE BUTTON
    // ==========================================

    if (payButton) {

        payButton.addEventListener("click", function () {

            const cart = getCart();

            if (cart.length === 0) {

                alert(
                    "Your cart is empty. Please select a product first."
                );

                return;
            }

            saveCart(cart);

            // Navigate to Laravel checkout route.
            window.location.href = CHECKOUT_URL;

        });

    }

    // ==========================================
    // CART SYNCHRONIZATION
    // ==========================================

    window.addEventListener("cartUpdated", function () {
        updateTotals();
    });

    window.addEventListener("storage", function (event) {

        if (event.key === CART_KEY) {
            updateTotals();
        }

    });

    // ==========================================
    // INITIAL LOAD
    // ==========================================

    updateTotals();

    console.log("Café Ethereal Product Cart is ready.");

});
