
@extends('layouts.app')

@section('title', 'Products | Café Ethereal')

@push('styles')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/product.css') }}">
@endpush

@section('content')

<div class="checkout-heading">
            <div class="checkout-heading-content">
                <span class="section-label">CAFÉ ETHEREAL · PRODUCTS</span>
                <h1>Choose Your Order! </h1>
            </div>

</div>

    <!-- PRODUCT LIST -->
    <section class="product-items">

        <div class="product-card">
            <img src="{{ asset('images/club sandwich.jpg') }}" alt="Club Sandwich. A sandwich with tomatoes and lemon on the side">
            <div class="product-details">
                <div class="product-heading">
                    <h3>Club Sandwich</h3>
                    <span class="rating" aria-label="Rated item">★★★★★</span>
                </div>
                <div class="description">A sandwich with tomatoes and lemon on the side</div>
                <p>₱360</p>
                <h1 aria-label="Add Club Sandwich">+</h1>
            </div>
        </div>

        <div class="product-card">
            <img src="{{ asset('images/aloha burger.jpg') }}" alt="Aloha Burger. A sandwich with ham and cheese on the top">
            <div class="product-details">
                <div class="product-heading">
                    <h3>Aloha Burger</h3>
                    <span class="rating" aria-label="Rated item">★★★★★</span>
                </div>
                <div class="description">A sandwich with ham and cheese on the top</div>
                <p>₱295</p>
                <h1 aria-label="Add Aloha Burger">+</h1>
            </div>
        </div>

        <div class="product-card">
            <img src="{{ asset('images/cheesy spinach dip.jpg') }}" alt="Cheesy Spinach. A sandwich with a green sweet sauce on the side">
            <div class="product-details">
                <div class="product-heading">
                    <h3>Cheesy Spinach Dip</h3>
                    <span class="rating" aria-label="Rated item">★★★★★</span>
                </div>
                <div class="description">A sandwich with a green sweet sauce on the side</div>
                <p>₱295</p>
                <h1 aria-label="Add Cheesy Spinach Dip">+</h1>
            </div>
        </div>

        <div class="product-card">
            <img src="{{ asset('images/steak frites with salad.jpg') }}" alt="Steak Frites with Salad. A steak with fries and vegetables on the side">
            <div class="product-details">
                <div class="product-heading">
                    <h3>Steak Fries with Salad</h3>
                    <span class="rating" aria-label="Rated item">★★★★★</span>
                </div>
                <div class="description">A steak with fries and vegetables on the side</div>
                <p>₱1,500</p>
                <h1 aria-label="Add Steak Fries with Salad">+</h1>
            </div>
        </div>

        <div class="product-card">
            <img src="{{ asset('images/classic lasagna.jpg') }}" alt="Classic Lasagna. A cheesy sandwich with toasted bread on the side">
            <div class="product-details">
                <div class="product-heading">
                    <h3>Classic Lasagna</h3>
                    <span class="rating" aria-label="Rated item">★★★★★</span>
                </div>
                <div class="description">A cheesy sandwich with toasted bread on the side</div>
                <p>₱280</p>
                <h1 aria-label="Add Classic Lasagna">+</h1>
            </div>
        </div>

        <div class="product-card">
            <img src="{{ asset('images/champorado.jpg') }}" alt="Champorado. Sticky rice with chocolate, locally known as champorado">
            <div class="product-details">
                <div class="product-heading">
                    <h3>Champorado</h3>
                    <span class="rating" aria-label="Rated item">★★★★★</span>
                </div>
                <div class="description">Sticky rice with chocolate, locally known as champorado</div>
                <p>₱150</p>
                <h1 aria-label="Add Champorado">+</h1>
            </div>
        </div>

        <div class="product-card">
            <img src="{{ asset('images/beef quesadilla.jpg') }}" alt="Beef Quesadilla. A crispy toasted tortilla packed with savory beef and melty cheese">
            <div class="product-details">
                <div class="product-heading">
                    <h3>Beef Quesadilla</h3>
                    <span class="rating" aria-label="Rated item">★★★★★</span>
                </div>
                <div class="description">A crispy toasted tortilla packed with savory beef and melty cheese</div>
                <p>₱280</p>
                <h1 aria-label="Add Beef Quesadilla">+</h1>
            </div>
        </div>

        <div class="product-card">
            <img src="{{ asset('images/beef tapa silog.jpg') }}" alt="Beef Tapa Silog. Savory-sweet fried beef tapa served with garlic fried rice and a fried egg">
            <div class="product-details">
                <div class="product-heading">
                    <h3>Beef Tapa Silog</h3>
                    <span class="rating" aria-label="Rated item">★★★★★</span>
                </div>
                <div class="description">Savory-sweet fried beef tapa served with garlic fried rice and a fried egg</div>
                <p>₱330</p>
                <h1 aria-label="Add Beef Tapa Silog">+</h1>
            </div>
        </div>

        <div class="product-card">
            <img src="{{ asset('images/BLT sandwich.jpg') }}" alt="BLT Sandwich. Crispy bacon, fresh lettuce, and juicy tomato layered on toasted bread with mayo">
            <div class="product-details">
                <div class="product-heading">
                    <h3>BLT Sandwich</h3>
                    <span class="rating" aria-label="Rated item">★★★★★</span>
                </div>
                <div class="description">Crispy bacon, fresh lettuce, and juicy tomato layered on toasted bread with mayo</div>
                <p>₱295</p>
                <h1 aria-label="Add BLT Sandwich">+</h1>
            </div>
        </div>

        <div class="product-card">
            <img src="{{ asset('images/caesar salad.jpg') }}" alt="Caesar Salad. Crisp romaine lettuce tossed in creamy dressing with crunchy croutons and shaved Parmesan">
            <div class="product-details">
                <div class="product-heading">
                    <h3>Caesar Salad</h3>
                    <span class="rating" aria-label="Rated item">★★★★★</span>
                </div>
                <div class="description">Crisp romaine lettuce tossed in creamy dressing with crunchy croutons and shaved Parmesan</div>
                <p>₱300</p>
                <h1 aria-label="Add Caesar Salad">+</h1>
            </div>
        </div>

        <div class="product-card">
            <img src="{{ asset('images/chicken teriyaki.jpg') }}" alt="Chicken Teritaki. Tender chicken glazed in a sweet and savory soy-ginger teriyaki sauce">
            <div class="product-details">
                <div class="product-heading">
                    <h3>Chicken Teriyaki</h3>
                    <span class="rating" aria-label="Rated item">★★★★★</span>
                </div>
                <div class="description">Tender chicken glazed in a sweet and savory soy-ginger teriyaki sauce</div>
                <p>₱300</p>
                <h1 aria-label="Add Chicken Teriyaki">+</h1>
            </div>
        </div>

        <div class="product-card">
            <img src="{{ asset('images/chicken ala king.jpg') }}" alt="Chicken Ala King. Tender diced chicken simmered in a rich, creamy sauce with mushrooms and bell peppers">
            <div class="product-details">
                <div class="product-heading">
                    <h3>Chicken Ala King</h3>
                    <span class="rating" aria-label="Rated item">★★★★★</span>
                </div>
                <div class="description">Tender diced chicken simmered in a rich, creamy sauce with mushrooms and bell peppers</div>
                <p>₱295</p>
                <h1 aria-label="Add Chicken Ala King">+</h1>
            </div>
        </div>

        <div class="product-card">
            <img src="{{ asset('images/chicken parmesano.jpg') }}" alt="Chicken Parmesano. Crispy breaded chicken cutlet topped with rich marinara sauce and melted Parmesan and mozzarella cheese">
            <div class="product-details">
                <div class="product-heading">
                    <h3>Chicken Parmesano</h3>
                    <span class="rating" aria-label="Rated item">★★★★★</span>
                </div>
                <div class="description">Crispy breaded chicken cutlet topped with rich marinara sauce and melted Parmesan and mozzarella cheese</div>
                <p>₱330</p>
                <h1 aria-label="Add Chicken Parmesano">+</h1>
            </div>
        </div>

        <div class="product-card">
            <img src="{{ asset('images/chicken pesto pasta.jpg') }}" alt="Chicken Pesto Pasta. Tender chicken tossed with al dente pasta in a rich, aromatic basil pesto sauce">
            <div class="product-details">
                <div class="product-heading">
                    <h3>Chicken Pesto Pasta</h3>
                    <span class="rating" aria-label="Rated item">★★★★★</span>
                </div>
                <div class="description">Tender chicken tossed with al dente pasta in a rich, aromatic basil pesto sauce</div>
                <p>₱295</p>
                <h1 aria-label="Add Chicken Pesto Pasta">+</h1>
            </div>
        </div>

        <div class="product-card">
            <img src="{{ asset('images/classic avocado toast.jpg') }}" alt="Classic Avocado Toast. Creamy mashed avocado spread generously over crisp, golden toasted bread">
            <div class="product-details">
                <div class="product-heading">
                    <h3>Classic Avocado Toast</h3>
                    <span class="rating" aria-label="Rated item">★★★★★</span>
                </div>
                <div class="description">Creamy mashed avocado spread generously over crisp, golden toasted bread</div>
                <p>₱250</p>
                <h1 aria-label="Add Classic Avocado Toast">+</h1>
            </div>
        </div>

        <div class="product-card">
            <img src="{{ asset('images/creamy carbonara.jpg') }}" alt="Creamy Carbonara. Al dente pasta coated in a rich, velvety white sauce with smoky bacon and Parmesan cheese">
            <div class="product-details">
                <div class="product-heading">
                    <h3>Creamy Carbonara</h3>
                    <span class="rating" aria-label="Rated item">★★★★★</span>
                </div>
                <div class="description">Al dente pasta coated in a rich, velvety white sauce with smoky bacon and Parmesan cheese</div>
                <p>₱290</p>
                <h1 aria-label="Add Creamy Carbonara">+</h1>
            </div>
        </div>

        <div class="product-card">
            <img src="{{ asset('images/crispy pork belly.jpg') }}" alt="Crispy Pork Belly. Tender, juicy pork belly with crunchy, golden crackling skin">
            <div class="product-details">
                <div class="product-heading">
                    <h3>Crispy Pork Belly</h3>
                    <span class="rating" aria-label="Rated item">★★★★★</span>
                </div>
                <div class="description">Tender, juicy pork belly with crunchy, golden crackling skin</div>
                <p>₱295</p>
                <h1 aria-label="Add Crispy Pork Belly">+</h1>
            </div>
        </div>

        <div class="product-card">
            <img src="{{ asset('images/egg and bacon toast.jpg') }}" alt="Egg and Bacon Toast. Savory egg and crispy bacon piled onto golden toasted bread">
            <div class="product-details">
                <div class="product-heading">
                    <h3>Egg and Bacon Toast</h3>
                    <span class="rating" aria-label="Rated item">★★★★★</span>
                </div>
                <div class="description">Savory egg and crispy bacon piled onto golden toasted bread</div>
                <p>₱280</p>
                <h1 aria-label="Add Egg and Bacon Toast">+</h1>
            </div>
        </div>

        <div class="product-card">
            <img src="{{ asset('images/english breakfast.jpg') }}" alt="English Breakfast. A hearty morning platter of eggs, bacon, sausages, baked beans, grilled tomatoes, mushrooms, and toast">
            <div class="product-details">
                <div class="product-heading">
                    <h3>English Breakfast</h3>
                    <span class="rating" aria-label="Rated item">★★★★★</span>
                </div>
                <div class="description">A hearty morning platter of eggs, bacon, sausages, baked beans, grilled tomatoes, mushrooms, and toast</div>
                <p>₱380</p>
                <h1 aria-label="Add English Breakfast">+</h1>
            </div>
        </div>

        <div class="product-card">
            <img src="{{ asset('images/garlic mushroom toast.jpg') }}" alt="Garlic Mushroom. Savory garlicky sautéed mushrooms piled onto crisp, golden toasted bread">
            <div class="product-details">
                <div class="product-heading">
                    <h3>Garlic Mushroom Toast</h3>
                    <span class="rating" aria-label="Rated item">★★★★★</span>
                </div>
                <div class="description">Savory garlicky sautéed mushrooms piled onto crisp, golden toasted bread</div>
                <p>₱260</p>
                <h1 aria-label="Add Garlic Mushroom Toast">+</h1>
            </div>
        </div>

        <div class="product-card">
            <img src="{{ asset('images/japanese katsu curry.jpg') }}" alt="nese katsu curry. JapaCrispy breaded meat cutlet served with rich, savory Japanese curry sauce and steamed rice">
            <div class="product-details">
                <div class="product-heading">
                    <h3>Japanese Katsu Curry</h3>
                    <span class="rating" aria-label="Rated item">★★★★★</span>
                </div>
                <div class="description">Crispy breaded meat cutlet served with rich, savory Japanese curry sauce and steamed rice</div>
                <p>₱330</p>
                <h1 aria-label="Add Japanese Katsu Curry">+</h1>
            </div>
        </div>

        <div class="product-card">
            <img src="{{ asset('images/lemongrass chicken.jpg') }}" alt="Lemongrass Chicken. Juicy, aromatic chicken marinated in fresh lemongrass, garlic, and savory spices">
            <div class="product-details">
                <div class="product-heading">
                    <h3>Lemongrass Chicken</h3>
                    <span class="rating" aria-label="Rated item">★★★★★</span>
                </div>
                <div class="description">Juicy, aromatic chicken marinated in fresh lemongrass, garlic, and savory spices</div>
                <p>₱330</p>
                <h1 aria-label="Add Lemongrass Chicken">+</h1>
            </div>
        </div>

        <div class="product-card">
            <img src="{{ asset('images/pesto porkchop.jpg') }}" alt="Pesto Porkchop. Juicy grilled or pan-seared pork chop coated in a vibrant, garlicky basil pesto">
            <div class="product-details">
                <div class="product-heading">
                    <h3>Pesto Porkchop</h3>
                    <span class="rating" aria-label="Rated item">★★★★★</span>
                </div>
                <div class="description">Juicy grilled or pan-seared pork chop coated in a vibrant, garlicky basil pesto</div>
                <p>₱330</p>
                <h1 aria-label="Add Pesto Porkchop">+</h1>
            </div>
        </div>

        <div class="product-card">
            <img src="{{ asset('images/pork schnitzel.jpg') }}" alt="Pork Schnitzel. Tender, thin-pounded pork cutlet breaded and pan-fried to a crisp, golden-brown crunch">
            <div class="product-details">
                <div class="product-heading">
                    <h3>Pork Schnitzel</h3>
                    <span class="rating" aria-label="Rated item">★★★★★</span>
                </div>
                <div class="description">Tender, thin-pounded pork cutlet breaded and pan-fried to a crisp, golden-brown crunch</div>
                <p>₱320</p>
                <h1 aria-label="Add Pork Schnitzel">+</h1>
            </div>
        </div>

        <div class="product-card">
            <img src="{{ asset('images/rib eye steak.jpg') }}" alt="Rib Eye Steak. Juicy, richly marbled ribeye steak seared to a flavorful crust">
            <div class="product-details">
                <div class="product-heading">
                    <h3>Rib Eye Steak</h3>
                    <span class="rating" aria-label="Rated item">★★★★★</span>
                </div>
                <div class="description">Juicy, richly marbled ribeye steak seared to a flavorful crust</div>
                <p>₱1500</p>
                <h1 aria-label="Add Rib Eye Steak">+</h1>
            </div>
        </div>

        <div class="product-card">
            <img src="{{ asset('images/salmon steak.jpg') }}" alt="Salmon Steak. Tender, flaky salmon steak seared or grilled to a golden crust">
            <div class="product-details">
                <div class="product-heading">
                    <h3>Salmon Steak</h3>
                    <span class="rating" aria-label="Rated item">★★★★★</span>
                </div>
                <div class="description">Tender, flaky salmon steak seared or grilled to a golden crust</div>
                <p>₱470</p>
                <h1 aria-label="Add Salmon Steak">+</h1>
            </div>
        </div>

        <div class="product-card">
            <img src="{{ asset('images/shrimp alio alio pasta.jpg') }}" alt="Shrimp Alio Alio Pasta. Succulent shrimp tossed with pasta in fragrant garlic-infused olive oil">
            <div class="product-details">
                <div class="product-heading">
                    <h3>Shrimp Alio Alio Pasta</h3>
                    <span class="rating" aria-label="Rated item">★★★★★</span>
                </div>
                <div class="description">Succulent shrimp tossed with pasta in fragrant garlic-infused olive oil</div>
                <p>₱290</p>
                <h1 aria-label="Add Shrimp Alio Alio Pasta">+</h1>
            </div>
        </div>

        <div class="product-card">
            <img src="{{ asset('images/spicy chicken coconut curry.jpg') }}" alt="Spicy Chicken Coconut Curry. Tender chicken simmered in a rich, creamy coconut milk curry">
            <div class="product-details">
                <div class="product-heading">
                    <h3>Spicy Chicken Coconut Curry</h3>
                    <span class="rating" aria-label="Rated item">★★★★★</span>
                </div>
                <div class="description">Tender chicken simmered in a rich, creamy coconut milk curry</div>
                <p>₱340</p>
                <h1 aria-label="Add Spicy Chicken Coconut Curry">+</h1>
            </div>
        </div>

        <div class="product-card">
            <img src="{{ asset('images/tomato and egg toast.jpg') }}" alt="Tomato and Egg Toast. Juicy tomatoes and savory cooked egg piled onto crisp, golden toasted bread">
            <div class="product-details">
                <div class="product-heading">
                    <h3>Tomato and Egg Toast</h3>
                    <span class="rating" aria-label="Rated item">★★★★★</span>
                </div>
                <div class="description">Juicy tomatoes and savory cooked egg piled onto crisp, golden toasted bread</div>
                <p>₱270</p>
                <h1 aria-label="Add Tomato and Egg Toast">+</h1>
            </div>
        </div>

        <div class="product-card">
            <img src="{{ asset('images/tomato salsa toast.jpg') }}" alt="Tomato Salsa Toast. A zesty blend of fresh diced tomatoes, onions, cilantro, and tangy lime juice">
            <div class="product-details">
                <div class="product-heading">
                    <h3>Tomato Salsa Toast</h3>
                    <span class="rating" aria-label="Rated item">★★★★★</span>
                </div>
                <div class="description">A zesty blend of fresh diced tomatoes, onions, cilantro, and tangy lime juice</div>
                <p>₱2600</p>
                <h1 aria-label="Add Tomato Salsa Toast">+</h1>
            </div>
        </div>

    </section>

    <!-- ORDER BAR -->
    <section class="order-bar">

        <button type="button" id="pay-btn">
            Pay Here
        </button>

    </section>

@endsection

<!-- EXTERNAL PRODUCT JAVASCRIPT -->
@push('scripts')
    <script src="{{ asset('js/product.js') }}" defer></script>
@endpush
