@extends('layouts.master')
@section('header')
    @parent
@endsection

@section('content')
    <!-- Main container -->
    <div class="flex flex-col md:flex-row w-full">
        {{-- Sidebar --}}
        @include('customer.layouts.left_sidebar')
        {{-- Main Content --}}
        <div class="tab-content w-full md:w-3/4" id="all-orders">
            <h3 class="text-lg font-semibold m-4">Order Detail </h3>
            <table class="w-full border-collapse border border-gray-300">
                <thead class="bg-gray-200">
                    <tr>
                        <th class="border border-gray-300 px-4 py-2 text-left">Order No</th>
                        <th class="border border-gray-300 px-4 py-2 text-left">Order Name</th>
                        <th class="border border-gray-300 px-4 py-2 text-left">Quantity</th>
                        <th class="border border-gray-300 px-4 py-2 text-left">Width</th>
                        <th class="border border-gray-300 px-4 py-2 text-left">Height</th>
                        <th class="border border-gray-300 px-4 py-2 text-left">Instruction</th>
                        <th class="border border-gray-300 px-4 py-2 text-left">Files</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($patchSendToClient as $order)
                        <tr>
                            <td class="border border-gray-300 px-4 py-2"># AP_{{ $order->order_id }}</td>
                            <td class="border border-gray-300 px-4 py-2">{{ $order->patches_name }}</td>
                            <td class="border border-gray-300 px-4 py-2">{{ $order->quantity }}</td>
                            <td class="border border-gray-300 px-4 py-2">{{ $order->width }}</td>
                            <td class="border border-gray-300 px-4 py-2">{{ $order->height }}</td>
                            <td class="border border-gray-300 px-4 py-2">{{ $order->instruction }}</td>
                            <td class="border border-gray-300 px-4 py-2">
                                <a href="{{ route('download.patch', ['id' => $order->id]) }}" class="btn btn-warning">
                                    <i class="fa fa-download"></i>
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            {{-- Pagination (if needed) --}}
            {{-- {{ $allOrders->links() }} --}}
        </div>
    </div>
@endsection
