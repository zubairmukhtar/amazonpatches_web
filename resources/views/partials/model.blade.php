<div class="sidebarModal fixed inset-0 z-50 {{ $errors->has('g-recaptcha-response') ? '' : 'hidden' }} bg-slate-950/40 backdrop-blur-sm"
    aria-hidden="{{ $errors->has('g-recaptcha-response') ? 'false' : 'true' }}">
    <div class="fixed left-0 top-0 bottom-0 w-full md:w-1/3 bg-gray-100 p-8 overflow-y-auto max-h-screen">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-semibold">Get Started</h2>
            <button  class="closeSidebar text-gray-600 hover:text-gray-900 text-2xl">&times;</button>
        </div>
        <form action="{{ route('store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <!-- Radio Buttons for Selection -->
            <div class="mt-4">
                <label class="block font-medium text-gray-700">Choose an Option:</label>
                <div class="flex items-center mt-2">
                    <input type="radio" id="getQuote" name="orderType" value="Get a Quote" class="mr-2" required onclick="toggleAddressField()">
                    <label for="getQuote" class="mr-4">Get a Quote</label>

                    <input type="radio" id="patchesOrder" name="orderType" value="Patches Order" class="mr-2" required onclick="toggleAddressField()" checked>
                    <label for="patchesOrder">Patches Order</label>
                </div>
            </div>

            <!-- Width and Height -->
            <div class="grid grid-cols-2 gap-4 mt-3">
                <input type="number" name="width" placeholder="Width" class="p-2 border rounded" required>
                <input type="number" name="height" placeholder="Height" class="p-2 border rounded" required>
            </div>

            <!-- Product Type (Embroidered Patches) -->
            <div class="mt-4">
                <select class="w-full p-2 border rounded" name="embroidered" required>
                    <option selected disabled>Please Select</option>
                    <option value="Embroidered Patches">Embroidered Patches</option>
                    <option value="Chenille Patches">Chenille Patches</option>
                    <option value="PVC Patches">PVC Patches</option>
                    <option value="Silicone Patches">Silicone Patches</option>
                    <option value="Leather Patches">Leather Patches</option>
                    <option value="Woven Patches">Woven Patches</option>
                    <option value="Sublimated Patches">Sublimated Patches</option>
                </select>
            </div>

            <!-- Quantity and Name -->
            <div class="grid grid-cols-2 gap-4 mt-4">
                <input type="text" name="quantity" placeholder="Quantity" class="p-2 border rounded" required>
                <input type="text" name="name" placeholder="Name" class="p-2 border rounded" required>
                <!-- Renamed from 'qty' to 'name' -->
            </div>

            <!-- Email and Phone -->
            <div class="grid grid-cols-2 gap-4 mt-4">
                <input type="email" name="email" placeholder="Email" class="p-2 border rounded" required>
                <input type="tel" name="phone" placeholder="Phone" class="p-2 border rounded" required>
            </div>

            <!-- Additional Information -->
            <textarea name="instruction" placeholder="Instructions" class="w-full mt-4 p-2 border rounded"></textarea>

            <!-- Budget for the Patches -->
            <input type="text" name="budget" placeholder="Targeted Budget for these?"
                class="w-full mt-4 p-2 border rounded">

            <!-- Address Input (Hidden by Default) -->
            <div id="addressField" class="mt-5 hidden">
                <input type="text" name="address" class="mt-1 p-2 border border-gray-300 rounded-md w-full"
                    placeholder="Enter Address Street name, Street No, Company name, Building">
            </div>

            <!-- Multiple File Upload -->
            <div class="mt-5">
                <label class="block text-md font-medium text-gray-900">Upload Files</label>
                <div id="dropArea"
                    class="flex flex-col items-center justify-center w-full h-32 border-2 border-dashed border-gray-300 rounded-lg cursor-pointer bg-gray-50">
                    <div class="flex flex-col items-center justify-center pt-5 pb-6">
                        <svg aria-hidden="true" class="w-10 h-10 mb-3 text-gray-400" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M7 16V4a4 4 0 014-4h2a4 4 0 014 4v12m-7 4h6"></path>
                        </svg>
                        <p class="mb-2 text-md text-gray-500"><span class="font-semibold">Click to upload</span> or
                            drag and drop</p>
                        <p class="text-xs text-gray-500">SVG, PNG, JPG, or GIF (Max 20MB each)</p>
                    </div>
                    <!-- Hidden File Input -->
                    <input id="file-upload" type="file" name="image[]" class="hidden" accept="image/*" multiple>
                </div>

                <!-- Preview Images (If needed) -->
                <div id="imagePreviewContainer" class="mt-4 grid grid-cols-2 gap-4"></div>
            </div>

            <!-- Google reCAPTCHA -->
            <div class="mt-5">
                <div class="g-recaptcha" data-sitekey="{{ config('recaptcha.site_key') }}"></div>
            </div>
            @error('g-recaptcha-response')
                <p class="mt-2 text-sm text-red-600" role="alert">{{ $message }}</p>
            @enderror

            <!-- Submit Button -->
            <div class="mt-6">
                <button type="submit"
                    class="w-full text-center bg-red-600 hover:bg-red-700 text-white py-2 px-3 rounded-md">Submit</button>
            </div>
        </form>

    </div>
