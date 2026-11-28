 <!-- Left Sidebar -->
 <div class="w-full md:w-1/6 bg-white shadow-md p-6">
    <h2 class="text-lg font-semibold mb-6">My Orders</h2>
    <nav>
        <ul class="space-y-4">
            <li>
                <a href="{{route('orders')}}" class="text-gray-700 hover:text-orange-600 flex items-center text-orange-500 border-b-2 border-orange-500">
                    <i class="fas fa-heart mr-3"></i>Orders
                </a>
            </li>
            {{-- <li>
                <a href="#" class="text-gray-700 hover:text-orange-600 flex items-center ">
                    <i class="fas fa-heart mr-3"></i>My Favorite
                </a>
            </li> --}}
            {{-- <li>
                <a href="#" class="text-gray-700 hover:text-orange-600 flex items-center">
                    <i class="fas fa-tag mr-3"></i>Coupons & Vouchers
                </a>
            </li> --}}
        </ul>
        <h3 class="mt-8 mb-4 text-md font-semibold">Personal Information</h3>
        <ul class="space-y-4">
            <li>
                <a href="{{route('user.profile')}}" class="text-gray-700 hover:text-orange-600 flex items-center">
                    <i class="fas fa-user mr-3"></i>Profile
                </a>
            </li>
            <li>
                <a href="{{route('user.address')}}" class="text-gray-700 hover:text-orange-600 flex items-center">
                    <i class="fas fa-map-marker-alt mr-3"></i>Address
                </a>
            </li>
            {{-- <li>
                <a href="#" class="text-gray-700 hover:text-orange-600 flex items-center">
                    <i class="fas fa-bell mr-3"></i>Subscribe Service
                </a>
            </li> --}}
        </ul>
    </nav>
</div>
