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
                            <img src="{{ asset('images/placeholder.svg') }}"
                                alt="Placeholder image" class="w-full h-auto rounded-lg object-cover">
                        </div>
                        <div class="swiper-slide">
                            <img src="{{ asset('images/placeholder.svg') }}"
                                alt="Placeholder image" class="w-full h-auto rounded-lg object-cover">
                        </div>
                        <div class="swiper-slide">
                            <img src="{{ asset('images/placeholder.svg') }}"
                                alt="Placeholder image" class="w-full h-auto rounded-lg object-cover">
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
                            <img src="{{ asset('images/placeholder.svg') }}" alt="Placeholder image"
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
    <section id="order-process" class="bg-white py-16">
        <div class="container mx-auto text-center">
            <h2 class="text-4xl font-bold mb-8">Order Process</h2>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <img src="{{ asset('images/placeholder.svg') }}" alt="Placeholder image" class="mx-auto">
                    <h3 class="mt-4 text-xl font-semibold">Submit Your Design</h3>
                    <p class="mt-2">Lorem Ipsum is simply dummy text of the printing and typesetting industry.</p>
                </div>
                <div>
                    <img src="{{ asset('images/placeholder.svg') }}" alt="Placeholder image" class="mx-auto">
                    <h3 class="mt-4 text-xl font-semibold">Approve Your Proof</h3>
                    <p class="mt-2">Lorem Ipsum is simply dummy text of the printing and typesetting industry.</p>
                </div>
                <div>
                    <img src="{{ asset('images/placeholder.svg') }}" alt="Placeholder image" class="mx-auto">
                    <h3 class="mt-4 text-xl font-semibold">Production</h3>
                    <p class="mt-2">Lorem Ipsum is simply dummy text of the printing and typesetting industry.</p>
                </div>
                <div>
                    <img src="{{ asset('images/placeholder.svg') }}" alt="Placeholder image" class="mx-auto">
                    <h3 class="mt-4 text-xl font-semibold">Unbox and Enjoy</h3>
                    <p class="mt-2">Lorem Ipsum is simply dummy text of the printing and typesetting industry.</p>
                </div>
            </div>
        </div>
    </section>
    <!-- About Us Section -->
    <section id="about-us" class="bg-gray-50 py-16">
        <div class="container mx-auto text-center">
            <h2 class="text-4xl font-bold mb-8">About Us</h2>
            <p class="text-lg mb-6">{{$cms->text ?? null}}</p>
            <img src="{{ asset('images/placeholder.svg') }}" alt="Placeholder image" class="mx-auto w-full max-w-sm h-auto">
        </div>
    </section>
    
    @include('partials.faqs', ['faqSectionBackground' => 'bg-white'])

    @if(count($galleries) > 0)
        <section id="inspiration-gallery" class="bg-gray-50 px-4 py-16 sm:py-20">
            <div class="mx-auto max-w-7xl">
                <div class="mb-8 flex flex-col items-center gap-6 text-center sm:mb-10">
                    <div class="mx-auto max-w-2xl">
                        <p class="mb-3 text-sm font-semibold uppercase tracking-widest text-red-600">Made to inspire</p>
                        <h2 class="text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">
                            Inspiration Gallery
                        </h2>
                        <p class="mx-auto mt-3 max-w-xl text-base leading-7 text-slate-600">
                            Discover ideas for your next custom patch.
                        </p>
                    </div>
                    @if (count($galleries) > 1)
                        <div class="flex self-end justify-end gap-3">
                            <button type="button" class="gallery-prev flex h-11 w-11 items-center justify-center rounded-full border border-slate-300 bg-white text-slate-700 transition hover:border-red-600 hover:bg-red-600 hover:text-white focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2"
                                aria-label="Previous gallery images">
                                <svg aria-hidden="true" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m15 19-7-7 7-7"></path>
                                </svg>
                            </button>
                            <button type="button" class="gallery-next flex h-11 w-11 items-center justify-center rounded-full border border-slate-300 bg-white text-slate-700 transition hover:border-red-600 hover:bg-red-600 hover:text-white focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2"
                                aria-label="Next gallery images">
                                <svg aria-hidden="true" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m9 5 7 7-7 7"></path>
                                </svg>
                            </button>
                        </div>
                    @endif
                </div>

                <div class="swiper gallery-swiper overflow-hidden">
                    <div class="swiper-wrapper">
                        @foreach ($galleries as $gallery)
                            <div class="swiper-slide h-auto">
                                <figure class="group overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-200 transition hover:-translate-y-1 hover:shadow-lg">
                                    <img src="{{ asset('images/placeholder.svg') }}" alt="Placeholder image"
                                        class="h-64 w-full object-cover transition duration-500 group-hover:scale-105 sm:h-72">
                                </figure>
                            </div>
                        @endforeach
                    </div>
                </div>

                @if (count($galleries) > 1)
                    <div class="gallery-pagination mt-6 text-center text-sm font-medium text-slate-500" aria-live="polite"></div>
                @endif
            </div>
        </section>
    @endif
    @include('partials.model')
    @endsection