</div>
<!-- Sign-in Modal -->
<div id="signInModal"
    class="fixed inset-0 z-50 flex {{ $errors->has('email') || session('error') ? '' : 'hidden' }} items-center justify-center bg-slate-950/60 p-4 backdrop-blur-sm"
    role="dialog"
    aria-modal="true"
    aria-hidden="{{ $errors->has('email') || session('error') ? 'false' : 'true' }}"
    aria-labelledby="signInTitle"
    aria-describedby="signInDescription">
    <div class="relative w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl sm:p-8">
        <button id="closeSignInModal" type="button" aria-label="Close sign-in dialog"
            class="absolute right-4 top-4 rounded-full p-2 text-slate-400 transition hover:bg-slate-100 hover:text-slate-700 focus:outline-none focus:ring-2 focus:ring-red-500">
            <svg aria-hidden="true" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18 18 6M6 6l12 12"></path>
            </svg>
        </button>

        <div class="mb-8 text-center">
            <div class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-full bg-red-50 text-red-600">
                <svg aria-hidden="true" class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                        d="M16 11V7a4 4 0 0 0-8 0v4m-1 0h10a2 2 0 0 1 2 2v6a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2v-6a2 2 0 0 1 2-2Z"></path>
                </svg>
            </div>
            <h2 id="signInTitle" class="text-2xl font-semibold tracking-tight text-slate-900">Welcome back</h2>
            <p id="signInDescription" class="mt-2 text-sm text-slate-500">Sign in to continue to your account.</p>
        </div>

        <form action="{{ route('login') }}" method="POST" class="space-y-5">
            @csrf
            <div>
                <label for="sign-in-email" class="mb-2 block text-sm font-medium text-slate-700">Email address</label>
                <input type="email" id="sign-in-email" name="email" value="{{ old('email') }}"
                    autocomplete="username" required
                    class="w-full rounded-lg border border-slate-300 px-4 py-3 text-slate-900 placeholder:text-slate-400 focus:border-red-500 focus:outline-none focus:ring-2 focus:ring-red-500/20">
                @error('email')
                    <p class="mt-2 text-sm text-red-600" role="alert">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="sign-in-password" class="mb-2 block text-sm font-medium text-slate-700">Password</label>
                <input type="password" id="sign-in-password" name="password" autocomplete="current-password" required
                    class="w-full rounded-lg border border-slate-300 px-4 py-3 text-slate-900 placeholder:text-slate-400 focus:border-red-500 focus:outline-none focus:ring-2 focus:ring-red-500/20">
            </div>

            @if (session('error'))
                <p class="text-sm text-red-600" role="alert">{{ session('error') }}</p>
            @endif

            <button type="submit"
                class="w-full rounded-lg bg-red-600 px-4 py-3 font-semibold text-white shadow-sm transition hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2">
                Sign in
            </button>
        </form>

        <p class="mt-6 text-center text-xs text-slate-500">Your account information is protected.</p>
    </div>
</div>
<script>
    function toggleAddressField() {
        const addressField = document.getElementById('addressField');
        const patchesOrderRadio = document.getElementById('patchesOrder');

        if (patchesOrderRadio.checked) {
            addressField.classList.remove('hidden');
        } else {
            addressField.classList.add('hidden');
        }
    }

    toggleAddressField();
</script>

 <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
 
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