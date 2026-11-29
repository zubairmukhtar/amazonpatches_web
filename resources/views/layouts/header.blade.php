<div class="bg-gray-100 text-gray-600 text-xs lg:text-md py-2">
    <div class="container mx-auto flex flex-col md:flex-row justify-between items-center px-4">
        <div class="flex flex-wrap justify-center md:justify-start space-x-2 md:space-x-4 text-center">

            <a href="#" class="hover:text-gray-900"><i class="fas fa-phone-alt"></i> Tel: {{ getSettings('contact_number') }}</a>
            <a href="#" class="hover:text-gray-900"><i class="fas fa-envelope"></i> Email: {{ getSettings('site_email') }}</a>
            <span>|</span>
            <span>100% Quality Guarantee | Free Shipping and Design Service</span>
        </div>
        <div class="mt-2 md:mt-0">
            <a href="#" class="getQuoteBtn text-blue-600 hover:underline">Get Quote</a>
        </div>
    </div>
</div>

<!-- Navigation Bar -->
<nav class="bg-black text-white py-4 px-4 md:px-8">
    <div class="container mx-auto flex justify-between items-center">
        <!-- Logo -->
        <a href="#">
            <img src="{{ asset('images/placeholder.svg') }}" alt="Placeholder image" class="h-10 md:h-12">
        </a>

        <!-- Hamburger Menu Button for Mobile -->
        <div class="md:hidden">
            <button id="menu-btn" class="text-white focus:outline-none">
                <i class="fas fa-bars text-2xl"></i>
            </button>
        </div>

        <div class="hidden md:flex space-x-8 items-center text-sm lg:text-md">
            @foreach(webMenu() as $nav)
                <div class="relative group">
                    <a href="{{ $nav->route ? route($nav->route) : '#' }}" class="hover:text-orange-500 font-medium">{{ $nav->name }}</a>
                    @if($nav->subMenu->isNotEmpty())
                        <div class="absolute hidden group-hover:block bg-white text-gray-800 py-4 px-6 rounded shadow-lg top-full left-0 w-96 z-10">
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <h2 class="font-bold mb-2">Patches</h2>
                                    <ul class="space-y-2">
                                        @foreach($nav->subMenu->where('type','patch') as $subNav)
                                            <li>
                                                <a href="{{ route('product.detail',  $subNav->seo_tags) }}" class="hover:text-gray-500">
                                                    {{ $subNav->name }}
                                                </a>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                                <div>
                                    <h2 class="font-bold mb-2">Other Products</h2>
                                    <ul class="space-y-2">
                                        @foreach($nav->subMenu->where('type','other') as $subNav)
                                            <li>
                                                <a href="{{ route('product.detail',  $subNav->seo_tags) }}" class="hover:text-gray-500">
                                                    {{ $subNav->name }}
                                                </a>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>

        <!-- Right Section: Sign-in and CTA -->
        <div class="hidden md:flex space-x-4 lg:space-x-6 items-center text-sm lg:text-md">
          
           @if(auth()->check())
                <div class="relative">
                    <!-- User Button -->
                   <button class="flex items-center justify-center w-12 h-12 bg-yellow-500 text-white rounded-full shadow-md hover:bg-red-600 focus:outline-none" id="dropdownButton">
                        <span class="text-white font-bold">{{ substr(auth()->user()->first_name, 0, 1) }}</span>
                        <span class="text-white">{{ substr(auth()->user()->first_name, 1) }}</span>
                    </button>
                                
                    <!-- Dropdown Menu -->
                    <div id="dropdownMenu" class="absolute right-0 mt-2 w-48 bg-white border rounded-lg shadow-lg hidden">
                        <a href="{{ route('user.profile') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">Profile</a>
                        <a href="{{ route('change.password') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">change Password</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full text-left px-4 py-2 text-red-500 hover:bg-gray-100">Log Out</button>
                        </form>
                    </div>
                </div>
            @else
                 <button type="button" id="signInBtn" aria-haspopup="dialog" aria-controls="signInModal" aria-expanded="false" class="flex items-center space-x-2 hover:text-gray-400">
                <i class="fas fa-user"></i>
                <span>Sign in</span>
            </button>
            @endif

            <a href="#" class="getQuoteBtn bg-red-600 hover:bg-red-700 text-white py-2 px-4 rounded-md">
                Get Started
            </a>
        </div>
    </div>

   <!-- Mobile Menu -->
<div id="mobile-menu" class="hidden md:hidden bg-gray-800 text-white py-4 px-4 space-y-3">
    {{-- <a href="#" class="block hover:text-orange-500">Home</a> --}}
    @foreach(webMenu() as $nav)
        <div class="menu-item">
            <a href="#" class="block hover:text-orange-500">{{ $nav->name }}</a>
            @if($nav->subMenu->isNotEmpty())
                <div class="submenu bg-gray-700 mt-2 p-4 rounded space-y-2">
                    @foreach($nav->subMenu as $subNav)
                        <a href="{{ route('product', ['id' => $subNav->id]) }}" class="block hover:text-gray-300">
                            {{ $subNav->name }}
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    @endforeach
    
    @if(auth()->user())
    <a href="#" class="block hover:text-orange-500">Log Out</a>
    @else
        <a href="#" class="block hover:text-orange-500">Sign In</a>
    @endif
</div>

</nav>
<script>
    document.getElementById('dropdownButton').addEventListener('click', function() {
        document.getElementById('dropdownMenu').classList.toggle('hidden');
    });

    document.addEventListener('click', function(event) {
        let dropdown = document.getElementById('dropdownMenu');
        let button = document.getElementById('dropdownButton');
        if (!dropdown.contains(event.target) && !button.contains(event.target)) {
            dropdown.classList.add('hidden');
        }
    });
</script>
