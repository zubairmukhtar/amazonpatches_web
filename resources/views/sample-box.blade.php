@extends('layouts.master')
@section('header')
    @parent
@endsection

@section('content')
    <!-- Features Section -->
    <section class="bg-gray-100 py-2">
        <div class="container mx-auto grid grid-cols-2 md:grid-cols-4 gap-2 text-center px-4 text-xs md:text-sm">
            <div>Good price</div>
            <div>No minimums</div>
            <div>Fastest delivery</div>
            <div>Guaranteed Quality</div>
        </div>
    </section>
    <!-- Hero Section -->
    <header class="bg-black text-white py-8 lg:py-16 px-4">
        <div class="container mx-auto flex flex-col lg:flex-row items-center lg:items-center">
            <div class="lg:w-1/3  ">
                <h1 class="text-5xl font-bold">Lorem Ipsum</h1>
                <p class="mt-4 text-lg ">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem
                    Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a
                    galley of type and scrambled it to make a type specimen book.


                </p>

            </div>
            <div class="lg:w-2/3 mt-9 lg:mt-0 lg:text-right">
                <img src="{{ asset('images/placeholder.svg') }}" alt="Placeholder image"
                    class="mx-auto lg:ml-auto w-full h-auto lg:max-w-2xl">
            </div>
        </div>
    </header>
    <!-- Main Section -->
    <section class="container mx-auto mt-10 grid grid-cols-1 lg:grid-cols-2 gap-20">
        <!-- Product Image -->
        <div class="w-full flex justify-center items-center">
            <img src="{{ asset('images/placeholder.svg') }}" alt="Placeholder image" class="rounded-lg shadow-lg">
        </div>
        <!-- Order Form -->
        <!-- Order Form -->
        <div class="w-full bg-white p-8 rounded-lg shadow-lg">
            <h2 class="text-3xl font-semibold mb-4">Order Sample Box</h2>
            <span>Price : <span id="price-per-unit" data-price="50">$50</span></span>
            <form action="{{ route('processTransaction') }}" method="POST" class="space-y-4">
                @csrf
                <div class="flex space-x-4">
                    <input type="text" name="full_name" placeholder="Full Name"
                        class="w-1/2 p-2 border border-gray-300 rounded" required>
                    <input type="email" name="email" placeholder="Email Address"
                        class="w-1/2 p-2 border border-gray-300 rounded" required>
                </div>
                <div class="flex space-x-4">
                    <input type="text" name="contact_number" placeholder="Contact Number"
                        class="w-1/2 p-2 border border-gray-300 rounded" required>
                    <input type="number" name="quantity" id="quantity" placeholder="Quantity"
                        class="w-1/2 p-2 border border-gray-300 rounded" required>
                </div>
                <textarea name="shipping_address" placeholder="Shipping Address" class="w-full p-2 border border-gray-300 rounded"
                    required></textarea>

                <!-- Price Display Section -->
                <div class="flex items-center justify-between mt-4">
                    <input type="hidden" class="total-price-input" name="price" readonly>
                    <span>Total Price: <span class="total-price-display">0</span> USD</span>
                </div>

                <!-- PayPal Button Section -->
                <div class="mt-6">
                    <button type="submit" class="w-full bg-blue-600 text-white py-3 rounded-lg hover:bg-blue-700">
                        <i class="fab fa-paypal"></i> Pay with PayPal
                    </button>
                </div>
            </form>


        </div>

    </section>

    {{-- <section class="container mx-auto mt-10 relative ">
        <!-- Left Arrow -->
        <button id="prev"
            class="absolute left-0 top-1/2 transform -translate-y-1/2 bg-gray-800 text-white px-2 py-1 rounded-full">
            &#9664;
        </button>
        <!-- Image Carousel -->
        <div id="carousel" class="flex space-x-4 overflow-x-auto scrollbar-hide scroll-smooth w-full">
            <div class="flex-shrink-0">
                <img src="{{ asset('images/placeholder.svg') }}" alt="Placeholder image"
                    class="w-32 h-32 object-cover rounded-lg shadow-lg">
            </div>
            <div class="flex-shrink-0">
                <img src="{{ asset('images/placeholder.svg') }}" alt="Placeholder image"
                    class="w-32 h-32 object-cover rounded-lg shadow-lg">
            </div>
            <div class="flex-shrink-0">
                <img src="{{ asset('images/placeholder.svg') }}" alt="Placeholder image"
                    class="w-32 h-32 object-cover rounded-lg shadow-lg">
            </div>
            <div class="flex-shrink-0">
                <img src="{{ asset('images/placeholder.svg') }}" alt="Placeholder image"
                    class="w-32 h-32 object-cover rounded-lg shadow-lg">
            </div>
            <div class="flex-shrink-0">
                <img src="{{ asset('images/placeholder.svg') }}" alt="Placeholder image"
                    class="w-32 h-32 object-cover rounded-lg shadow-lg">
            </div>
            <div class="flex-shrink-0">
                <img src="{{ asset('images/placeholder.svg') }}" alt="Placeholder image"
                    class="w-32 h-32 object-cover rounded-lg shadow-lg">
            </div>
            <div class="flex-shrink-0">
                <img src="{{ asset('images/placeholder.svg') }}" alt="Placeholder image"
                    class="w-32 h-32 object-cover rounded-lg shadow-lg">
            </div>
            <div class="flex-shrink-0">
                <img src="{{ asset('images/placeholder.svg') }}" alt="Placeholder image"
                    class="w-32 h-32 object-cover rounded-lg shadow-lg">
            </div>
            <div class="flex-shrink-0">
                <img src="{{ asset('images/placeholder.svg') }}" alt="Placeholder image"
                    class="w-32 h-32 object-cover rounded-lg shadow-lg">
            </div>
            <div class="flex-shrink-0">
                <img src="{{ asset('images/placeholder.svg') }}" alt="Placeholder image"
                    class="w-32 h-32 object-cover rounded-lg shadow-lg">
            </div>

            <div class="flex-shrink-0">
                <img src="{{ asset('images/placeholder.svg') }}" alt="Placeholder image"
                    class="w-32 h-32 object-cover rounded-lg shadow-lg">
            </div>
            <div class="flex-shrink-0">
                <img src="{{ asset('images/placeholder.svg') }}" alt="Placeholder image"
                    class="w-32 h-32 object-cover rounded-lg shadow-lg">
            </div>

            <!-- Add more images as needed -->
        </div>

        <!-- Right Arrow -->
        <button id="next"
            class="absolute right-0 top-1/2 transform -translate-y-1/2 bg-gray-800 text-white px-2 py-1 rounded-full">
            &#9654;
        </button>
    </section>
</br> --}}
    @include('partials.model')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const quantityInput = document.getElementById('quantity');
            const pricePerUnit = document.getElementById('price-per-unit').getAttribute('data-price');
            const totalPriceDisplay = document.querySelector('.total-price-display'); // For visual display
            const totalPriceInput = document.querySelector('.total-price-input'); // For form submission

            quantityInput.addEventListener('input', () => {
                const quantity = parseInt(quantityInput.value) || 0; // Default to 0 if NaN
                const totalPrice = quantity * parseFloat(pricePerUnit);
                totalPriceDisplay.textContent = totalPrice.toFixed(2); // Update the visible total price
                totalPriceInput.value = totalPrice.toFixed(2); // Set the value in the input field
            });
        });
    </script>
@endsection
