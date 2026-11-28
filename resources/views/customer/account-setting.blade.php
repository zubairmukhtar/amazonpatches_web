@extends('layouts.master')
@section('header')
    @parent
@endsection

@section('content')
    <!-- Main container -->
    <div class="flex flex-col md:flex-row">
        @include('customer.layouts.left_sidebar')
        <!-- Main Content Area -->
        <div class="flex-1 bg-white p-4 md:p-8">
            <a href="{{route('account.setting')}}" class="text-gray-700 hover:text-orange-600 flex items-center mb-6 text-right"><i
                    class="fas fa-arrow-left mr-3"></i>Back</a>
            <h1 class="text-2xl font-bold text-center mb-6">Account Setting</h1>

            <form id="account-form" action="{{route('update.user.profile')}}" class="space-y-7" method="POST">
                 @csrf

                <div class="w-full max-w-lg mx-auto">
                    <label for="first-name" class="block text-sm font-medium text-gray-700">First Name</label>
                    <input type="text" id="first-name" name="first_name" placeholder="Enter First Name" value="{{ auth()->user()->first_name }}"
                        class="mt-1 p-2 border border-gray-300 rounded-md w-full">
                    <span id="first-name-error" class="text-red-500 text-sm hidden">First name is required.</span>
                </div>
                <div class="w-full max-w-lg mx-auto">
                    <label for="last-name" class="block text-sm font-medium text-gray-700">Last Name</label>
                    <input type="text" id="last-name" placeholder="Enter Last Name"
                        value="{{ auth()->user()->last_name }}" name="last_name" class="mt-1 p-2 border border-gray-300 rounded-md w-full">
                    <span id="last-name-error" class="text-red-500 text-sm hidden">Last name is required.</span>
                </div>
                <div class="w-full max-w-lg mx-auto">
                    <label for="gender" class="block text-sm font-medium text-gray-700">Gender</label>
                    <select id="gender" name="gender" class="mt-1 p-2 border border-gray-300 rounded-md w-full">
                        <option disabled {{ auth()->user()->gender ? '' : 'selected' }}>Please Select</option>
                        <option value="Male" {{ auth()->user()->gender == 'Male' ? 'selected' : '' }}>Male</option>
                        <option value="Female" {{ auth()->user()->gender == 'Female' ? 'selected' : '' }}>Female</option>
                        <option value="Other" {{ auth()->user()->gender == 'Other' ? 'selected' : '' }}>Other</option>
                    </select>
                    <span id="gender-error" class="text-red-500 text-sm hidden">Please select your gender.</span>
                </div>
                <div class="w-full max-w-lg mx-auto">
                    <button type="submit" class="bg-red-600 text-white py-2 px-4 rounded-md hover:bg-red-700 w-full">Save</button>
                </div>
            </form>
        </div>
    </div>

    <!-- jQuery Validation Script -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function () {
            $('#account-form').on('submit', function (e) {
                e.preventDefault();

                let isValid = true;

                // Validate First Name
                if ($('#first-name').val().trim() === '') {
                    $('#first-name-error').removeClass('hidden');
                    isValid = false;
                } else {
                    $('#first-name-error').addClass('hidden');
                }

                // Validate Last Name
                if ($('#last-name').val().trim() === '') {
                    $('#last-name-error').removeClass('hidden');
                    isValid = false;
                } else {
                    $('#last-name-error').addClass('hidden');
                }

                // Validate Gender
                if ($('#gender').val() === null || $('#gender').val() === 'Please Select') {
                    $('#gender-error').removeClass('hidden');
                    isValid = false;
                } else {
                    $('#gender-error').addClass('hidden');
                }

                // If all fields are valid, submit the form
                if (isValid) {
                    // You can proceed with form submission, e.g., using AJAX or submitting normally
                    this.submit();
                }
            });
        });
    </script>
    @if (session()->has('success'))
    <script>
        $(document).ready(function() {
            toastr.options = {
                "closeButton": true,
                "progressBar": true,
                "positionClass": "toast-top-right", // Adjust position as needed
                "showDuration": "300",
                "hideDuration": "1000",
                "timeOut": "5000",
                "extendedTimeOut": "1000",
                "showEasing": "swing",
                "hideEasing": "linear",
                "showMethod": "fadeIn",
                "hideMethod": "fadeOut"
            };
            toastr.success('{{ session('success') }}');
        });
    </script>
@endif

@endsection
