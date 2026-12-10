@extends('layouts.app')

@section('title', 'Products | Café Ethereal')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/product.css') }}">
@endpush

@section('content')
    <section class="product-items">
        <div>
            <img src="{{ asset('images/club sandwich.jpg') }}" alt="A sandwich with tomatoes and lemon on the side">
            <h3>Club Sandwich</h3>
            <p>₱360</p>
            <h1>+</h1>
        </div>
        <div>
            <img src="{{ asset('images/aloha burger.jpg') }}" alt="A sandwich with ham and cheese on the top">
            <h3>Aloha Burger</h3>
            <p>₱295</p>
            <h1>+</h1>
        </div>
        <div>
            <img src="{{ asset('images/cheesy spinach dip.jpg') }}" alt="A sandwich with a green sweet sauce on the side">
            <h3>Cheesy Spinach Dip</h3>
            <p>₱295</p>
            <h1>+</h1>
        </div>
        <div>
            <img src="{{ asset('images/steak frites with salad.jpg') }}" alt="A steak with fries and vegetables on the side">
            <h3>Steak Fries with Salad</h3>
            <p>₱1,500</p>
            <h1>+</h1>
        </div>
        <div>
            <img src="{{ asset('images/classic lasagna.jpg') }}" alt="A cheesy sandwich with toasted bread on the side">
            <h3>Classic Lasagna</h3>
            <p>₱280</p>
            <h1>+</h1>
        </div>
        <div>
            <img src="{{ asset('images/champorado.jpg') }}" alt="Sticky rice with chocolate, locally known as champorado">
            <h3>Champorado</h3>
            <p>₱150</p>
            <h1>+</h1>
        </div>
        <div>
            <img src="{{ asset('images/beef quesadilla.jpg') }}" alt="A crispy toasted tortilla packed with savory beef and melty cheese">
            <h3>Beef Quesadilla</h3>
            <p>₱280</p>
            <h1>+</h1>
        </div>
        <div>
            <img src="{{ asset('images/beef tapa silog.jpg') }}" alt="Savory-sweet fried beef tapa served with garlic fried rice and a fried egg">
            <h3>Beef Tapa Silog</h3>
            <p>₱330</p>
            <h1>+</h1>
        </div>
        <div>
            <img src="{{ asset('images/BLT sandwich.jpg') }}" alt="Crispy bacon, fresh lettuce, and juicy tomato layered on toasted bread with mayo">
            <h3>BLT Sandwich</h3>
            <p>₱295</p>
            <h1>+</h1>
        </div>
        <div>
            <img src="{{ asset('images/caesar salad.jpg') }}" alt="Crisp romaine lettuce tossed in creamy dressing with crunchy croutons and shaved Parmesan.">
            <h3>Caesar Salad</h3>
            <p>₱300</p>
            <h1>+</h1>
        </div>
        <div>
            <img src="{{ asset('images/chicken teriyaki.jpg') }}" alt="Tender chicken glazed in a sweet and savory soy-ginger teriyaki sauce.">
            <h3>Chicken Teriyaki</h3>
            <p>₱300</p>
            <h1>+</h1>
        </div>
        <div>
            <img src="{{ asset('images/chicken ala king.jpg') }}" alt="Tender diced chicken simmered in a rich, creamy sauce with mushrooms and bell peppers.">
            <h3>Chicken Ala King</h3>
            <p>₱295</p>
            <h1>+</h1>
        </div>
        <div>
            <img src="{{ asset('images/chicken parmesano.jpg') }}" alt="Crispy breaded chicken cutlet topped with rich marinara sauce and melted Parmesan and mozzarella cheese.">
            <h3>Chicken Parmesano</h3>
            <p>₱330</p>
            <h1>+</h1>
        </div>
        <div>
            <img src="{{ asset('images/chicken pesto pasta.jpg') }}" alt="Tender chicken tossed with al dente pasta in a rich, aromatic basil pesto sauce.">
            <h3>Chicken Pesto Pasta</h3>
            <p>₱295</p>
            <h1>+</h1>
        </div>
        <div>
            <img src="{{ asset('images/classic avocado toast.jpg') }}" alt="Creamy mashed avocado spread generously over crisp, golden toasted bread.">
            <h3>Classic Avocado Toast</h3>
            <p>₱250</p>
            <h1>+</h1>
        </div>
        <div>
            <img src="{{ asset('images/creamy carbonara.jpg') }}" alt="Al dente pasta coated in a rich, velvety white sauce with smoky bacon and Parmesan cheese.">
            <h3>Creamy Carbonara</h3>
            <p>₱290</p>
            <h1>+</h1>
        </div>
        <div>
            <img src="{{ asset('images/crispy pork belly.jpg') }}" alt="Tender, juicy pork belly roasted or fried to achieve irresistibly crunchy, golden crackling skin.">
            <h3>Crispy Pork Belly</h3>
            <p>₱295</p>
            <h1>+</h1>
        </div>
        <div>
            <img src="{{ asset('images/egg and bacon toast.jpg') }}" alt="Savory fried or scrambled egg and crispy bacon piled onto golden toasted bread.">
            <h3>Egg and Bacon Toast</h3>
            <p>₱280</p>
            <h1>+</h1>
        </div>
        <div>
            <img src="{{ asset('images/english breakfast.jpg') }}" alt="A hearty morning platter of eggs, bacon, sausages, baked beans, grilled tomatoes, mushrooms, and toast.">
            <h3>English Breakfast</h3>
            <p>₱380</p>
            <h1>+</h1>
        </div>
        <div>
            <img src="{{ asset('images/garlic mushroom toast.jpg') }}" alt="Savory garlicky sautéed mushrooms piled onto crisp, golden toasted bread.">
            <h3>Garlic Mushroom Toast</h3>
            <p>₱260</p>
            <h1>+</h1>
        </div>
        <div>
            <img src="{{ asset('images/japanese katsu curry.jpg') }}" alt="Crispy breaded meat cutlet served with rich, savory Japanese curry sauce and steamed rice.">
            <h3>Japanese Katsu Curry</h3>
            <p>₱330</p>
            <h1>+</h1>
        </div>
        <div>
            <img src="{{ asset('images/lemongrass chicken.jpg') }}" alt="Juicy, aromatic chicken marinated in fresh lemongrass, garlic, and savory spices, grilled or pan-seared to golden perfection.">
            <h3>Lemongrass Chicken</h3>
            <p>₱330</p>
            <h1>+</h1>
        </div>
        <div>
            <img src="{{ asset('images/pesto porkchop.jpg') }}" alt="Juicy grilled or pan-seared pork chop coated in a vibrant, garlicky basil pesto.">
            <h3>Pesto Porkchop</h3>
            <p>₱330</p>
            <h1>+</h1>
        </div>
        <div>
            <img src="{{ asset('images/pork schnitzel.jpg') }}" alt="Tender, thin-pounded pork cutlet breaded and pan-fried to a crisp, golden-brown crunch.">
            <h3>Pork Schnitzel</h3>
            <p>₱320</p>
            <h1>+</h1>
        </div>
        <div>
            <img src="{{ asset('images/rib eye steak.jpg') }}" alt="Juicy, richly marbled ribeye steak seared to a flavorful crust and cooked to tender perfection.">
            <h3>Rib Eye Steak</h3>
            <p>₱1500</p>
            <h1>+</h1>
        </div>
        <div>
            <img src="{{ asset('images/salmon steak.jpg') }}" alt="Tender, flaky salmon steak seared or grilled to a golden crust with a rich, buttery center.">
            <h3>Salmon Steak</h3>
            <p>₱470</p>
            <h1>+</h1>
        </div>
        <div>
            <img src="{{ asset('images/shrimp alio alio pasta.jpg') }}" alt="Succulent shrimp tossed with al dente pasta in fragrant garlic-infused olive oil and a subtle kick of chili flakes.">
            <h3>Shrimp Alio Alio Pasta</h3>
            <p>₱290</p>
            <h1>+</h1>
        </div>
        <div>
            <img src="{{ asset('images/spicy chicken coconut curry.jpg') }}" alt="Tender chicken simmered in a rich, creamy coconut milk curry infused with bold aromatic spices and a fiery kick.">
            <h3>Spicy Chicken Coconut Curry</h3>
            <p>₱340</p>
            <h1>+</h1>
        </div>
        <div>
            <img src="{{ asset('images/tomato and egg toast.jpg') }}" alt="Juicy tomatoes and savory cooked egg piled onto crisp, golden toasted bread.">
            <h3>Tomato and Egg Toast</h3>
            <p>₱270</p>
            <h1>+</h1>
        </div>
        <div>
            <img src="{{ asset('images/tomato salsa toast.jpg') }}" alt="A zesty, vibrant blend of fresh diced tomatoes, onions, cilantro, and tangy lime juice.">
            <h3>Tomato Salsa Toast</h3>
            <p>₱2600</p>
            <h1>+</h1>
        </div>
    </section>

    <section class="order-bar">
        <p>Items: <span id="total-items">0</span></p>
        <p>Total: ₱<span id="total-price">0</span></p>
        <button id="pay-btn">Pay Here</button>
    </section>
