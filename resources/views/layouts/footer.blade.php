  
   <!-- Footer Section -->
   <footer class="bg-black text-white py-10">
       <div class="container mx-auto flex flex-col md:flex-row justify-between space-y-6 md:space-y-0 px-4">
           <!-- Logo and Social Links -->
           <div class="flex flex-col items-center md:items-start">
            <img src="{{ asset('images/placeholder.svg') }}" alt="Placeholder image" class="h-10 md:h-12">
               <div class="flex space-x-4 mt-4">
                   <a target="_blank" href="{{getSettings('social_facebook')}}" class="text-gray-400 hover:text-white">
                       <i class="fab fa-facebook-f"></i>
                   </a>
                   <a target="_blank" href="{{getSettings('social_instagram')}}" class="text-gray-400 hover:text-white">
                       <i class="fab fa-instagram"></i>
                   </a>
                   <a target="_blank"  href="{{getSettings('social_linkedin')}}" class="text-gray-400 hover:text-white">
                       <i class="fab fa-linkedin-in"></i>
                   </a>
                   <a target="_blank" href="{{getSettings('social_linkedin')}}" class="text-gray-400 hover:text-white">
                       <i class="fab fa-pinterest"></i>
                   </a>
               </div>
           </div>

           <!-- Quick Links -->
           <div class="text-center md:text-left">
               <h4 class="font-bold text-lg">Quick Links</h4>
               <ul class="mt-4 space-y-2">
                   <li><a href="#" class="text-gray-400 hover:text-white">Home</a></li>
                   <li><a href="#" class="text-gray-400 hover:text-white">Products</a></li>
                   <li><a href="#" class="text-gray-400 hover:text-white">Our Compny</a>
                   </li>
                   <li><a href="#" class="text-gray-400 hover:text-white">Resources</a>
                   </li>
                   <li><a href="#" class="text-gray-400 hover:text-white">Blog</a></li>
                   <li><a href="#" class="text-gray-400 hover:text-white">Contact</a></li>
               </ul>
           </div>

           <!-- Site Links -->
           <div class="text-center md:text-left">
               <h4 class="font-bold text-lg">Site Links</h4>
               <ul class="mt-4 space-y-2">
                   <li><a href="#" class="text-gray-400 hover:text-white">Privacy
                           Policy</a></li>
                   <li><a href="#" class="text-gray-400 hover:text-white">Terms &
                           Conditions</a></li>
               </ul>
           </div>

           <!-- Contact Information -->
           <div class="text-center md:text-left">
               <h4 class="font-bold text-lg">Stay Tuned With Us</h4>
               <ul class="mt-4 space-y-2">
                   <li class="text-gray-400"><i class="fas fa-map-marker-alt"></i> {{getSettings('address')}}</li>
                   <li class="text-gray-400"><i class="fas fa-envelope"></i>
                       sales@amazonpatches.com</li>
                   <li class="text-gray-400"><i class="fas fa-phone"></i> {{getSettings('contact_number')}}
                   </li>
               </ul>
           </div>
       </div>
       <br>
   </footer>

   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
   <script src="https://cdn.jsdelivr.net/npm/lightgallery@2.1.8/lightgallery.umd.js"></script>

   <script>
    // Select both buttons with the same class
    let getQuoteBtns = document.querySelectorAll('.getQuoteBtn');
    let sidebarModal = document.querySelector('.sidebarModal');
    let closeSidebar = document.querySelector('.closeSidebar');

    // Add event listener to both buttons
    getQuoteBtns.forEach(button => {
        button.addEventListener('click', () => {
            sidebarModal.classList.remove('hidden');
        });
    });

    // Close the modal
    closeSidebar.addEventListener('click', () => {
        sidebarModal.classList.add('hidden');
    });

    // Close modal when clicking outside the form
    window.addEventListener('click', (e) => {
        if (e.target === sidebarModal) {
            sidebarModal.classList.add('hidden');
        }
    });

        // Open Sign-in Modal
        const signInBtn = document.getElementById('signInBtn');
        const signInModal = document.getElementById('signInModal');
        const closeSignInModal = document.getElementById('closeSignInModal');
        const signInEmail = document.getElementById('sign-in-email');

        if (signInModal) {
            const closeSignInDialog = () => {
                signInModal.classList.add('hidden');
                signInModal.setAttribute('aria-hidden', 'true');
                signInBtn?.setAttribute('aria-expanded', 'false');
                signInBtn?.focus();
            };

            signInBtn?.addEventListener('click', () => {
                signInModal.classList.remove('hidden');
                signInModal.setAttribute('aria-hidden', 'false');
                signInBtn.setAttribute('aria-expanded', 'true');
                signInEmail?.focus();
            });

            closeSignInModal?.addEventListener('click', closeSignInDialog);

            window.addEventListener('click', (event) => {
                if (event.target === signInModal) {
                    closeSignInDialog();
                }
            });

            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape' && !signInModal.classList.contains('hidden')) {
                    closeSignInDialog();
                }
            });

            if (!signInModal.classList.contains('hidden')) {
                signInEmail?.focus();
            }
        }

