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

        <header class="bg-black text-white py-8 lg:py-16 px-4">
        <div class="container mx-auto grid lg:grid-cols-2  items-center">
            
            <!-- Left Column (Text Content) -->
            <div class="text-center lg:text-left px-6 relative z-10">
                <h1 class="text-4xl lg:text-5xl font-bold">Lorem Ipsum Lorem Ipsum</h1>
                <p class="mt-4 text-md lg:text-lg">
                    Lorem Ipsum is simply dummy text of the printing and typesetting industry.
                </p>
                <div class="flex justify-center lg:justify-start mt-4">
                    <a href="{{ route('sample_box') }}" id="getQuoteBtn"
                        class="bg-red-600 hover:bg-red-700 text-white py-2 px-4 lg:py-3 lg:px-6 rounded-lg">
                        Get Samples
                    </a>
                </div>
            </div>

            <!-- Right Column (Image Slider) -->
            <div class="relative overflow-hidden">
                <div class="swiper-container">
                    <div class="swiper-wrapper">
                        <div class="swiper-slide">
                            <img src="https://images.ctfassets.net/ihx0a8chifpc/37SPg1N7dGiotuYoIYCWXk/611e638af077126bd6964ff53d12675b/dynamic-dummy-image-generator-1280x720.png?w=1920&q=60&fm=webp"
                                alt="Slide 1" class="w-full h-auto rounded-lg object-cover">
                        </div>
                        <div class="swiper-slide">
                            <img src="https://images.ctfassets.net/ihx0a8chifpc/37SPg1N7dGiotuYoIYCWXk/611e638af077126bd6964ff53d12675b/dynamic-dummy-image-generator-1280x720.png?w=1920&q=60&fm=webp"
                                alt="Slide 2" class="w-full h-auto rounded-lg object-cover">
                        </div>
                        <div class="swiper-slide">
                            <img src="https://images.ctfassets.net/ihx0a8chifpc/37SPg1N7dGiotuYoIYCWXk/611e638af077126bd6964ff53d12675b/dynamic-dummy-image-generator-1280x720.png?w=1920&q=60&fm=webp"
                                alt="Slide 3" class="w-full h-auto rounded-lg object-cover">
                        </div>
                    </div>

                    <!-- Swiper Pagination & Navigation -->
                    <!--<div class="swiper-pagination"></div>-->
                    <!--<div class="swiper-button-next"></div>-->
                    <!--<div class="swiper-button-prev"></div>-->
                </div>
            </div>
        </div>
    </header>


    <!-- Our Custom Products Section -->
    <section id="products" class="py-16 bg-gray-50">
        <div class="container mx-auto">
            <h2 class="text-4xl font-bold text-center mb-10">Our Custom Products</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-10">
                @if (count($products) > 0)
                    @foreach ($products as $product)
                        <div
                            class="bg-white p-6 rounded-lg shadow-lg text-center transform transition duration-300 hover:bg-gray-100 hover:shadow-xl hover:scale-105">
                            <img src="{{ env('MEDIA_FETCH_URL') . $product->icon }}" alt="Embroidered Patch"
                                class="mx-auto mb-4">
                            <h3 class="text-xl font-semibold mb-2">{{ $product->name ?? null }}</h3>
                            <p class="text-md text-gray-500 mb-4">{{ $product->text ?? null }}</p>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </section>
    <!-- Order Process Section -->
    <section id="order-process" class="bg-gray-100 py-16">
        <div class="container mx-auto text-center">
            <h2 class="text-4xl font-bold mb-8">Order Process</h2>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <img src="https://cms.amazonpatches.com/uploads/images//qDo02RF6WvyuJz50VItMpl9ZFC7nl77ysspr1JAL.png" alt="Step 1" class="mx-auto">
                    <h3 class="mt-4 text-xl font-semibold">Submit Your Design</h3>
                    <p class="mt-2">Lorem Ipsum is simply dummy text of the printing and typesetting industry.</p>
                </div>
                <div>
                    <img src="https://cms.amazonpatches.com/uploads/images//qDo02RF6WvyuJz50VItMpl9ZFC7nl77ysspr1JAL.png" alt="Step 2" class="mx-auto">
                    <h3 class="mt-4 text-xl font-semibold">Approve Your Proof</h3>
                    <p class="mt-2">Lorem Ipsum is simply dummy text of the printing and typesetting industry.</p>
                </div>
                <div>
                    <img src="https://cms.amazonpatches.com/uploads/images//qDo02RF6WvyuJz50VItMpl9ZFC7nl77ysspr1JAL.png" alt="Step 3" class="mx-auto">
                    <h3 class="mt-4 text-xl font-semibold">Production</h3>
                    <p class="mt-2">Lorem Ipsum is simply dummy text of the printing and typesetting industry.</p>
                </div>
                <div>
                    <img src="https://cms.amazonpatches.com/uploads/images//qDo02RF6WvyuJz50VItMpl9ZFC7nl77ysspr1JAL.png" alt="Step 4" class="mx-auto">
                    <h3 class="mt-4 text-xl font-semibold">Unbox and Enjoy</h3>
                    <p class="mt-2">Lorem Ipsum is simply dummy text of the printing and typesetting industry.</p>
                </div>
            </div>
        </div>
    </section>
    <!-- About Us Section -->
    <section id="about-us" class="py-16">
        <div class="container mx-auto text-center">
            <h2 class="text-4xl font-bold mb-8">About Us</h2>
            <p class="text-lg mb-6">{{$cms->text ?? null}}</p>
            <img src="{{ env('MEDIA_FETCH_URL') .$cms->icon }}" alt="About Us" class="mx-auto">
        </div>
    </section>
    
    @include('partials.faqs')

    @if(count($galleries) > 0)
        <section id=" gallery" class=" py-6">
            <div class="container mx-auto">
                <h2 class="text-4xl font-bold text-center mb-10">Inspiration Gallery</h2>
                <div class="relative">
                    <!-- Carousel container -->
                    <div class="overflow-hidden relative"> <!-- Adjust height for 400px -->
                        <div id="carouselItems" class="flex transition-transform duration-500">
                            @foreach ($galleries as $gallery)
                                <div class="w-1/4 flex-shrink-0 p-2">
                                    <img src="{{env('MEDIA_FETCH_URL') . $gallery->icon}}" alt="Gallery Image 1"
                                        class="w-full h-full object-cover mx-auto">
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <!-- Carousel Controls -->
                    <button id="prevBtn" class="absolute top-[42%] -translate-y-1/2 left-4 text-white  bg-opacity-50  p-3">
                        &#10094;
                    </button>
                    <button id="nextBtn"
                        class="absolute top-[42%] -translate-y-1/2 right-4 text-white   bg-opacity-50  p-3">
                        &#10095;
                    </button>
                </div>
            </div>
        </section>
    @endif
    @include('partials.model')
    @endsection
