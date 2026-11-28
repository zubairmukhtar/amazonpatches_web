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
                <h1 class="text-5xl font-bold">Emblem Resource Center.</h1>
                <p class="mt-4 text-lg ">Our Most Popular Choice. With over 20 years of embroidery expertise, we’re
                    passionate about transforming your artwork into stunning patches with intricate detail and
                    long-lasting durability.
                </p>

            </div>
            <div class="lg:w-2/3 mt-9 lg:mt-0 lg:text-right">
                <img src="https://via.placeholder.com/500x300" alt="Emblems"
                    class="mx-auto lg:ml-auto w-full h-auto lg:max-w-2xl">
            </div>
        </div>
    </header>

    <div class="container mx-auto mt-10">
        <div class="flex justify-center">
            <!-- Tabs and Content Section -->
            <div class="bg-white shadow-lg rounded-lg w-full md:w-3/4 flex">
                <!-- Left Sidebar Tabs -->
                <div class="w-1/4 border-r">
                    @foreach ($resource->resource_media as $key => $media)
                        <button
                            id="tab{{ $key + 1 }}"
                            class="w-full py-3 px-4 text-left {{ $key === 0 ? 'tab-active' : '' }} border-b border-gray-300"
                            onclick="openTab('content{{ $key + 1 }}')">
                            {{ $media->category->name }}
                        </button>
                    @endforeach
                </div>

                <!-- Right Content Section -->
                <div class="w-3/4 p-4 bg-white-100">
                    @foreach ($resource->resource_media as $key => $media)
                        <div id="content{{ $key + 1 }}" class="tab-content {{ $key === 0 ? '' : 'hidden' }}">
                            <h2 class="text-xl font-bold mb-4">{{ $media->category->name }}</h2>

                          @if ($media->type === 'link')
                            <iframe 
                                width="560" 
                                height="315" 
                                src="https://www.youtube.com/embed/{{ $media->link }}" 
                                title="YouTube video player" 
                                frameborder="0" 
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" 
                                referrerpolicy="strict-origin-when-cross-origin" 
                                allowfullscreen>
                            </iframe>

                            @elseif ($media->type === 'image')
                                <!-- Display Image -->
                                <img
                                    src="{{ env('RESOURCE_URL') . $media->icon }}"
                                    alt="{{ $media->category->name }}"
                                    class="w-full h-auto rounded-lg">
                            @else
                                <p class="text-gray-500">No content available for this category.</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>


    @include('partials.model')

    <script>
        function openTab(contentId) {
            // Hide all content
            document.querySelectorAll('.tab-content').forEach(content => content.classList.add('hidden'));

            // Remove active class from all tabs
            document.querySelectorAll('button').forEach(tab => tab.classList.remove('tab-active'));

            // Show the clicked content and add active class
            document.getElementById(contentId).classList.remove('hidden');
            document.getElementById('tab' + contentId.slice(-1)).classList.add('tab-active');
        }
    </script>
@endsection