</script>


   <!-- JavaScript -->
   <script>
       document.addEventListener('DOMContentLoaded', function() {
           const fileInput = document.getElementById('file-upload');
           const dropArea = document.getElementById('dropArea');
           const imagePreviewContainer = document.getElementById('imagePreviewContainer');

           let uploadedFiles = [];

           // Make the drop area clickable and open the file dialog
           dropArea.addEventListener('click', function() {
               fileInput.click();
           });

           // Prevent default drag behaviors
           ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
               dropArea.addEventListener(eventName, preventDefaults, false);
           });

           function preventDefaults(e) {
               e.preventDefault();
               e.stopPropagation();
           }

           // Highlight drop area when item is dragged over
           ['dragenter', 'dragover'].forEach(eventName => {
               dropArea.classList.add('border-blue-500');
           });

           ['dragleave', 'drop'].forEach(eventName => {
               dropArea.classList.remove('border-blue-500');
           });

           // Handle drop
           dropArea.addEventListener('drop', handleDrop, false);

           function handleDrop(e) {
               let dt = e.dataTransfer;
               let files = dt.files;
               handleFiles(files);
           }

           // Handle file selection
           fileInput.addEventListener('change', function(e) {
               const files = fileInput.files;
               handleFiles(files);
           });

           function handleFiles(files) {
               [...files].forEach(file => {
                   if (file && file.size <= 20 * 1024 * 1024) { // 20MB file size limit
                       uploadedFiles.push(file); // Add to uploaded files array
                       const reader = new FileReader();
                       reader.onload = function(e) {
                           const imagePreviewElement = document.createElement('div');
                           imagePreviewElement.classList.add('relative');

                           const img = document.createElement('img');
                           img.src = e.target.result;
                           img.classList.add('w-32', 'h-32', 'object-cover', 'rounded-lg');

                           const removeButton = document.createElement('button');
                           removeButton.innerText = '×';
                           removeButton.classList.add('absolute', 'top-0', 'right-0', 'bg-red-500',
                               'text-white', 'rounded-full', 'w-6', 'h-6', 'flex', 'items-center',
                               'justify-center');
                           removeButton.addEventListener('click', () => {
                               imagePreviewElement.remove(); // Remove preview
                               uploadedFiles = uploadedFiles.filter(f => f !==
                               file); // Remove file from array
                           });

                           imagePreviewElement.appendChild(img);
                           imagePreviewElement.appendChild(removeButton);
                           imagePreviewContainer.appendChild(imagePreviewElement);
                       };
                       reader.readAsDataURL(file);
                   } else {
                       alert('File size should not exceed 2MB.');
                   }
               });
           }
       });

       const menuBtn = document.getElementById('menu-btn');
       const mobileMenu = document.querySelector('.mobile-menu');

       menuBtn.addEventListener('click', () => {
           mobileMenu.classList.toggle('hidden');
       });
   </script>
