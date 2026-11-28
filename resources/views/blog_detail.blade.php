@extends('layouts.master')

@section('header')
    @parent
@endsection

@section('content')
    <div class="container mx-auto p-6">
        <div class="  rounded-lg overflow-hidden">
            <!-- detail Title -->
            <h1 class="text-4xl font-bold text-gray-900 mb-4">{{ $detail->heading }}</h1>

            <!-- Featured Image -->
            <img src="{{ env('MEDIA_FETCH_URL') . $detail->featured_image }}" alt="Featured Image" class="w-full  mb-4">

            <!-- detail Content -->
            <div class="text-lg text-gray-700 space-y-4">
                <p class="text-sm text-gray-500">{{ \Carbon\Carbon::parse($detail->created_at)->format('F j, Y') }}</p>
                <div class="space-y-4">
                    {!! $detail->text !!}
                </div>
            </div>

            <!-- Tags -->
            <div class="mt-4">
                <p class="font-semibold text-gray-700">Tags:</p>
                <span class="inline-block bg-blue-100 text-blue-700 text-sm py-1 px-3 rounded-full">{{ $detail->tags }}</span>
            </div>

            <!-- Description -->
            <div class="mt-4">
                <p class="font-semibold text-gray-700">Description:</p>
                <p class="text-gray-600">{{ $detail->description }}</p>
            </div>
        </div>
    </div>
@endsection
