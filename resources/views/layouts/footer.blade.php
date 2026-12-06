   <footer class="border-t border-slate-800 bg-slate-950 text-slate-300">
       <div class="mx-auto max-w-7xl px-6 py-14 lg:px-8 lg:py-16">
           <div class="grid grid-cols-1 gap-10 sm:grid-cols-2 lg:grid-cols-4 lg:gap-12">
               <div>
                   <a href="{{ route('home') }}" class="inline-block text-xl font-bold tracking-tight text-white">
                       Amazon <span class="text-red-500">Patches</span>
                   </a>
                   <p class="mt-4 max-w-xs text-sm leading-6 text-slate-400">
                       Explore custom patches, helpful resources, and support for your next project.
                   </p>
                   <nav class="mt-6 flex items-center gap-3" aria-label="Social media">
                       @if (getSettings('social_facebook'))
                           <a href="{{ getSettings('social_facebook') }}" target="_blank" rel="noopener noreferrer"
                               aria-label="Facebook"
                               class="flex h-10 w-10 items-center justify-center rounded-full border border-slate-700 text-slate-400 transition hover:border-red-500 hover:bg-red-600 hover:text-white">
                               <i class="fab fa-facebook-f" aria-hidden="true"></i>
                           </a>
                       @endif
                       @if (getSettings('social_instagram'))
                           <a href="{{ getSettings('social_instagram') }}" target="_blank" rel="noopener noreferrer"
                               aria-label="Instagram"
                               class="flex h-10 w-10 items-center justify-center rounded-full border border-slate-700 text-slate-400 transition hover:border-red-500 hover:bg-red-600 hover:text-white">
                               <i class="fab fa-instagram" aria-hidden="true"></i>
                           </a>
                       @endif
                       @if (getSettings('social_linkedin'))
                           <a href="{{ getSettings('social_linkedin') }}" target="_blank" rel="noopener noreferrer"
                               aria-label="LinkedIn"
                               class="flex h-10 w-10 items-center justify-center rounded-full border border-slate-700 text-slate-400 transition hover:border-red-500 hover:bg-red-600 hover:text-white">
                               <i class="fab fa-linkedin-in" aria-hidden="true"></i>
                           </a>
                       @endif
                   </nav>
               </div>

               <nav aria-label="Explore">
                   <h2 class="text-sm font-semibold uppercase tracking-wider text-white">Explore</h2>
                   <ul class="mt-5 space-y-3 text-sm">
                       <li><a href="{{ route('home') }}" class="transition hover:text-white">Home</a></li>
                       <li><a href="{{ route('product') }}" class="transition hover:text-white">Custom Patches</a></li>
                       <li><a href="{{ route('sample_box') }}" class="transition hover:text-white">Sample Box</a></li>
                   </ul>
               </nav>

               <nav aria-label="Company">
                   <h2 class="text-sm font-semibold uppercase tracking-wider text-white">Company</h2>
                   <ul class="mt-5 space-y-3 text-sm">
                       <li><a href="{{ route('our_company') }}" class="transition hover:text-white">Our Company</a></li>
                       <li><a href="{{ route('resource') }}" class="transition hover:text-white">Resources</a></li>
                       <li><a href="{{ route('blog') }}" class="transition hover:text-white">Blog</a></li>
                       <li><a href="{{ route('contact_us') }}" class="transition hover:text-white">Contact Us</a></li>
                   </ul>
               </nav>

               <div>
                   <h2 class="text-sm font-semibold uppercase tracking-wider text-white">Get in touch</h2>
                   <ul class="mt-5 space-y-4 text-sm">
                       @if (getSettings('address'))
                           <li class="flex items-start gap-3">
                               <i class="fas fa-map-marker-alt mt-1 text-red-500" aria-hidden="true"></i>
                               <span>{{ getSettings('address') }}</span>
                           </li>
                       @endif
                       <li class="flex items-center gap-3">
                           <i class="fas fa-envelope text-red-500" aria-hidden="true"></i>
                           <a href="mailto:{{ getSettings('site_email') ?: 'sales@amazonpatches.com' }}"
                               class="transition hover:text-white">
                               {{ getSettings('site_email') ?: 'sales@amazonpatches.com' }}
                           </a>
                       </li>
                       @if (getSettings('contact_number'))
                           <li class="flex items-center gap-3">
                               <i class="fas fa-phone text-red-500" aria-hidden="true"></i>
                               <a href="tel:{{ getSettings('contact_number') }}" class="transition hover:text-white">
                                   {{ getSettings('contact_number') }}
                               </a>
                           </li>
                       @endif
                   </ul>
               </div>
           </div>

           <div class="mt-12 border-t border-slate-800 pt-6 text-center text-xs text-slate-500 sm:text-left">
               &copy; {{ date('Y') }} Amazon Patches. All rights reserved.
           </div>
       </div>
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
            sidebarModal.setAttribute('aria-hidden', 'false');
        });
    });

    // Close the modal
    closeSidebar.addEventListener('click', () => {
        sidebarModal.classList.add('hidden');
        sidebarModal.setAttribute('aria-hidden', 'true');
    });

    // Close modal when clicking outside the form
    window.addEventListener('click', (e) => {
        if (e.target === sidebarModal) {
            sidebarModal.classList.add('hidden');
            sidebarModal.setAttribute('aria-hidden', 'true');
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
