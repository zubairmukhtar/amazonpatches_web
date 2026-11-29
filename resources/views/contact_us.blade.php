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

    <!-- Contact Information Section -->
    <section class="bg-white py-16">
        <div class="container mx-auto text-center">
            <h2 class="text-3xl font-bold mb-8">Get in Touch</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-gray-100 p-6 rounded-lg shadow-md">
                    <i class="fas fa-map-marker-alt text-3xl text-red-600"></i>
                    <h3 class="text-lg font-semibold mt-4">Our Location</h3>
                    <p class="mt-1 text-gray-700">{{ getSettings('address') }}</p>
                </div>
                <div class="bg-gray-100 p-6 rounded-lg shadow-md">
                    <i class="fas fa-envelope text-3xl text-red-600"></i>
                    <h3 class="text-lg font-semibold mt-4">Email Us</h3>
                    <p class="mt-2 text-gray-700"></i> {{ getSettings('contact_number') }}
                        </li>
                        </ul>
                </div>
                </p>
            </div>
            <div class="bg-gray-100 p-6 rounded-lg shadow-md">
                <i class="fas fa-phone-alt text-3xl text-red-600"></i>
                <h3 class="text-lg font-semibold mt-4">Call Us</h3>
                <p class="mt-2 text-gray-700">{{ getSettings('site_email') }}</p>
            </div>
        </div>
        </div>
    </section>

    <!-- Contact Form Section -->
    <section class="bg-gray-50 py-16">
        <div class="container mx-auto flex flex-col md:flex-row items-center">
            <div class="md:w-1/2 p-4">
                <img src="{{ asset('images/placeholder.svg') }}" alt="Placeholder image" class="rounded-lg shadow-md">
            </div>
            <div class="md:w-1/2 p-4">
                <h2 class="text-2xl font-bold mb-4">Leave a Message</h2>
                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif
                <form method="POST" action="{{ route('contact_us.store') }}" class="space-y-4">
                    @csrf
                    <input type="text" name="name" placeholder="Name"
                        class="w-full p-2 border border-gray-300 rounded" required>
                    <input type="email" name="email" placeholder="Email"
                        class="w-full p-2 border border-gray-300 rounded" required>
                    <input type="text" name="phone" placeholder="Phone Number"
                        class="w-full p-2 border border-gray-300 rounded" required>
                    <textarea name="message" placeholder="Message" class="w-full p-2 border border-gray-300 rounded h-32" required></textarea>
                    <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-blue-700">Submit</button>
                </form>
            </div>
        </div>
    </section>

    <!-- Map Section -->
    <section class="h-65">
        <div>
            <div class="bg-gray-300 h-65 rounded-lg shadow-md">
                <!-- Embed your map here -->
                <iframe src="https://www.google.com/maps/embed?pb=..." width="100%" height="500" style="border:0;"
                    allowfullscreen="" loading="lazy"></iframe>
            </div>
        </div>
    </section>
    @include('partials.model')
@endsection
