@extends('layouts.master')
@section('header')
    @parent
@endsection

@section('content')
<div class="flex flex-col md:flex-row">
    <!-- Sidebar -->
    @include('customer.layouts.left_sidebar')
    <!-- Main Content Area -->
    <div class="flex-1 bg-white p-4 md:p-8">
        <h2 class="text-xl font-semibold mb-4">My Personal Details</h2>

        <!-- Account Information Section -->
        <div class="border-b pb-4 mb-4">
            <h3 class="font-bold">Account:</h3>
            <p>{{auth()->user()->email}} </p>
        </div>

        <!-- Account Settings Section -->
        <div class="border-b pb-4 mb-4">
            <div class="flex justify-between items-center">
                <h3 class="font-bold">Account Setting</h3>
                <a href="{{route('account.setting')}}" class="text-orange-600 hover:underline">Edit</a>
            </div>
            <p><span class="font-semibold">First Name:</span> {{auth()->user()->first_name}} </p>
            <p><span class="font-semibold">Last Name:</span> {{auth()->user()->last_name}}</p>
            <p><span class="font-semibold">Gender:</span> {{auth()->user()->gender}}</p>
        </div>
        <!-- Change Password Section -->
        <div>
            <h3 class="font-bold mb-2">Change Your Password</h3>
            <div class="flex justify-between items-center">
                @php
                    $password = auth()->user()->without_hash_password;
                    $maskedPassword = str_repeat('*', strlen($password) - 3) . substr($password, -3);
                @endphp
                <p><span class="font-semibold">Existing Password:</span> {{ $maskedPassword }}</p>
                <a href="{{route('change.password')}}" class="text-orange-600 hover:underline">Edit</a>
            </div>
        </div>
    </div>
</div>
@endsection
