<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Srmklive\PayPal\Services\PayPal as PayPalClient;

class PayPalController extends Controller
{

    public function createTransaction(){


        return view('successful');
    }

    public function processTransaction(Request $request)
    {
        // Save the order in the database
        $order = Order::create([
            'full_name' => $request->full_name,
            'email' => $request->email,
            'contact_number' => $request->contact_number,
            'quantity' => $request->quantity,
            'shipping_address' => $request->shipping_address,
            'price' => $request->price,
            'status' => 'PENDING',
        ]);

        Session::put('order_id',$order->id);
        Session::put('price',$order->price);

        // Proceed with PayPal
        $provider = new PayPalClient;
        $provider->setApiCredentials(config('paypal'));
        $paypalToken = $provider->getAccessToken();

        $response = $provider->createOrder([
            "intent" => "CAPTURE",
            "application_context" => [
                "return_url" => route('successTransaction', ['order_id' => $order->id]),
                "cancel_url" => route('cancelTransaction', ['order_id' => $order->id]),
            ],
            "purchase_units" => [
                0 => [
                    "amount" => [
                        "currency_code" => "USD",
                        "value" => $request->price,
                    ]
                ]
            ]
        ]);

        if (isset($response['id']) && $response['id'] != null) {
            // Save PayPal order ID
            $order->update(['paypal_order_id' => $response['id']]);

            foreach ($response['links'] as $links) {
                if ($links['rel'] == 'approve') {
                    return redirect()->away($links['href']);
                }
            }
        } else {
            return redirect()
                ->route('createTransaction')
                ->with('error', $response['message'] ?? 'Something went wrong.');
        }
    }

    public function successTransaction(Request $request)
    {
        $provider = new PayPalClient;
        $provider->setApiCredentials(config('paypal'));
        $provider->getAccessToken();

        $response = $provider->capturePaymentOrder($request['token']);

        if (isset($response['status']) && $response['status'] == 'COMPLETED') {
            // Update order status
            $order = Order::find($request->order_id);
            $order->update(['status' => 'PAID']);

            return redirect()
                ->route('createTransaction')
                ->with('success', 'Transaction complete.');
        } else {
            return redirect()
                ->route('createTransaction')
                ->with('error', $response['message'] ?? 'Something went wrong.');
        }
    }

    public function cancelTransaction(Request $request)
    {
        // Update order status to CANCELLED
        $order = Order::find($request->order_id);
        if ($order) {
            $order->update(['status' => 'CANCELLED']);
        }

        return redirect()
            ->route('createTransaction')
            ->with('error', 'You have canceled the transaction.');
    }
}
