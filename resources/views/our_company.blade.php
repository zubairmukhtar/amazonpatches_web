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
                <h1 class="text-5xl font-bold">Lorem Ipsum </h1>
                <p class="mt-4 text-lg ">Lorem Ipsum is simply dummy text of the printing and typesetting industry.
                    Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown
                    printer took a galley of type and scrambled it to make a type specimen book.
                </p>

            </div>
            <div class="lg:w-2/3 mt-9 lg:mt-0 lg:text-right">
                <img src="{{ asset('images/placeholder.svg') }}" alt="Placeholder image"
                    class="mx-auto lg:ml-auto w-full h-auto lg:max-w-2xl">
            </div>
        </div>
    </header>
    <!-- Container for the About Section -->
    <section class="container mx-auto px-4 py-10">
        <!-- Image and About Text -->
        <div class="flex flex-col md:flex-row gap-8 items-center">
            <!-- Image -->
            <div class="w-full md:w-1/2">
                <img src="{{ asset('images/placeholder.svg') }}" alt="Placeholder image" class="rounded-lg shadow-lg">
            </div>

            <!-- About Text -->
            <div class="w-full md:w-1/2">
                <h2 class="text-3xl font-bold text-gray-800 mb-4">About AP</h2>
                <p class="text-gray-600 mb-4">
                    Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the
                    industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and
                    scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap
                    into electronic typesetting, remaining essentially unchanged.
                </p>
                <p class="text-gray-600 mb-4">
                    Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the
                    industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and
                    scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap
                    into electronic typesetting, remaining essentially unchanged.
                </p>
                <p class="text-gray-600">
                    Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the
                    industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and
                    scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap
                    into electronic typesetting, remaining essentially unchanged.
                </p>
            </div>
        </div>

        <!-- Vision Section -->
        <div class="flex flex-col md:flex-row gap-8 items-center mt-12">
            <!-- Vision Text -->
            <div class="w-full md:w-1/2">
                <h2 class="text-3xl font-bold text-gray-800 mb-4">Our Vision</h2>
                <p class="text-gray-600 mb-4">
                    Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the
                    industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and
                    scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap
                    into electronic typesetting, remaining essentially unchanged.
                </p>
                <p class="text-gray-600 mb-4">
                    Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the
                    industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and
                    scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap
                    into electronic typesetting, remaining essentially unchanged.
                </p>
            </div>

            <!-- Vision Image -->
            <div class="w-full md:w-1/2">
                <img src="{{ asset('images/placeholder.svg') }}" alt="Placeholder image" class="rounded-lg shadow-lg">
            </div>
        </div>
    </section>
    @include('partials.model')
@endsection
