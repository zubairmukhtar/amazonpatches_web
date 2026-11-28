<div  class="sidebarModal fixed inset-0 z-50 hidden bg-gray-900 bg-opacity-50">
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

            <!-- Submit Button -->
            <div class="mt-6">
                <button type="submit"
                    class="w-full text-center bg-red-600 hover:bg-red-700 text-white py-2 px-3 rounded-md">Submit</button>
            </div>
        </form>

    </div>
</div>
<!-- Sign-in Modal -->
<div id="signInModal" class="  fixed inset-0 z-50 hidden bg-gray-900 bg-opacity-50 dark:bg-gray-800">
    <div
        class="fixed left-1/2 top-1/2 transform -translate-x-1/2 -translate-y-1/2 bg-black p-8 rounded shadow-lg w-full max-w-md dark:bg-gray-800 ">

        <!-- Centered logo and close button -->
        <div class="flex justify-center items-center mb-6">
            <img src="{{ env('MEDIA_FETCH_URL'). getSettings('site_logo') }}" alt="Patches Co." class="h-10 md:h-12">
        </div>

        <button id="closeSignInModal"
            class="absolute top-4 right-4 text-gray-600 hover:text-gray-900 text-2xl dark:text-gray-300">&times;</button>

        <form action="{{ route('login') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label for="email" class="block text-md mb-2 text-white">Email:</label>
                <input type="email" id="email" name="email"
                    class="w-full p-2 border rounded border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 focus:border-gray-500 dark:focus:border-gray-400"
                    required>
            </div>
            <div class="mb-4">
                <label for="password" class="block text-md mb-2 text-white">Password:</label>
                <input type="password" id="password" name="password"
                    class="w-full p-2 border rounded border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 focus:border-gray-500 dark:focus:border-gray-400"
                    required>
            </div>
            <!-- Display email error message -->
            @error('email')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
            <button type="submit"
                class="w-full block bg-orange-500 mt-3 text-white py-2 px-4 rounded hover:bg-orange-600 text-center">
                Sign in
            </button>

            <!-- Display general error message -->
            @if (session('error'))
                <p class="text-red-500 text-sm mt-4">{{ session('error') }}</p>
            @endif
        </form>

        <p class="mt-4 text-md text-gray-500 dark:text-gray-400">
            <a href="#" class="text-blue-600 hover:underline dark:text-blue-400">Forget Password</a>
        </p>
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