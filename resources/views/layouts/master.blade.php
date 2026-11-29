<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Custom Emblems</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/lightgallery@2.1.8/css/lightgallery-bundle.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet"/>
    <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />

    <style>
        /* Ensure the submenu stays hidden until hovered */
        .submenu {
            display: none;
        }
        .menu-item:hover .submenu {
            display: block;
        }
        /* Mobile menu should be hidden by default */
        .mobile-menu {
            display: none;
        }
        /* Show mobile menu when active */
        .menu-toggle.active .mobile-menu {
            display: block;
        }
        .bg-gray-900 {
            --tw-bg-opacity: 1;
            background-color: rgb(17 24 39 / 0%) !important;
        }
        .page-loader {
            position: fixed;
            inset: 0;
            z-index: 9999;
            display: grid;
            place-items: center;
            background: rgba(255, 255, 255, 0.97);
            opacity: 1;
            visibility: visible;
            transition: opacity 200ms ease, visibility 200ms ease;
        }
        .page-loader.is-hidden {
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
        }
        .page-loader-content {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 14px;
        }
        .page-loader-spinner {
            width: 44px;
            height: 44px;
            border: 3px solid #e5e7eb;
            border-top-color: #dc2626;
            border-radius: 50%;
            animation: page-loader-spin 800ms linear infinite;
        }
        .page-loader-label {
            color: #374151;
            font-size: 14px;
            font-weight: 600;
            letter-spacing: 0.01em;
        }
        @keyframes page-loader-spin {
            to { transform: rotate(360deg); }
        }
        @media (prefers-reduced-motion: reduce) {
            .page-loader,
            .page-loader-spinner {
                transition: none;
                animation: none;
            }
        }
    </style>
</head>

<body class="font-sans bg-white">
    <div id="page-loader" class="page-loader" role="status" aria-live="polite">
        <div class="page-loader-content">
            <span class="page-loader-spinner" aria-hidden="true"></span>
            <span class="page-loader-label">Loading your experience</span>
        </div>
    </div>
    @section('header')
        @include('layouts.header')
    @show
    @yield('top-styles')
    <!-- ============================================================== -->
    <!-- Start right Content here -->
    <!-- ============================================================== -->

    @yield('content')
    <!-- ============================================================== -->
    <!-- End Right content here -->
    <!-- ============================================================== -->
    @section('footer')
        @include('layouts.footer')
    @show
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/lightgallery@2.1.8/lightgallery.umd.js"></script>
<!-- Add this before the closing </body> tag -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>

<script>
    const pageLoader = document.getElementById('page-loader');
    const hidePageLoader = () => pageLoader?.classList.add('is-hidden');

    if (document.readyState === 'complete') {
        hidePageLoader();
    } else {
        window.addEventListener('load', hidePageLoader, { once: true });
        window.setTimeout(hidePageLoader, 8000);
    }
</script>

<script>
        document.addEventListener('DOMContentLoaded', function () {
            const fileInput = document.getElementById('file-upload');
            const dropArea = document.getElementById('dropArea');
            const imagePreviewContainer = document.getElementById('imagePreviewContainer');

            let uploadedFiles = [];

            // Make the drop area clickable and open the file dialog
            dropArea.addEventListener('click', function () {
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
            fileInput.addEventListener('change', function (e) {
                const files = fileInput.files;
                handleFiles(files);
            });

            function handleFiles(files) {
                [...files].forEach(file => {
                    if (file && file.size <= 20 * 1024 * 1024) { // 20MB file size limit
                        uploadedFiles.push(file);  // Add to uploaded files array
                        const reader = new FileReader();
                        reader.onload = function (e) {
                            const imagePreviewElement = document.createElement('div');
                            imagePreviewElement.classList.add('relative');

                            const img = document.createElement('img');
                            img.src = e.target.result;
                            img.classList.add('w-32', 'h-32', 'object-cover', 'rounded-lg');

                            const removeButton = document.createElement('button');
                            removeButton.innerText = '×';
                            removeButton.classList.add('absolute', 'top-0', 'right-0', 'bg-red-500', 'text-white', 'rounded-full', 'w-6', 'h-6', 'flex', 'items-center', 'justify-center');
                            removeButton.addEventListener('click', () => {
                                imagePreviewElement.remove();  // Remove preview
                                uploadedFiles = uploadedFiles.filter(f => f !== file);  // Remove file from array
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

       </script>
<script>
        // JavaScript to toggle the mobile menu
        document.getElementById('menu-btn').addEventListener('click', function () {
            const mobileMenu = document.getElementById('mobile-menu');
            mobileMenu.classList.toggle('hidden');
        });
    </script>
    <script>
        var swiper = new Swiper('.swiper-container', {
            loop: true,
            slidesPerView: 1,  // Only show one image at a time
            centeredSlides: true,
            autoplay: {
                delay: 2000,
                disableOnInteraction: false,
            },
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
        });

        const gallerySwiperElement = document.querySelector('.gallery-swiper');
        if (gallerySwiperElement && gallerySwiperElement.querySelectorAll('.swiper-slide').length > 1) {
            new Swiper(gallerySwiperElement, {
                slidesPerView: 1.1,
                spaceBetween: 16,
                watchOverflow: true,
                navigation: {
                    nextEl: '.gallery-next',
                    prevEl: '.gallery-prev',
                },
                pagination: {
                    el: '.gallery-pagination',
                    type: 'fraction',
                },
                breakpoints: {
                    640: {
                        slidesPerView: 2,
                        spaceBetween: 20,
                    },
                    1024: {
                        slidesPerView: 3,
                        spaceBetween: 24,
                    },
                },
            });
        }
    </script>

</body>

</html>
