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
            <!-- Top Navigation (Tabs) -->
            <div class="flex flex-wrap justify-between items-center border-b pb-3 mb-8 space-y-2 md:space-y-0">
                <button class="tab-btn bg-red-600 text-white px-4 py-2 rounded-md" data-target="all-orders">All
                    Orders</button>
                <button class="tab-btn px-4 py-2 text-gray-600 hover:bg-back-100 rounded-md"
                    data-target="awaiting-payment">Awaiting Payment</button>
                <button class="tab-btn px-4 py-2 text-gray-600 hover:bg-back-100 rounded-md" data-target="paid">Paid</button>
                <button class="tab-btn px-4 py-2 text-gray-600 hover:bg-back-100 rounded-md"
                    data-target="refunded">Refunded</button>
                <button class="tab-btn px-4 py-2 text-gray-600 hover:bg-back-100 rounded-md" data-target="pay-later">Pay
                    Later</button>
            </div>

            <!-- Tab Contents -->

            <!-- All Orders -->
            <div class="tab-content" id="all-orders">
                <h3 class="text-lg font-semibold mb-4">All Orders</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full border-collapse">
                        <thead class="bg-gray-200">
                            <tr>
                                <th class="border border-gray-300 px-4 py-2 text-left">Order No</th>
                                <th class="border border-gray-300 px-4 py-2 text-left">Order Name</th>
                                <th class="border border-gray-300 px-4 py-2 text-left">Order Type</th>
                                <th class="border border-gray-300 px-4 py-2 text-left">Quantity</th>
                                <th class="border border-gray-300 px-4 py-2 text-left">Order Price</th>
                                <th class="border border-gray-300 px-4 py-2 text-left">Status</th>
                                <th class="border border-gray-300 px-4 py-2 text-left">Payment Status</th>

                                <th class="border border-gray-300 px-4 py-2 text-left">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($allOrders) > 0)
                                @foreach ($allOrders as $order)
                                    <tr>
                                        <td class="border border-gray-300 px-4 py-2"># {{ 'AP_ ' . $order->id }}</td>
                                        <td class="border border-gray-300 px-4 py-2">{{ $order->name }}</td>
                                        <td class="border border-gray-300 px-4 py-2">{{ $order->embroidered }}</td>
                                        <td class="border border-gray-300 px-4 py-2">{{ $order->quantity }}</td>
                                        <td class="border border-gray-300 px-4 py-2">$ {{ $order->order_price }}</td>
                                        <td class="border border-gray-300 px-4 py-2">
                                            @if ($order->status == 'completed')
                                                <span class="bg-green-500 text-white px-2 py-1 rounded">Completed</span>
                                            @elseif ($order->status == 'pending')
                                                <span class="bg-yellow-500 text-white px-2 py-1 rounded">Pending</span>
                                            @elseif ($order->status == 'in_progress')
                                                <span class="bg-blue-500 text-white px-2 py-1 rounded">In Progress</span>
                                            @elseif ($order->status == 'canceled')
                                                <span class="bg-red-500 text-white px-2 py-1 rounded">Canceled</span>
                                            @else
                                                <span class="bg-gray-500 text-white px-2 py-1 rounded">Unknown</span>
                                            @endif
                                        </td>
                                        <td class="border border-gray-300 px-4 py-2">
                                            <span
                                                class="bg-red-500 text-white px-2 py-1 rounded">{{ $order->payment_status }}</span>
                                        </td>
                                        <td class="border border-gray-300 px-4 py-2">
                                            <a href="{{ route('order.show', $order->id) }}"
                                                class="text-blue-500 hover:underline">
                                                <i class="fa fa-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="7" class="border border-gray-300 px-4 py-2 text-center">
                                        No orders found.
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">
                    {{ $allOrders->links() }}
                </div>
            </div>

            <!-- Awaiting Payment -->
            <div class="tab-content hidden" id="awaiting-payment">
                <h3 class="text-lg font-semibold mb-4">Awaiting Payment Orders</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full border-collapse">
                        <thead class="bg-gray-200">
                            <tr>
                                <th class="border border-gray-300 px-4 py-2 text-left">Order No</th>
                                <th class="border border-gray-300 px-4 py-2 text-left">Order Name</th>
                                <th class="border border-gray-300 px-4 py-2 text-left">Order Type</th>
                                <th class="border border-gray-300 px-4 py-2 text-left">Quantity</th>
                                <th class="border border-gray-300 px-4 py-2 text-left">Order Price</th>
                                <th class="border border-gray-300 px-4 py-2 text-left">Status</th>
                                <th class="border border-gray-300 px-4 py-2 text-left">Payment Status</th>

                                <th class="border border-gray-300 px-4 py-2 text-left">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($awaitingPaymentOrders) > 0)
                                @foreach ($awaitingPaymentOrders as $order)
                                    <tr>
                                        <td class="border border-gray-300 px-4 py-2"># {{ 'AP_ ' . $order->id }}</td>
                                        <td class="border border-gray-300 px-4 py-2">{{ $order->name }}</td>
                                        <td class="border border-gray-300 px-4 py-2">{{ $order->embroidered }}</td>
                                        <td class="border border-gray-300 px-4 py-2">{{ $order->quantity }}</td>
                                        <td class="border border-gray-300 px-4 py-2">$ {{ $order->order_price }}</td>
                                        <td class="border border-gray-300 px-4 py-2">
                                            @if ($order->status == 'completed')
                                                <span class="bg-green-500 text-white px-2 py-1 rounded">Completed</span>
                                            @elseif ($order->status == 'pending')
                                                <span class="bg-yellow-500 text-white px-2 py-1 rounded">Pending</span>
                                            @elseif ($order->status == 'in_progress')
                                                <span class="bg-blue-500 text-white px-2 py-1 rounded">In Progress</span>
                                            @elseif ($order->status == 'canceled')
                                                <span class="bg-red-500 text-white px-2 py-1 rounded">Canceled</span>
                                            @else
                                                <span class="bg-gray-500 text-white px-2 py-1 rounded">Unknown</span>
                                            @endif
                                        </td>
                                        <td class="border border-gray-300 px-4 py-2">
                                            <span
                                                class="bg-red-500 text-white px-2 py-1 rounded">{{ $order->payment_status }}</span>
                                        </td>
                                        <td class="border border-gray-300 px-4 py-2">
                                            <a href="{{ route('order.show', $order->id) }}"
                                                class="text-blue-500 hover:underline">
                                                <i class="fa fa-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="7" class="border border-gray-300 px-4 py-2 text-center">
                                        No orders found.
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">
                    {{ $awaitingPaymentOrders->links() }}
                </div>
            </div>

            <!-- Paid -->
            <div class="tab-content hidden" id="paid">
                <h3 class="text-lg font-semibold mb-4">Paid Orders</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full border-collapse">
                        <thead class="bg-gray-200">
                            <tr>
                                <th class="border border-gray-300 px-4 py-2 text-left">Order No</th>
                                <th class="border border-gray-300 px-4 py-2 text-left">Order Name</th>
                                <th class="border border-gray-300 px-4 py-2 text-left">Order Type</th>
                                <th class="border border-gray-300 px-4 py-2 text-left">Quantity</th>
                                <th class="border border-gray-300 px-4 py-2 text-left">Order Price</th>
                                <th class="border border-gray-300 px-4 py-2 text-left">Status</th>
                                <th class="border border-gray-300 px-4 py-2 text-left">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($paidOrders) > 0)
                                @foreach ($paidOrders as $order)
                                    <tr>
                                        <td class="border border-gray-300 px-4 py-2"># {{ 'AP_ ' . $order->id }}</td>
                                        <td class="border border-gray-300 px-4 py-2">{{ $order->name }}</td>
                                        <td class="border border-gray-300 px-4 py-2">{{ $order->embroidered }}</td>
                                        <td class="border border-gray-300 px-4 py-2">{{ $order->quantity }}</td>
                                        <td class="border border-gray-300 px-4 py-2">$ {{ $order->order_price }}</td>
                                        <td class="border border-gray-300 px-4 py-2">
                                            @if ($order->status == 'completed')
                                                <span class="bg-green-500 text-white px-2 py-1 rounded">Completed</span>
                                            @elseif ($order->status == 'pending')
                                                <span class="bg-yellow-500 text-white px-2 py-1 rounded">Pending</span>
                                            @elseif ($order->status == 'in_progress')
                                                <span class="bg-blue-500 text-white px-2 py-1 rounded">In Progress</span>
                                            @elseif ($order->status == 'canceled')
                                                <span class="bg-red-500 text-white px-2 py-1 rounded">Canceled</span>
                                            @else
                                                <span class="bg-gray-500 text-white px-2 py-1 rounded">Unknown</span>
                                            @endif
                                        </td>
                                        <td class="border border-gray-300 px-4 py-2">
                                            <span
                                                class="bg-green-500 text-white px-2 py-1 rounded">{{ $order->payment_status }}</span>
                                        </td>
                                        <td class="border border-gray-300 px-4 py-2">
                                            <a href="{{ route('order.show', $order->id) }}"
                                                class="text-blue-500 hover:underline">
                                                <i class="fa fa-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="7" class="border border-gray-300 px-4 py-2 text-center">
                                        No orders found.
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">
                    {{ $paidOrders->links() }}
                </div>
            </div>
            <!-- Refunded -->
            <div class="tab-content hidden" id="refunded">
                <h3 class="text-lg font-semibold mb-4">Refunded Orders</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full border-collapse">
                        <thead class="bg-gray-200">
                            <tr>
                                <th class="border border-gray-300 px-4 py-2 text-left">Order No</th>
                                <th class="border border-gray-300 px-4 py-2 text-left">Order Name</th>
                                <th class="border border-gray-300 px-4 py-2 text-left">Order Type</th>
                                <th class="border border-gray-300 px-4 py-2 text-left">Quantity</th>
                                <th class="border border-gray-300 px-4 py-2 text-left">Order Price</th>
                                <th class="border border-gray-300 px-4 py-2 text-left">Status</th>
                                <th class="border border-gray-300 px-4 py-2 text-left">Payment Status</th>
                                <th class="border border-gray-300 px-4 py-2 text-left">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($refundedOrders) > 0)
                                @foreach ($refundedOrders as $order)
                                    <tr>
                                        <td class="border border-gray-300 px-4 py-2"># {{ 'AP_ ' . $order->id }}</td>
                                        <td class="border border-gray-300 px-4 py-2">{{ $order->name }}</td>
                                        <td class="border border-gray-300 px-4 py-2">{{ $order->embroidered }}</td>
                                        <td class="border border-gray-300 px-4 py-2">{{ $order->quantity }}</td>
                                        <td class="border border-gray-300 px-4 py-2">$ {{ $order->order_price }}</td>
                                        <td class="border border-gray-300 px-4 py-2">
                                            @if ($order->status == 'completed')
                                                <span class="bg-green-500 text-white px-2 py-1 rounded">Completed</span>
                                            @elseif ($order->status == 'pending')
                                                <span class="bg-yellow-500 text-white px-2 py-1 rounded">Pending</span>
                                            @elseif ($order->status == 'in_progress')
                                                <span class="bg-blue-500 text-white px-2 py-1 rounded">In Progress</span>
                                            @elseif ($order->status == 'canceled')
                                                <span class="bg-red-500 text-white px-2 py-1 rounded">Canceled</span>
                                            @else
                                                <span class="bg-gray-500 text-white px-2 py-1 rounded">Unknown</span>
                                            @endif
                                        </td>
                                        <td class="border border-gray-300 px-4 py-2">
                                            <span
                                                class="bg-red-500 text-white px-2 py-1 rounded">{{ $order->payment_status }}</span>
                                        </td>
                                        <td class="border border-gray-300 px-4 py-2">
                                            <a href="{{ route('order.show', $order->id) }}"
                                                class="text-blue-500 hover:underline">
                                                <i class="fa fa-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="7" class="border border-gray-300 px-4 py-2 text-center">
                                        No orders found.
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">
                    {{ $refundedOrders->links() }}
                </div>
            </div>
            <!-- Pay Later -->
            <div class="tab-content hidden" id="pay-later">
                <h3 class="text-lg font-semibold mb-4">Pay Later Orders</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full border-collapse">
                        <thead class="bg-gray-200">
                            <tr>
                                <th class="border border-gray-300 px-4 py-2 text-left">Order No</th>
                                <th class="border border-gray-300 px-4 py-2 text-left">Order Name</th>
                                <th class="border border-gray-300 px-4 py-2 text-left">Order Type</th>
                                <th class="border border-gray-300 px-4 py-2 text-left">Quantity</th>
                                <th class="border border-gray-300 px-4 py-2 text-left">Order Price</th>
                                <th class="border border-gray-300 px-4 py-2 text-left">Status</th>
                                <th class="border border-gray-300 px-4 py-2 text-left">Payment Status</th>

                                <th class="border border-gray-300 px-4 py-2 text-left">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (count($payLaterOrders) > 0)
                                @foreach ($payLaterOrders as $order)
                                    <tr>
                                        <td class="border border-gray-300 px-4 py-2"># {{ 'AP_ ' . $order->id }}</td>
                                        <td class="border border-gray-300 px-4 py-2">{{ $order->name }}</td>
                                        <td class="border border-gray-300 px-4 py-2">{{ $order->embroidered }}</td>
                                        <td class="border border-gray-300 px-4 py-2">{{ $order->quantity }}</td>
                                        <td class="border border-gray-300 px-4 py-2">$ {{ $order->order_price }}</td>
                                        <td class="border border-gray-300 px-4 py-2">
                                            <span class="bg-orange-500 text-white px-2 py-1 rounded">Pay Later</span>
                                        </td>
                                        <td class="border border-gray-300 px-4 py-2">
                                            <a href="{{ route('order.show', $order->id) }}"
                                                class="text-blue-500 hover:underline">
                                                <i class="fa fa-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="7" class="border border-gray-300 px-4 py-2 text-center">
                                        No orders found.
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">
                    {{ $payLaterOrders->links() }}
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript for Tabs -->
    <script>
        const tabButtons = document.querySelectorAll('.tab-btn');
        const tabContents = document.querySelectorAll('.tab-content');
        tabButtons.forEach(button => {
            button.addEventListener('click', () => {
                tabButtons.forEach(btn => btn.classList.remove('bg-red-600', 'text-white'));
                tabContents.forEach(content => content.classList.add('hidden'));
                button.classList.add('bg-red-600', 'text-white');
                document.getElementById(button.getAttribute('data-target')).classList.remove('hidden');
            });
        });
    </script>
@endsection
