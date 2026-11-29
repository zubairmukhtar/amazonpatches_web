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

    @if ($cms && ($cms->heading || $cms->text || $cms->icon))
        <header class="bg-black text-white py-16">
            <div class="container mx-auto flex flex-col lg:flex-row items-center lg:items-center">
                <div class="lg:w-1/3">
                    @if ($cms->heading)
                        <h1 class="text-5xl font-bold">{{ $cms->heading }}</h1>
                    @endif
                    @if ($cms->text)
                        <p class="mt-4 text-lg">{!! $cms->text !!}</p>
                    @endif
                </div>
                <div class="mx-auto lg:ml-auto w-full h-auto lg:max-w-2xl">
                    @if ($cms->icon)
                        <img src="{{ asset('images/placeholder.svg') }}" alt="Placeholder image" class="mx-auto lg:ml-auto w-full h-auto lg:max-w-2xl">
                    @endif
                </div>
            </div>
        </header>
    @endif

    @if (count($products) > 0)
        <section id="products" class="py-16 bg-gray-50">
            <div class="container mx-auto">
                <h2 class="text-4xl font-bold text-center mb-10">{{ $cms->heading ?? null }}</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                @foreach ($products as $product)

                        <div
                            class="bg-white p-6 rounded-lg shadow-lg text-center transform transition duration-300 hover:bg-gray-100 hover:shadow-xl hover:scale-105">
                            <div class="relative">

                                <img src="{{ asset('images/placeholder.svg') }}" alt="Placeholder image" class="mx-auto mb-4">
                                <!-- Sale Tag -->
                                {{-- <span
                            class="absolute top-0 right-0 bg-red-500 text-white text-xs px-2 py-1 rounded-bl-lg">SALE</span> --}}
                            </div>
                            <h3 class="text-xl font-semibold mb-2">{{ $product->name ?? null }}</h3>
                            <p class="text-md text-gray-500 mb-4">{!! $product->text !!}</p>
                            <div class="flex justify-center mt-2">
                            </div>
                        </div>
                @endforeach
            </div>
            </div>
        </section>
    @endif
    @if (count($productBackingBorders) > 0)
        <div class="container mx-auto my-8">
            <h2 class="text-4xl font-bold text-center mb-10">Backing and Border Options</h2>
            <div class="flex justify-center">
                <div class="flex space-x-3">
                    <!-- First Tab - Initially Red -->
                    <button id="backing-tab"
                        class="text-lg font-semibold py-2 px-4 bg-red-600 text-white focus:outline-none">
                        Backing Options
                    </button>
                    <!-- Second Tab - Initially Black -->
                    <button id="border-tab" class="text-lg font-semibold py-2 px-4 bg-black text-white focus:outline-none">
                        Border Options
                    </button>
                </div>
            </div>
        </div>

        <div class="mt-3">
            <!-- Backing Content -->
            <div id="backing-content" class="tab-content grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 text-center">
                @foreach ($productBackingBorders as $productBackingBorder)
                    @if ($productBackingBorder->type == 1)
                        <div class="bg-white p-6 rounded-lg shadow-md">
                            <img src="{{ asset('images/placeholder.svg') }}" alt="Placeholder image"
                                class="mx-auto mb-4 rounded-full">
                            <h3 class="text-xl font-semibold mb-2">{{ $productBackingBorder->name ?? null }}</h3>
                            <p class="text-md text-gray-500">{!! $productBackingBorder->text !!}</p>
                        </div>
                    @endif
                @endforeach
            </div>

            <!-- Border Content -->
            <div id="border-content"
                class="tab-content grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 text-center hidden">
                @foreach ($productBackingBorders as $productBackingBorder)
                    @if ($productBackingBorder->type == 2)
                        <div class="bg-white p-6 rounded-lg shadow-md">
                            <img src="{{ asset('images/placeholder.svg') }}" alt="Placeholder image"
                                class="mx-auto mb-4 rounded-full">
                            <h3 class="text-xl font-semibold mb-2">{{ $productBackingBorder->name ?? null }}</h3>
                            <p class="text-md text-gray-500">{!! $productBackingBorder->text !!}</p>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>
    @endif

    </div>
    @include('partials.faqs')

    @include('partials.model')
    <script>
        document.getElementById('backing-tab').addEventListener('click', function() {
            // Show backing content and hide border content
            document.getElementById('backing-content').classList.remove('hidden');
            document.getElementById('border-content').classList.add('hidden');
            // Change button styles
            this.classList.add('bg-red-600', 'text-white');
            document.getElementById('border-tab').classList.remove('bg-red-600', 'text-white');
            document.getElementById('border-tab').classList.add('bg-black', 'text-white');
        });

        document.getElementById('border-tab').addEventListener('click', function() {
            // Show border content and hide backing content
            document.getElementById('border-content').classList.remove('hidden');
            document.getElementById('backing-content').classList.add('hidden');
            // Change button styles
            this.classList.add('bg-red-600', 'text-white');
            document.getElementById('backing-tab').classList.remove('bg-red-600', 'text-white');
            document.getElementById('backing-tab').classList.add('bg-black', 'text-white');
        });
    </script>
@endsection