@endsection

@push('scripts')
    <script>
        console.log('Product script is running');

        // ---------- Get the things we need ----------
        const products = document.querySelectorAll('.product-items > div');
        const countText = document.getElementById('total-items');
        const totalText = document.getElementById('total-price');
        const payButton = document.getElementById('pay-btn');

        console.log('Products found:', products.length);

        if (!countText || !totalText || !payButton) {
            console.error('The bottom bar (total-items, total-price, pay-btn) is missing from the blade.');
        }

        // ---------- Click a photo to make it bigger ----------
        document.querySelectorAll('.product-items img').forEach(img => {
            img.addEventListener('click', () => {
                img.classList.toggle('active');
            });
        });

        // ---------- Add up the items and the price ----------
        function updateTotals() {
            let count = 0;
            let total = 0;

            products.forEach(product => {
                const qty = Number(product.dataset.qty);

                count += qty;
                total += qty * Number(product.dataset.price);
            });

            countText.textContent = count;
            totalText.textContent = total.toLocaleString();
        }

        // ---------- "+" and "-" buttons on every product ----------
        products.forEach(product => {
            const plus = product.querySelector('h1');

            product.dataset.name = product.querySelector('h3').textContent;
            product.dataset.price = product.querySelector('p').textContent.replace(/[^0-9.]/g, '');
            product.dataset.qty = 0;

            const minus = document.createElement('span');
            minus.className = 'minus';
            minus.textContent = '−';

            const qtyText = document.createElement('span');
            qtyText.className = 'qty';
            qtyText.textContent = 0;

            product.insertBefore(minus, plus);
            product.insertBefore(qtyText, plus);

            plus.addEventListener('click', () => {
                product.dataset.qty = Number(product.dataset.qty) + 1;
                qtyText.textContent = product.dataset.qty;
                product.classList.add('selected');
                updateTotals();
            });

            minus.addEventListener('click', () => {
                if (Number(product.dataset.qty) > 0) {
                    product.dataset.qty = Number(product.dataset.qty) - 1;
                    qtyText.textContent = product.dataset.qty;
                }

                if (Number(product.dataset.qty) === 0) {
                    product.classList.remove('selected');
                }

                updateTotals();
            });
        });

    </script>
@endpush
