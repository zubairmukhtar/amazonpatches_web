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
            <img src="https://images.ctfassets.net/ihx0a8chifpc/37SPg1N7dGiotuYoIYCWXk/611e638af077126bd6964ff53d12675b/dynamic-dummy-image-generator-1280x720.png?w=1920&q=60&fm=webp" alt="Emblems"
                class="mx-auto lg:ml-auto w-full h-auto lg:max-w-2xl">
        </div>
    </div>
</header>

 <!-- Blog Card Section -->
 <section class="py-10 px-4">
    <div class="container mx-auto grid gap-6 md:grid-cols-3">

        @foreach($blogs as $blog)
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <img src="{{ env('MEDIA_FETCH_URL') . $blog->featured_image }}" alt="Custom Hat Patches" class="w-full h-48 object-cover">
            <div class="p-6">
                <h3 class="text-lg font-bold text-gray-800">{{$blog->heading}}</h3>
                <p class="text-sm text-gray-500 mb-2">July 23, 2024</p>
                <p class="text-gray-600 mb-4">{{$blog->heading}}</p>
                <a href="{{route('blog.detail' , $blog->slug)}}" class="text-black hover:underline font-semibold">Read More »</a>
            </div>
        </div>
        @endforeach

    </div>
</section>
@include('partials.model')

@endsection
