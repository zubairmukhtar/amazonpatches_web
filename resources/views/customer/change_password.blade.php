@extends('layouts.master')
@section('header')
    @parent
@endsection

@section('content')
    <div class="flex flex-col md:flex-row">
        <!-- Sidebar -->
        @include('customer.layouts.left_sidebar')
        <!-- Main Content -->
        <div class="flex-1 bg-white p-4 md:p-8">
            <a href="{{route('user.profile')}}" class="text-gray-700 hover:text-orange-600 flex items-center mb-4 text-right"><i
                    class="fas fa-arrow-left mr-3"></i>Back</a>
            <h1 class="text-2xl font-bold text-center mb-6">Change Password</h1>
            <form id="account-form" method="POST" action="{{ route('user.update_password') }}" class="space-y-7 mt-5">
                @csrf
                <div class="w-full max-w-lg mx-auto">
                    <label for="new-password" class="block text-sm font-medium text-gray-700">New Password</label>
                    <input type="password" id="new-password" name="new_password" placeholder="Enter New Password"
                        class="mt-1 p-2 border border-gray-300 rounded-md w-full">
                    <span id="new-password-error" class="text-red-500 text-sm hidden">New password is required.</span>
                </div>
                <div class="w-full max-w-lg mx-auto">
                    <label for="confirm-password" class="block text-sm font-medium text-gray-700">Confirm Password</label>
                    <input type="password" id="confirm-password" name="confirm_password" placeholder="Confirm New Password"
                        class="mt-1 p-2 border border-gray-300 rounded-md w-full">
                    <span id="confirm-password-error" class="text-red-500 text-sm hidden">Passwords do not match.</span>
                </div>
                <div class="w-full max-w-lg mx-auto">
                    <button type="submit"
                        class="bg-red-600 text-white py-2 px-4 rounded-md hover:bg-red-700 w-full">Save</button>
                </div>
            </form>
        </div>
    </div>

    <!-- jQuery Validation Script -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#account-form').on('submit', function(e) {
                let isValid = true;
                const newPassword = $('#new-password').val().trim();
                const confirmPassword = $('#confirm-password').val().trim();

                // Validate New Password
                if (newPassword === '') {
                    $('#new-password-error').removeClass('hidden');
                    isValid = false;
                } else {
                    $('#new-password-error').addClass('hidden');
                }

                // Validate Confirm Password
                if (confirmPassword === '' || confirmPassword !== newPassword) {
                    $('#confirm-password-error').removeClass('hidden');
                    isValid = false;
                } else {
                    $('#confirm-password-error').addClass('hidden');
                }

                // Prevent form submission if validation fails
                if (!isValid) {
                    e.preventDefault();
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
