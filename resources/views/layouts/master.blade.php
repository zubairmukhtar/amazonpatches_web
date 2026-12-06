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
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>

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
        .page-loader {
            position: fixed;
            inset: 0;
            z-index: 9999;
            display: grid;
            place-items: center;
            background: rgba(255, 255, 255, 0.97);
            opacity: 1;
            visibility: visible;
            transition: opacity 450ms cubic-bezier(0.22, 1, 0.36, 1), visibility 450ms ease;
        }
        .page-loader.is-hidden {
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
        }
        .page-loader--skeleton {
            position: absolute;
            inset: 0 0 auto;
            display: block;
            min-height: 100vh;
            overflow: visible;
            background: #fff;
        }
        .page-skeleton {
            min-height: 100vh;
        }
        .page-skeleton__header {
            padding: 0 24px;
            border-bottom: 1px solid #f3f4f6;
        }
        .page-skeleton__header-inner,
        .page-skeleton__container {
            width: 100%;
            max-width: 1152px;
            margin: 0 auto;
        }
        .page-skeleton__header-inner {
            display: flex;
            height: 76px;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
        }
        .page-skeleton__nav {
            display: flex;
            align-items: center;
            gap: 24px;
        }
        .page-skeleton__section {
            padding: 48px 24px;
        }
        .page-skeleton__section--muted {
            background: #f9fafb;
        }
        .page-skeleton__intro {
            padding-top: 56px;
            padding-bottom: 40px;
        }
        .page-skeleton__title {
            width: min(320px, 70%);
            height: 30px;
            margin: 0 auto 28px;
        }
        .page-skeleton__grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 24px;
        }
        .page-skeleton__card {
            display: grid;
            min-height: 220px;
            align-content: start;
            gap: 14px;
            padding: 20px;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            background: #fff;
        }
        .page-skeleton__columns {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            align-items: center;
            gap: 32px;
        }
        .page-skeleton__copy {
            display: grid;
            gap: 14px;
        }
        .page-skeleton__panel {
            min-height: 220px;
            border-radius: 12px;
        }
        .home-skeleton {
            width: 100%;
            min-height: 100vh;
        }
        .home-skeleton__header,
        .home-skeleton__benefits,
        .home-skeleton__content {
            padding-right: 24px;
            padding-left: 24px;
        }
        .home-skeleton__header-inner,
        .home-skeleton__benefits-inner,
        .home-skeleton__content-inner {
            width: 100%;
            max-width: 1152px;
            margin: 0 auto;
        }
        .home-skeleton__header-inner {
            display: flex;
            height: 76px;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
        }
        .home-skeleton__nav {
            display: flex;
            align-items: center;
            gap: 24px;
        }
        .home-skeleton__benefits {
            background: #f3f4f6;
        }
        .home-skeleton__benefits-inner {
            display: grid;
            min-height: 40px;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            align-items: center;
            gap: 16px;
        }
        .home-skeleton__hero {
            display: grid;
            min-height: 390px;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            align-items: center;
            gap: 48px;
            padding-top: 40px;
            padding-bottom: 40px;
            background: #111827;
        }
        .home-skeleton__hero-copy {
            display: grid;
            gap: 16px;
        }
        .home-skeleton__hero-image {
            min-height: 290px;
            border-radius: 12px;
            background: #374151;
        }
        .home-skeleton__content {
            padding-top: 56px;
            padding-bottom: 56px;
        }
        .home-skeleton__content--muted {
            background: #f9fafb;
        }
        .home-skeleton__title {
            width: min(320px, 70%);
            height: 30px;
            margin: 0 auto 32px;
        }
        .home-skeleton__grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 24px;
        }
        .home-skeleton__card {
            display: grid;
            min-height: 220px;
            align-content: start;
            gap: 14px;
            padding: 20px;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            background: #fff;
        }
        .home-skeleton__steps {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 24px;
        }
        .home-skeleton__step {
            display: grid;
            justify-items: center;
            gap: 14px;
        }
        .home-skeleton__icon {
            width: 96px;
            height: 96px;
            border-radius: 50%;
        }
        .home-skeleton__about {
            display: grid;
            grid-template-columns: 1fr 1fr;
            align-items: center;
            gap: 32px;
        }
        .home-skeleton__copy {
            display: grid;
            gap: 14px;
        }
        .home-skeleton__faq {
            display: grid;
            gap: 12px;
            max-width: 760px;
            margin: 0 auto;
        }
        .home-skeleton__faq-row {
            height: 60px;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            background: #fff;
        }
        .skeleton-block {
            display: block;
            height: 16px;
            border-radius: 6px;
            background: linear-gradient(90deg, #e5e7eb 0%, #f3f4f6 50%, #e5e7eb 100%);
            background-size: 200% 100%;
            animation: skeleton-shimmer 1.8s ease-in-out infinite;
        }
        .home-skeleton__hero .skeleton-block {
            background: linear-gradient(90deg, #374151 0%, #4b5563 50%, #374151 100%);
            background-size: 200% 100%;
        }
        .skeleton-block--short {
            width: 38%;
        }
        .skeleton-block--medium {
            width: 68%;
        }
        .skeleton-block--long {
            width: 100%;
        }
        .skeleton-block--heading {
            height: 34px;
        }
        .skeleton-block--button {
            width: 128px;
            height: 42px;
            margin-top: 8px;
            border-radius: 8px;
            background: linear-gradient(90deg, #b91c1c 0%, #dc2626 50%, #b91c1c 100%) !important;
            background-size: 200% 100% !important;
        }
        .scroll-skeleton {
            position: relative;
            isolation: isolate;
        }
        .scroll-skeleton::before,
        .scroll-skeleton::after {
            position: absolute;
            inset: 0;
            z-index: 20;
            pointer-events: none;
            content: "";
            transition: opacity 450ms cubic-bezier(0.22, 1, 0.36, 1);
        }
        .scroll-skeleton::before {
            background-color: #f9fafb;
            background-image:
                linear-gradient(90deg, #e5e7eb 0%, #f3f4f6 50%, #e5e7eb 100%),
                linear-gradient(90deg, #e5e7eb 0%, #f3f4f6 50%, #e5e7eb 100%),
                linear-gradient(90deg, #e5e7eb 0%, #f3f4f6 50%, #e5e7eb 100%),
                linear-gradient(90deg, #f3f4f6 0%, #e5e7eb 50%, #f3f4f6 100%);
            background-repeat: no-repeat;
            background-size: 32% 26px, 72% 14px, 54% 14px, 88% 110px;
            background-position: center 28px, center 74px, center 98px, center calc(100% - 24px);
        }
        .scroll-skeleton::after {
            background: linear-gradient(105deg, transparent 35%, rgb(255 255 255 / 55%) 50%, transparent 65%);
            background-size: 200% 100%;
            animation: skeleton-shimmer 1.8s ease-in-out infinite;
        }
        .scroll-skeleton.is-revealed::before,
        .scroll-skeleton.is-revealed::after {
            opacity: 0;
        }
        @keyframes skeleton-shimmer {
            from { background-position: 100% 0; }
            to { background-position: -100% 0; }
        }
        @media (max-width: 767px) {
            .page-skeleton__header,
            .page-skeleton__section {
                padding-right: 16px;
                padding-left: 16px;
            }
            .page-skeleton__nav {
                display: none;
            }
            .page-skeleton__grid {
                grid-template-columns: 1fr;
            }
            .page-skeleton__card:nth-child(n + 2) {
                display: none;
            }
            .page-skeleton__columns {
                grid-template-columns: 1fr;
                gap: 24px;
            }
            .home-skeleton__header,
            .home-skeleton__benefits,
            .home-skeleton__content {
                padding-right: 16px;
                padding-left: 16px;
            }
            .home-skeleton__nav {
                display: none;
            }
            .home-skeleton__benefits-inner {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                padding-top: 10px;
                padding-bottom: 10px;
            }
            .home-skeleton__hero,
            .home-skeleton__about {
                grid-template-columns: 1fr;
                gap: 28px;
            }
            .home-skeleton__hero-image {
                min-height: 210px;
            }
            .home-skeleton__grid {
                grid-template-columns: 1fr;
            }
            .home-skeleton__card:nth-child(n + 2) {
                display: none;
            }
            .home-skeleton__steps {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                row-gap: 28px;
            }
            .home-skeleton__icon {
                width: 72px;
                height: 72px;
            }
        }
        @media (prefers-reduced-motion: reduce) {
            .page-loader {
                transition: none;
            }
            .skeleton-block {
                animation: none;
            }
            .scroll-skeleton::after {
                animation: none;
            }
            .scroll-skeleton.is-revealed::before,
            .scroll-skeleton.is-revealed::after {
                transition: none;
            }
        }
    </style>
</head>

<body class="font-sans bg-white">
    <div id="page-loader" class="page-loader page-loader--skeleton"
        role="status" aria-live="polite" aria-label="Loading your experience">
        @if (request()->routeIs('home'))
            <div class="home-skeleton" aria-hidden="true">
                <div class="home-skeleton__header">
                    <div class="home-skeleton__header-inner">
                        <span class="skeleton-block" style="width: 150px"></span>
                        <div class="home-skeleton__nav">
                            <span class="skeleton-block" style="width: 58px"></span>
                            <span class="skeleton-block" style="width: 72px"></span>
                            <span class="skeleton-block" style="width: 64px"></span>
                            <span class="skeleton-block" style="width: 105px"></span>
                        </div>
                        <span class="skeleton-block" style="width: 112px; height: 40px"></span>
                    </div>
                </div>
                <div class="home-skeleton__benefits">
                    <div class="home-skeleton__benefits-inner">
                        <span class="skeleton-block skeleton-block--medium"></span>
                        <span class="skeleton-block skeleton-block--medium"></span>
                        <span class="skeleton-block skeleton-block--medium"></span>
                        <span class="skeleton-block skeleton-block--medium"></span>
                    </div>
                </div>
                <div class="home-skeleton__content home-skeleton__hero">
                    <div class="home-skeleton__content-inner home-skeleton__hero-copy">
                        <span class="skeleton-block skeleton-block--heading skeleton-block--long"></span>
                        <span class="skeleton-block skeleton-block--long"></span>
                        <span class="skeleton-block skeleton-block--medium"></span>
                        <span class="skeleton-block skeleton-block--button"></span>
                    </div>
                    <div class="home-skeleton__hero-image"></div>
                </div>
                <div class="home-skeleton__content home-skeleton__content--muted">
                    <div class="home-skeleton__content-inner">
                        <div class="skeleton-block home-skeleton__title"></div>
                        <div class="home-skeleton__grid">
                            <div class="home-skeleton__card">
                                <span class="skeleton-block skeleton-block--long" style="height: 112px"></span>
                                <span class="skeleton-block skeleton-block--medium"></span>
                                <span class="skeleton-block skeleton-block--short"></span>
                            </div>
                            <div class="home-skeleton__card">
                                <span class="skeleton-block skeleton-block--long" style="height: 112px"></span>
                                <span class="skeleton-block skeleton-block--medium"></span>
                                <span class="skeleton-block skeleton-block--short"></span>
                            </div>
                            <div class="home-skeleton__card">
                                <span class="skeleton-block skeleton-block--long" style="height: 112px"></span>
                                <span class="skeleton-block skeleton-block--medium"></span>
                                <span class="skeleton-block skeleton-block--short"></span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="home-skeleton__content">
                    <div class="home-skeleton__content-inner">
                        <div class="skeleton-block home-skeleton__title"></div>
                        <div class="home-skeleton__steps">
                            @for ($step = 0; $step < 4; $step++)
                                <div class="home-skeleton__step">
                                    <span class="skeleton-block home-skeleton__icon"></span>
                                    <span class="skeleton-block skeleton-block--medium"></span>
                                    <span class="skeleton-block skeleton-block--long"></span>
                                </div>
                            @endfor
                        </div>
                    </div>
                </div>
                <div class="home-skeleton__content home-skeleton__content--muted">
                    <div class="home-skeleton__content-inner home-skeleton__about">
                        <div class="home-skeleton__copy">
                            <span class="skeleton-block skeleton-block--heading skeleton-block--medium"></span>
                            <span class="skeleton-block skeleton-block--long"></span>
                            <span class="skeleton-block skeleton-block--long"></span>
                            <span class="skeleton-block skeleton-block--medium"></span>
                        </div>
                        <span class="skeleton-block skeleton-block--long" style="height: 220px"></span>
                    </div>
                </div>
                <div class="home-skeleton__content">
                    <div class="home-skeleton__content-inner">
                        <div class="skeleton-block home-skeleton__title"></div>
                        <div class="home-skeleton__faq">
                            <div class="home-skeleton__faq-row"></div>
                            <div class="home-skeleton__faq-row"></div>
                            <div class="home-skeleton__faq-row"></div>
                        </div>
                    </div>
                </div>
                <div class="home-skeleton__content home-skeleton__content--muted">
                    <div class="home-skeleton__content-inner">
                        <div class="skeleton-block home-skeleton__title"></div>
                        <div class="home-skeleton__grid">
                            <span class="skeleton-block skeleton-block--long" style="height: 240px"></span>
                            <span class="skeleton-block skeleton-block--long" style="height: 240px"></span>
                            <span class="skeleton-block skeleton-block--long" style="height: 240px"></span>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="page-skeleton" aria-hidden="true">
                <div class="page-skeleton__header">
                    <div class="page-skeleton__header-inner">
                        <span class="skeleton-block" style="width: 150px"></span>
                        <div class="page-skeleton__nav">
                            <span class="skeleton-block" style="width: 58px"></span>
                            <span class="skeleton-block" style="width: 72px"></span>
                            <span class="skeleton-block" style="width: 64px"></span>
                            <span class="skeleton-block" style="width: 105px"></span>
                        </div>
                        <span class="skeleton-block" style="width: 112px; height: 40px"></span>
                    </div>
                </div>
                <section class="page-skeleton__section page-skeleton__intro">
                    <div class="page-skeleton__container">
                        <span class="skeleton-block skeleton-block--heading page-skeleton__title"></span>
                        <div class="page-skeleton__copy" style="max-width: 720px; margin: 0 auto">
                            <span class="skeleton-block skeleton-block--long"></span>
                            <span class="skeleton-block skeleton-block--medium" style="margin: 0 auto"></span>
                        </div>
                    </div>
                </section>
                <section class="page-skeleton__section page-skeleton__section--muted">
                    <div class="page-skeleton__container">
                        <span class="skeleton-block page-skeleton__title"></span>
                        <div class="page-skeleton__grid">
                            <div class="page-skeleton__card">
                                <span class="skeleton-block skeleton-block--long" style="height: 112px"></span>
                                <span class="skeleton-block skeleton-block--medium"></span>
                                <span class="skeleton-block skeleton-block--short"></span>
                            </div>
                            <div class="page-skeleton__card">
                                <span class="skeleton-block skeleton-block--long" style="height: 112px"></span>
                                <span class="skeleton-block skeleton-block--medium"></span>
                                <span class="skeleton-block skeleton-block--short"></span>
                            </div>
                            <div class="page-skeleton__card">
                                <span class="skeleton-block skeleton-block--long" style="height: 112px"></span>
                                <span class="skeleton-block skeleton-block--medium"></span>
                                <span class="skeleton-block skeleton-block--short"></span>
                            </div>
                        </div>
                    </div>
                </section>
                <section class="page-skeleton__section">
                    <div class="page-skeleton__container page-skeleton__columns">
                        <div class="page-skeleton__copy">
                            <span class="skeleton-block skeleton-block--heading skeleton-block--medium"></span>
                            <span class="skeleton-block skeleton-block--long"></span>
                            <span class="skeleton-block skeleton-block--long"></span>
                            <span class="skeleton-block skeleton-block--medium"></span>
                        </div>
                        <span class="skeleton-block skeleton-block--long page-skeleton__panel"></span>
                    </div>
                </section>
            </div>
        @endif
    </div>
    @section('header')
        @include('layouts.header')
    @show
    @yield('top-styles')
    <!-- ============================================================== -->
    <!-- Start right Content here -->
    <!-- ============================================================== -->

    <main id="page-content">
        @yield('content')
    </main>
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
    const scrollContentBlocks = document.querySelectorAll(
        '#page-content section, #page-content > div.flex.flex-col'
    );

    if ('IntersectionObserver' in window) {
        const scrollRevealObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-revealed');
                    observer.unobserve(entry.target);
                }
            });
        }, { rootMargin: '0px 0px -8% 0px' });

        scrollContentBlocks.forEach(block => {
            block.classList.add('scroll-skeleton');
            scrollRevealObserver.observe(block);
        });
    }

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
