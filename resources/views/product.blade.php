@extends('layouts.app')

@section('title', 'Products | Café Ethereal')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/product.css') }}">
@endpush

@section('content')
    <section class="product-items">
        <div>
            <img src="{{ asset('images/product1.jpg') }}" alt="A sandwich with tomatoes and lemon on the side">
            <h1>+</h1>
        </div>
        <div>
            <img src="{{ asset('images/product2.jpg') }}" alt="A sandwich with ham and cheese on the top">
             <h1>+</h1>
        </div>
        <div>
            <img src="{{ asset('images/product3.jpg') }}" alt="A sandwich with a green sweet sauce on the side">
             <h1>+</h1>
        </div>
        <div>
            <img src="{{ asset('images/product4.jpg') }}" alt="A steak with fries and vegetables on the side">
             <h1>+</h1>
        </div>
        <div>
            <img src="{{ asset('images/product5.jpg') }}" alt="A steak with rice and vegetables on the side">
             <h1>+</h1>
        </div>
        <div>
            <img src="{{ asset('images/product6.jpg') }}" alt="A cheesy sandwich with toasted bread on the side">
             <h1>+</h1>
        </div>
        <div>
            <img src="{{ asset('images/product7.jpg') }}" alt="Sticky rice with chocolate, locally known as champorado">
             <h1>+</h1>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        document.querySelectorAll('.product-items img').forEach(img => {
            img.addEventListener('click', () => {
                img.classList.toggle('active');
            });
        });
    </script>

@endpush
