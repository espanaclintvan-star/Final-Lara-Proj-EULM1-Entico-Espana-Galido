/* =====================================================
   CAFÉ ETHEREAL — CHECKOUT
   Shared cart key: cafeEtherealCart
   Demo checkout only; no real payment is processed.
===================================================== */

document.addEventListener("DOMContentLoaded", function () {

    const CART_KEY = "cafeEtherealCart";
    const DELIVERY_FEE = 50;

    // ELEMENTS
    const checkoutForm = document.getElementById("checkoutForm");
    const orderItemsContainer = document.getElementById("orderItems");

    const subtotalElement = document.getElementById("subtotal");
    const deliveryFeeElement = document.getElementById("deliveryFee");
    const grandTotalElement = document.getElementById("grandTotal");

    const placeOrderButton = document.getElementById("placeOrderButton");
    const checkoutError = document.getElementById("checkoutError");

    const cardFields = document.getElementById("cardPaymentFields");
    const gcashFields = document.getElementById("gcashPaymentFields");
    const cashFields = document.getElementById("cashPaymentFields");

    const successOverlay = document.getElementById("successOverlay");
    const successMessage = document.getElementById("successMessage");
    const orderReference = document.getElementById("orderReference");
    const closeSuccess = document.getElementById("closeSuccess");

    if (!checkoutForm || !orderItemsContainer) {
        console.error("Checkout page elements are missing.");
        return;
    }

    // ------------------------------------------
    // CART FUNCTIONS
    // ------------------------------------------

    function getCart() {

        try {

            const savedCart = JSON.parse(
                localStorage.getItem(CART_KEY)
            );

            if (!Array.isArray(savedCart)) {
                return [];
            }

            return savedCart
                .filter(function (item) {

                    return (
                        item &&
                        typeof item.name === "string" &&
                        Number.isFinite(Number(item.price)) &&
                        Number(item.price) > 0 &&
                        Number.isInteger(Number(item.quantity)) &&
                        Number(item.quantity) > 0
                    );

                })
                .map(function (item) {

                    return {
                        id: item.id,
                        name: item.name,
                        price: Number(item.price),
                        quantity: Number(item.quantity),
                        image: typeof item.image === "string"
                            ? item.image
                            : ""
                    };

                });

        } catch (error) {

            console.error("Unable to load cart:", error);
            return [];

        }

    }

    let cart = getCart();

    function saveCart() {

        localStorage.setItem(
            CART_KEY,
            JSON.stringify(cart)
        );

    }

    // ------------------------------------------
    // CURRENCY FORMAT
    // ------------------------------------------

    function formatCurrency(amount) {

        return "₱" + Number(amount).toLocaleString("en-PH", {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });

    }

    // ------------------------------------------
    // TOTAL CALCULATIONS
    // ------------------------------------------

    function getSubtotal() {

        return cart.reduce(function (total, item) {

            return total +
                (Number(item.price) * Number(item.quantity));

        }, 0);

    }

    function updateTotals() {

        const subtotal = getSubtotal();

        const delivery = cart.length > 0
            ? DELIVERY_FEE
            : 0;

        const total = subtotal + delivery;

        subtotalElement.textContent = formatCurrency(subtotal);
        deliveryFeeElement.textContent = formatCurrency(delivery);
        grandTotalElement.textContent = formatCurrency(total);

        placeOrderButton.disabled = cart.length === 0;

        placeOrderButton.innerHTML = cart.length > 0
            ? 'Place Demo Order <span>→</span>'
            : 'Your Cart Is Empty <span>→</span>';

    }

    // ------------------------------------------
    // DISPLAY CART PRODUCTS
    // ------------------------------------------

    function renderCart() {

        orderItemsContainer.innerHTML = "";

        if (cart.length === 0) {

            const emptyMessage = document.createElement("div");
            emptyMessage.className = "empty-cart-message";

            const title = document.createElement("strong");
            title.textContent = "Your cart is empty.";

            const description = document.createElement("p");
            description.textContent =
                "Please select products before checking out.";

            emptyMessage.appendChild(title);
            emptyMessage.appendChild(description);

            orderItemsContainer.appendChild(emptyMessage);

            updateTotals();
            return;

        }

        cart.forEach(function (item) {

            const orderItem = document.createElement("div");
            orderItem.className = "order-item";
            orderItem.dataset.id = String(item.id ?? "");

            // PRODUCT IMAGE
            const imageWrap = document.createElement("div");
            imageWrap.className = "order-item-image";

            if (item.image) {

                const image = document.createElement("img");

                image.src = item.image;
                image.alt = item.name;
                image.loading = "lazy";

                image.onerror = function () {

                    image.remove();

                    imageWrap.classList.add("image-placeholder");
                    imageWrap.textContent = "☕";

                };

                imageWrap.appendChild(image);

            } else {

                imageWrap.classList.add("image-placeholder");
                imageWrap.textContent = "☕";

            }

            // PRODUCT DETAILS
            const itemDetails = document.createElement("div");
            itemDetails.className = "item-details";

            const itemName = document.createElement("h4");
            itemName.textContent = item.name;

            const itemDescription = document.createElement("p");
            itemDescription.textContent =
                formatCurrency(item.price) + " each";

            // QUANTITY CONTROLS
            const quantityControl = document.createElement("div");
            quantityControl.className = "quantity-control";

            const decreaseButton = document.createElement("button");

            decreaseButton.type = "button";
            decreaseButton.className = "quantity-btn decrease";
            decreaseButton.textContent = "−";

            decreaseButton.setAttribute(
                "aria-label",
                "Decrease " + item.name + " quantity"
            );

            const quantityText = document.createElement("span");

            quantityText.className = "quantity";
            quantityText.textContent = item.quantity;

            const increaseButton = document.createElement("button");

            increaseButton.type = "button";
            increaseButton.className = "quantity-btn increase";
            increaseButton.textContent = "+";

            increaseButton.setAttribute(
                "aria-label",
                "Increase " + item.name + " quantity"
            );

            quantityControl.appendChild(decreaseButton);
            quantityControl.appendChild(quantityText);
            quantityControl.appendChild(increaseButton);

            itemDetails.appendChild(itemName);
            itemDetails.appendChild(itemDescription);
            itemDetails.appendChild(quantityControl);

            // PRODUCT TOTAL
            const itemTotal = document.createElement("strong");

            itemTotal.className = "item-total";

            itemTotal.textContent = formatCurrency(
                Number(item.price) * Number(item.quantity)
            );

            orderItem.appendChild(imageWrap);
            orderItem.appendChild(itemDetails);
            orderItem.appendChild(itemTotal);

            orderItemsContainer.appendChild(orderItem);

        });

        updateTotals();

    }

    // ------------------------------------------
    // CHANGE PRODUCT QUANTITY
    // ------------------------------------------

    orderItemsContainer.addEventListener("click", function (event) {

        const button = event.target.closest(".quantity-btn");

        if (!button) {
            return;
        }

        const orderItem = button.closest(".order-item");

        if (!orderItem) {
            return;
        }

        const productId = orderItem.dataset.id;

        const index = cart.findIndex(function (item) {

            return String(item.id ?? "") === productId;

        });

        if (index === -1) {
            return;
        }

        if (button.classList.contains("increase")) {

            cart[index].quantity =
                Number(cart[index].quantity) + 1;

        }

        if (button.classList.contains("decrease")) {

            cart[index].quantity =
                Number(cart[index].quantity) - 1;

            if (cart[index].quantity <= 0) {

                cart.splice(index, 1);

            }

        }

        saveCart();
        renderCart();

    });

    // ------------------------------------------
    // PAYMENT METHOD
    // ------------------------------------------

    function updatePaymentFields() {

        const selectedPayment = document.querySelector(
            'input[name="paymentMethod"]:checked'
        );

        if (!selectedPayment) {
            return;
        }

        const method = selectedPayment.value;

        cardFields.classList.toggle(
            "hidden",
            method !== "card"
        );

        gcashFields.classList.toggle(
            "hidden",
            method !== "gcash"
        );

        cashFields.classList.toggle(
            "hidden",
            method !== "cash"
        );

        document.querySelectorAll(".payment-option").forEach(
            function (option) {

                const radio = option.querySelector(
                    'input[name="paymentMethod"]'
                );

                option.classList.toggle(
                    "selected",
                    radio && radio.checked
                );

            }
        );

        checkoutError.textContent = "";

    }

    document.querySelectorAll(
        'input[name="paymentMethod"]'
    ).forEach(function (radio) {

        radio.addEventListener("change", updatePaymentFields);

    });

    // ------------------------------------------
    // INPUT FORMATTING
    // ------------------------------------------

    const cardNumberInput = document.getElementById("cardNumber");
    const cardExpiryInput = document.getElementById("cardExpiry");
    const cardCvvInput = document.getElementById("cardCvv");

    cardNumberInput.addEventListener("input", function () {

        const digits = this.value
            .replace(/\D/g, "")
            .slice(0, 16);

        this.value = digits.replace(/(\d{4})(?=\d)/g, "$1 ");

    });

    cardExpiryInput.addEventListener("input", function () {

        let digits = this.value
            .replace(/\D/g, "")
            .slice(0, 4);

        if (digits.length > 2) {

            digits = digits.slice(0, 2) + "/" + digits.slice(2);

        }

        this.value = digits;

    });

    cardCvvInput.addEventListener("input", function () {

        this.value = this.value
            .replace(/\D/g, "")
            .slice(0, 4);

    });

    ["customerPhone", "gcashNumber"].forEach(function (id) {

        const input = document.getElementById(id);

        input.addEventListener("input", function () {

            this.value = this.value
                .replace(/\D/g, "")
                .slice(0, 11);

        });

    });

    // ------------------------------------------
    // VALIDATION HELPERS
    // ------------------------------------------

    function showError(fieldId, errorId, message) {

        const field = document.getElementById(fieldId);
        const error = document.getElementById(errorId);

        field.classList.add("invalid");
        error.textContent = message;

    }

    function clearError(fieldId, errorId) {

        const field = document.getElementById(fieldId);
        const error = document.getElementById(errorId);

        field.classList.remove("invalid");
        error.textContent = "";

    }

    function isValidEmail(email) {

        return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);

    }

    function isValidMobile(number) {

        return /^09\d{9}$/.test(number);

    }

    // ------------------------------------------
    // CARD NUMBER VALIDATION
    // ------------------------------------------

    function luhnCheck(number) {

        const digits = number.replace(/\D/g, "");

        if (digits.length < 13 || digits.length > 19) {
            return false;
        }

        let sum = 0;
        let doubleDigit = false;

        for (let i = digits.length - 1; i >= 0; i--) {

            let digit = Number(digits[i]);

            if (doubleDigit) {

                digit *= 2;

                if (digit > 9) {
                    digit -= 9;
                }

            }

            sum += digit;
            doubleDigit = !doubleDigit;

        }

        return sum % 10 === 0;

    }

    // ------------------------------------------
    // EXPIRY DATE VALIDATION
    // ------------------------------------------

    function isValidExpiry(value) {

        if (!/^\d{2}\/\d{2}$/.test(value)) {
            return false;
        }

        const parts = value.split("/");

        const month = Number(parts[0]);
        const year = 2000 + Number(parts[1]);

        if (month < 1 || month > 12) {
            return false;
        }

        const now = new Date();

        if (year < now.getFullYear()) {
            return false;
        }

        if (
            year === now.getFullYear() &&
            month < now.getMonth() + 1
        ) {
            return false;
        }

        return true;

    }

    // ------------------------------------------
    // CUSTOMER INFORMATION VALIDATION
    // ------------------------------------------

    function validateCustomer() {

        let valid = true;

        const name = document.getElementById("customerName").value.trim();
        const email = document.getElementById("customerEmail").value.trim();
        const phone = document.getElementById("customerPhone").value.trim();
        const address = document.getElementById("customerAddress").value.trim();

        if (name.length < 2) {

            showError(
                "customerName",
                "customerNameError",
                "Please enter your full name."
            );

            valid = false;

        } else {

            clearError("customerName", "customerNameError");

        }

        if (!isValidEmail(email)) {

            showError(
                "customerEmail",
                "customerEmailError",
                "Please enter a valid email address."
            );

            valid = false;

        } else {

            clearError("customerEmail", "customerEmailError");

        }

        if (!isValidMobile(phone)) {

            showError(
                "customerPhone",
                "customerPhoneError",
                "Enter a valid 11-digit number starting with 09."
            );

            valid = false;

        } else {

            clearError("customerPhone", "customerPhoneError");

        }

        if (address.length < 8) {

            showError(
                "customerAddress",
                "customerAddressError",
                "Please enter your complete delivery address."
            );

            valid = false;

        } else {

            clearError("customerAddress", "customerAddressError");

        }

        return valid;

    }

    // ------------------------------------------
    // PAYMENT VALIDATION
    // ------------------------------------------

    function validatePayment() {

        const selectedPayment = document.querySelector(
            'input[name="paymentMethod"]:checked'
        );

        if (!selectedPayment) {
            return false;
        }

        const method = selectedPayment.value;
        let valid = true;

        // CARD VALIDATION
        if (method === "card") {

            const name = document.getElementById("cardName").value.trim();
            const number = document.getElementById("cardNumber").value;
            const expiry = document.getElementById("cardExpiry").value;
            const cvv = document.getElementById("cardCvv").value;

            if (name.length < 2) {

                showError(
                    "cardName",
                    "cardNameError",
                    "Please enter the cardholder name."
                );

                valid = false;

            } else {

                clearError("cardName", "cardNameError");

            }

            if (!luhnCheck(number)) {

                showError(
                    "cardNumber",
                    "cardNumberError",
                    "Enter a valid demo card number."
                );

                valid = false;

            } else {

                clearError("cardNumber", "cardNumberError");

            }

            if (!isValidExpiry(expiry)) {

                showError(
                    "cardExpiry",
                    "cardExpiryError",
                    "Enter a valid future expiry date (MM/YY)."
                );

                valid = false;

            } else {

                clearError("cardExpiry", "cardExpiryError");

            }

            if (!/^\d{3,4}$/.test(cvv)) {

                showError(
                    "cardCvv",
                    "cardCvvError",
                    "Enter a valid 3 or 4-digit CVV."
                );

                valid = false;

            } else {

                clearError("cardCvv", "cardCvvError");

            }

        }

        // GCASH VALIDATION
        if (method === "gcash") {

            const number = document.getElementById("gcashNumber").value.trim();

            if (!isValidMobile(number)) {

                showError(
                    "gcashNumber",
                    "gcashNumberError",
                    "Enter a valid 11-digit GCash number."
                );

                valid = false;

            } else {

                clearError("gcashNumber", "gcashNumberError");

            }

        }

        // CASH ON DELIVERY NEEDS NO PAYMENT DETAILS
        return valid;

    }

    // ------------------------------------------
    // CLEAR VALIDATION ERRORS WHILE TYPING
    // ------------------------------------------

    document.querySelectorAll(
        "#checkoutForm input, #checkoutForm textarea"
    ).forEach(function (field) {

        field.addEventListener("input", function () {

            field.classList.remove("invalid");

            const error = document.getElementById(
                field.id + "Error"
            );

            if (error) {
                error.textContent = "";
            }

            checkoutError.textContent = "";

        });

    });

    // ------------------------------------------
    // SUBMIT ORDER
    // ------------------------------------------

    checkoutForm.addEventListener("submit", function (event) {

        event.preventDefault();

        // NOT LOGGED IN: send to login, then come back to checkout.
        // (window.isLoggedIn and window.loginUrl are set in checkout.blade.php)
        if (!window.isLoggedIn) {
            window.location.href = window.loginUrl || "/login?redirect=checkout";
            return;
        }

        checkoutError.textContent = "";

        // Reload cart before checking out.
        cart = getCart();

        if (cart.length === 0) {

            checkoutError.textContent =
                "Your cart is empty. Please select products first.";

            renderCart();
            return;

        }

        const customerValid = validateCustomer();
        const paymentValid = validatePayment();

        if (!customerValid || !paymentValid) {

            checkoutError.textContent =
                "Please correct the highlighted fields before continuing.";

            const firstInvalid = document.querySelector(
                "#checkoutForm .invalid"
            );

            if (firstInvalid) {
                firstInvalid.focus();
            }

            return;

        }

        const selectedPayment = document.querySelector(
            'input[name="paymentMethod"]:checked'
        ).value;

        const total = getSubtotal() + DELIVERY_FEE;

        const reference =
            "CE-" + Date.now().toString().slice(-8);

        // DEMO CONFIRMATION MESSAGES
        if (selectedPayment === "card") {

            successMessage.textContent =
                "Your demo card checkout was validated successfully. " +
                "No actual card payment was processed.";

        } else if (selectedPayment === "gcash") {

            successMessage.textContent =
                "Your demo GCash checkout was validated successfully. " +
                "No actual GCash transaction was made.";

        } else {

            successMessage.textContent =
                "Your Cash on Delivery demo order has been confirmed.";

        }

        orderReference.textContent =
            "Reference: " + reference +
            " | Total: " + formatCurrency(total);

        // CLEAR PAYMENT INPUTS.
        // Never save card credentials or CVV in localStorage.
        [
            "cardName",
            "cardNumber",
            "cardExpiry",
            "cardCvv",
            "gcashNumber"
        ].forEach(function (id) {

            const input = document.getElementById(id);

            if (input) {
                input.value = "";
            }

        });

        // CLEAR CART AFTER DEMO ORDER.
        localStorage.removeItem(CART_KEY);
        cart = [];

        renderCart();

        successOverlay.classList.remove("hidden");

        closeSuccess.focus();

    });

    // ------------------------------------------
    // CLOSE SUCCESS MODAL
    // ------------------------------------------

    closeSuccess.addEventListener("click", function () {

        successOverlay.classList.add("hidden");

        checkoutForm.reset();

        document.querySelectorAll(
            "#checkoutForm .invalid"
        ).forEach(function (field) {

            field.classList.remove("invalid");

        });

        document.querySelectorAll(
            ".error-message"
        ).forEach(function (error) {

            error.textContent = "";

        });

        checkoutError.textContent = "";

        updatePaymentFields();

        window.location.href = "/product";

    });

    // ------------------------------------------
    // INITIALIZE
    // ------------------------------------------

    renderCart();
    updatePaymentFields();

    console.log("Café Ethereal checkout is ready.");

});