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
    <header class="bg-black text-white py-16">
        <div class="container mx-auto flex flex-col lg:flex-row items-center lg:items-center">
            <div class="lg:w-1/3  ">
                <h1 class="text-5xl font-bold">Custom Patches For Everyone.</h1>
                <p class="mt-4 text-lg ">We’re your one-stop shop for turning ideas into reality, with personalized service
                    and quality you’ll love.</p>

            </div>
            <div class="lg:w-2/3 mt-9 lg:mt-0 lg:text-right">
                <img src="https://via.placeholder.com/500x300" alt="Emblems"
                    class="mx-auto lg:ml-auto w-full h-auto lg:max-w-2xl">
            </div>
        </div>
    </header>

    <!-- Our Custom Products Section -->
    <section id="products" class="py-16 bg-gray-50">
        <div class="container mx-auto">
            <h2 class="text-4xl font-bold text-center mb-10">Our Custom Products</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- Product Card 1 -->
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

    @include('partials.faqs')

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
    </section>    @include('partials.model')
@endsection
