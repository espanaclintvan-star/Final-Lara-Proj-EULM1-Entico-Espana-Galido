
@extends('layouts.app')

@section('title', 'Checkout | Café Ethereal')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/checkout.css') }}">
@endpush

@section('content')
<main class="checkout-page">
    <section class="checkout-section">

        <!-- CHECKOUT HEADING -->
        <div class="checkout-heading">
            <div class="checkout-heading-content">
                <span class="section-label">CAFÉ ETHEREAL · CHECKOUT</span>
                <h1>Complete Your Order</h1>
                <p class="checkout-subheading">
                    Almost there! Provide your details and choose a payment method
                    to enjoy your Café Ethereal favorites.
                </p>
            </div>

            <a href="{{ route('product') }}" class="back-link">
                <span aria-hidden="true">←</span>
                Continue Shopping
            </a>
        </div>

        <div class="checkout-grid">

            <!-- LEFT: CHECKOUT FORM -->
            <div class="checkout-form-column">
                <form id="checkoutForm" novalidate>

                    <!-- 01 CONTACT INFORMATION -->
                    <section class="checkout-card">
                        <div class="card-heading">
                            <span class="step-number">1</span>
                            <div>
                                <span class="card-kicker">YOUR DETAILS</span>
                                <h2>Contact Information</h2>
                                <p>We’ll use this to send your order updates.</p>
                            </div>
                        </div>

                        <div class="form-grid">
                            <div class="form-group">
                                <label for="customerName">
                                    Full Name <span class="required">*</span>
                                </label>
                                <input
                                    type="text"
                                    id="customerName"
                                    placeholder="Enter your full name"
                                    autocomplete="name"
                                    required
                                >
                                <small class="error-message" id="customerNameError"></small>
                            </div>

                            <div class="form-group">
                                <label for="customerEmail">
                                    Email Address <span class="required">*</span>
                                </label>
                                <input
                                    type="email"
                                    id="customerEmail"
                                    placeholder="you@example.com"
                                    autocomplete="email"
                                    required
                                >
                                <small class="error-message" id="customerEmailError"></small>
                            </div>

                            <div class="form-group full-width">
                                <label for="customerPhone">
                                    Phone Number <span class="required">*</span>
                                </label>
                                <input
                                    type="tel"
                                    id="customerPhone"
                                    placeholder="09XXXXXXXXX"
                                    maxlength="11"
                                    inputmode="numeric"
                                    autocomplete="tel"
                                    required
                                >
                                <small class="field-hint">Enter your 11-digit mobile number.</small>
                                <small class="error-message" id="customerPhoneError"></small>
                            </div>
                        </div>
                    </section>

                    <!-- 02 DELIVERY DETAILS -->
                    <section class="checkout-card">
                        <div class="card-heading">
                            <span class="step-number">2</span>
                            <div>
                                <span class="card-kicker">DELIVERY ADDRESS</span>
                                <h2>Shipping Details</h2>
                                <p>Where should we deliver your order?</p>
                            </div>
                        </div>

                        <div class="form-grid">
                            <div class="form-group full-width">
                                <label for="customerAddress">
                                    Complete Delivery Address <span class="required">*</span>
                                </label>
                                <textarea
                                    id="customerAddress"
                                    placeholder="House number, street, barangay, city, and province"
                                    rows="3"
                                    autocomplete="street-address"
                                    required
                                ></textarea>
                                <small class="field-hint">
                                    Include your house number, street, barangay, and city.
                                </small>
                                <small class="error-message" id="customerAddressError"></small>
                            </div>
                        </div>
                    </section>

                    <!-- 03 PAYMENT METHOD -->
                    <section class="checkout-card">
                        <div class="card-heading">
                            <span class="step-number">3</span>
                            <div>
                                <span class="card-kicker">SECURE CHECKOUT</span>
                                <h2>Payment Method</h2>
                                <p>Choose your preferred way to pay.</p>
                            </div>
                        </div>

                        <div class="payment-options">

                            <label class="payment-option selected">
                                <input
                                    type="radio"
                                    name="paymentMethod"
                                    value="card"
                                    checked
                                >
                                <span class="payment-radio"></span>
                                <span class="payment-icon card-icon" aria-hidden="true">▤</span>
                                <span class="payment-option-text">
                                    <strong>Credit / Debit Card</strong>
                                    <small>Visa, Mastercard, etc.</small>
                                </span>
                                <span class="payment-check" aria-hidden="true">✓</span>
                            </label>

                            <label class="payment-option">
                                <input
                                    type="radio"
                                    name="paymentMethod"
                                    value="gcash"
                                >
                                <span class="payment-radio"></span>
                                <span class="payment-icon gcash-icon" aria-hidden="true"><img src="{{ asset('images/gcash icon.jpg') }}" alt="gcash icon"></a></span>
                                <span class="payment-option-text">
                                    <strong>GCash</strong>
                                    <small>Pay via GCash app</small>
                                </span>
                                <span class="payment-check" aria-hidden="true">✓</span>
                            </label>

                            <label class="payment-option">
                                <input
                                    type="radio"
                                    name="paymentMethod"
                                    value="cash"
                                >
                                <span class="payment-radio"></span>
                                <span class="payment-icon cash-icon" aria-hidden="true">₱</span>
                                <span class="payment-option-text">
                                    <strong>Cash on Delivery</strong>
                                    <small>Pay when your order arrives</small>
                                </span>
                                <span class="payment-check" aria-hidden="true">✓</span>
                            </label>

                        </div>

                        <!-- CARD PAYMENT FIELDS -->
                        <div id="cardPaymentFields" class="payment-fields">
                            <div class="form-grid">

                                <div class="form-group full-width">
                                    <label for="cardName">
                                        Cardholder Name <span class="required">*</span>
                                    </label>
                                    <input
                                        type="text"
                                        id="cardName"
                                        placeholder="Name on card"
                                        autocomplete="off"
                                    >
                                    <small class="error-message" id="cardNameError"></small>
                                </div>

                                <div class="form-group full-width">
                                    <label for="cardNumber">
                                        Card Number <span class="required">*</span>
                                    </label>
                                    <input
                                        type="text"
                                        id="cardNumber"
                                        placeholder="0000 0000 0000 0000"
                                        inputmode="numeric"
                                        maxlength="19"
                                        autocomplete="off"
                                    >
                                    <small class="error-message" id="cardNumberError"></small>
                                </div>

                                <div class="form-group">
                                    <label for="cardExpiry">
                                        Expiry Date <span class="required">*</span>
                                    </label>
                                    <input
                                        type="text"
                                        id="cardExpiry"
                                        placeholder="MM/YY"
                                        maxlength="5"
                                        inputmode="numeric"
                                        autocomplete="off"
                                    >
                                    <small class="error-message" id="cardExpiryError"></small>
                                </div>

                                <div class="form-group">
                                    <label for="cardCvv">
                                        CVV <span class="required">*</span>
                                    </label>
                                    <input
                                        type="password"
                                        id="cardCvv"
                                        placeholder="123"
                                        maxlength="4"
                                        inputmode="numeric"
                                        autocomplete="off"
                                    >
                                    <small class="error-message" id="cardCvvError"></small>
                                </div>

                            </div>

                            <div class="demo-notice">
                                <span class="notice-icon" aria-hidden="true">ⓘ</span>
                                <div>
                                    <strong>DEMO PAYMENT ONLY</strong>
                                    <p>
                                        Use test details only. This form does not process
                                        real card payments.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- GCASH PAYMENT FIELDS -->
                        <div id="gcashPaymentFields" class="payment-fields hidden">
                            <div class="form-group full-width">
                                <label for="gcashNumber">
                                    GCash Mobile Number <span class="required">*</span>
                                </label>
                                <input
                                    type="tel"
                                    id="gcashNumber"
                                    placeholder="09XXXXXXXXX"
                                    maxlength="11"
                                    inputmode="numeric"
                                    autocomplete="off"
                                >
                                <small class="error-message" id="gcashNumberError"></small>
                            </div>

                            <div class="demo-notice">
                                <span class="notice-icon" aria-hidden="true">ⓘ</span>
                                <div>
                                    <strong>DEMO PAYMENT ONLY</strong>
                                    <p>
                                        This form does not connect to GCash or request an OTP.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- CASH ON DELIVERY FIELDS -->
                        <div id="cashPaymentFields" class="payment-fields hidden">
                            <div class="cash-notice">
                                <span class="cash-notice-icon" aria-hidden="true">₱</span>
                                <div>
                                    <strong>Cash on Delivery</strong>
                                    <p>
                                        You selected Cash on Delivery. Please prepare
                                        the exact amount when your order arrives.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </section>

                </form>
            </div>

            <!-- RIGHT: ORDER SUMMARY -->
            <aside class="order-summary">

                <div class="summary-header">
                    <div class="summary-icon" aria-hidden="true">📦</div>
                    <div>
                        <span class="section-label">YOUR SELECTION</span>
                        <h2>Order Summary</h2>
                        <p>Review your items before placing your order.</p>
                    </div>
                </div>

                <!-- PRODUCTS ARE RENDERED BY checkout.js -->
                <div id="orderItems">
                    <div class="empty-cart-message">
                        <p>Loading your selected products...</p>
                    </div>
                </div>

                <!-- TOTALS -->
                <div class="summary-totals">
                    <div class="summary-row">
                        <span>Subtotal</span>
                        <strong id="subtotal">₱0.00</strong>
                    </div>

                    <div class="summary-row">
                        <span>Delivery Fee</span>
                        <strong id="deliveryFee">₱0.00</strong>
                    </div>

                    <div class="summary-total">
                        <span>Total</span>
                        <strong id="grandTotal">₱0.00</strong>
                    </div>
                </div>

                <!-- CHECKOUT MESSAGE -->
                <div class="summary-message">
                    <span class="summary-message-icon" aria-hidden="true">✦</span>
                    <div>
                        <strong>A Taste of Gratitude</strong>
                        <p>
                            Thank you for choosing Café Ethereal. Your order supports
                            our local café and artisan creations.
                        </p>
                    </div>
                </div>

                <!-- VALIDATION MESSAGE -->
                <div
                    id="checkoutError"
                    class="checkout-error"
                    role="alert"
                    aria-live="polite"
                ></div>

                <!-- BUTTON IS ASSOCIATED WITH THE FORM ABOVE -->
                <button
                    type="submit"
                    form="checkoutForm"
                    class="place-order-button"
                    id="placeOrderButton"
                >
                    <span class="place-order-label">Place Demo Order</span>
                    <span class="place-order-arrow" aria-hidden="true">→</span>
                </button>

                <div class="secure-note">
                    <span aria-hidden="true">♧</span>
                    <p>
                        Demo checkout experience. No real payment will be processed.
                    </p>
                </div>

            </aside>
        </div>

        <!-- SUCCESS MODAL -->
        <div
            class="success-overlay hidden"
            id="successOverlay"
            role="dialog"
            aria-modal="true"
            aria-labelledby="successTitle"
        >
            <div class="success-modal">
                <div class="success-icon" aria-hidden="true">✓</div>

                <span class="section-label">CAFÉ ETHEREAL</span>

                <h2 id="successTitle">Order Confirmed!</h2>

                <p id="successMessage">
                    Your demo order has been completed successfully.
                </p>

                <p class="order-reference" id="orderReference"></p>

                <button
                    type="button"
                    id="closeSuccess"
                    class="success-button"
                >
                    Continue Shopping
                    <span aria-hidden="true">→</span>
                </button>
            </div>
        </div>

    </section>
</main>
@endsection

@push('scripts')
<script>
    window.isLoggedIn = @json(auth()->check());
    window.loginUrl   = "{{ route('login', ['redirect' => 'checkout']) }}";
</script>
<script src="{{ asset('js/checkout.js') }}" defer></script>
@endpush