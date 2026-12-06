<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\PatchOrders;
use Illuminate\Support\Str;
use App\Models\PatchesQuote;
use Illuminate\Http\Request;
use App\Mail\OrderConfirmation;
use App\Models\PatchSendToClient;
use App\Models\PatchSendToDetail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Http;
use Log;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        // Filter and group orders based on payment_status
        $allOrders = PatchOrders::orderBy('created_at', 'desc')->paginate(10);
        $awaitingPaymentOrders = PatchOrders::where('payment_status', 'unpaid')->orderBy('created_at', 'desc')->paginate(10);
        $paidOrders = PatchOrders::where('payment_status', 'paid')->orderBy('created_at', 'desc')->paginate(10);
        $payLaterOrders = PatchOrders::where('payment_status', 'pay_later')->orderBy('created_at', 'desc')->paginate(10);
        $refundedOrders = PatchOrders::where('payment_status', 'refunded')->orderBy('created_at', 'desc')->paginate(10);

        // Pass grouped orders to the view
        return view('customer.orders', compact('allOrders', 'awaitingPaymentOrders', 'paidOrders', 'payLaterOrders', 'refundedOrders'));
    }

  
      public function patchesOrderStore(Request $request)
      {
        $request->validate([
            'g-recaptcha-response' => 'required',
        ]);

        $verification = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
            'secret' => config('recaptcha.secret_key'),
            'response' => $request->input('g-recaptcha-response'),
            'remoteip' => $request->ip(),
        ]);

        if (!$verification->ok() || !$verification->json('success')) {
            return back()
                ->withInput()
                ->withErrors(['g-recaptcha-response' => 'Please complete the reCAPTCHA verification and try again.']);
        }

        // Process Images
        $imagePaths = [];
        if ($request->hasFile('image')) {
            foreach ($request->file('image') as $image) {
                $path = $image->store('patches_orders', 'public'); 
                $imagePaths[] = $path;
            }
        }
    
        // Split name into first and last name
        $fullName = $request->input('name');
        $nameParts = explode(' ', $fullName, 2);
        $firstName = $nameParts[0];
        $lastName = $nameParts[1] ?? '';
    
        // Generate a random password
        $randomPassword = Str::random(8);
    
        // Check if user already exists
        $user = User::where('email', $request->input('email'))->first();
        if (!$user) {
            $user = User::create([
                'first_name' => $firstName,
                'last_name' => $lastName,
                'email' => $request->input('email'),
                'phone' => $request->input('phone'),
                'address' => $request->input('address'),
                'password' => bcrypt($randomPassword),
            ]);
        }
    
        // Prepare data for PatchOrders or PatchesQuote
        $data = [
            'width' => $request->input('width'),
            'height' => $request->input('height'),
            'embroidered' => $request->input('embroidered'),
            'quantity' => $request->input('quantity'),
            'user_id' => $user->id,
            'name' => $fullName,
            'instruction' => $request->input('instruction') ?? '',
            'budget' => $request->input('budget'),
            'image' => json_encode($imagePaths),
        ];
    
        if ($request->orderType === "Patches Order") {
            PatchOrders::create($data);
        } elseif ($request->orderType === "Get a Quote") {
            PatchesQuote::create($data);
        }
    
        // Redirect to success page
        return redirect()->route('home')->with('success', 'Order is successfully placed.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $patchSendToClient = PatchSendToClient::with('patchSendToDetail')->where('order_id', $id)->get();
        return view('customer.order_detail', compact('patchSendToClient'));
    }

    public function download($id)
    {
        $patchSendToDetails = PatchSendToDetail::where('patches_send_to_client_id', $id)->get();

        if ($patchSendToDetails->isEmpty()) {
            return response()->json(['error' => 'No patches found for this ID'], 404);
        }

        // Define folder and zip file name
        $fileName = "patches_$id.zip";
        $zipFilePath = storage_path("app/$fileName");

        // Create a new ZipArchive instance
        $zip = new \ZipArchive;

        if ($zip->open($zipFilePath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) === TRUE) {
            // Get the base URL from environment configuration
            $url = env('MEDIA_FETCH_URL');

            foreach ($patchSendToDetails as $patchDetail) {
                $filePath = $url . '/' . $patchDetail->file;
                $relativeNameInZipFile = basename($filePath);

                // Check if the file exists before adding it to the zip
                $fileContents = @file_get_contents($filePath);
                if ($fileContents !== false) {
                    $tempPath = sys_get_temp_dir() . '/' . $relativeNameInZipFile;
                    file_put_contents($tempPath, $fileContents);
                    $zip->addFile($tempPath, $relativeNameInZipFile);
                } else {
                    // Log missing files
                    \Log::warning("File does not exist or cannot be fetched: $filePath");
                }
            }

            // Close the zip archive
            $zip->close();
        } else {
            return response()->json(['error' => 'Failed to create zip file'], 500);
        }

        // Return the zip file as a download response and clean up temp files
        return response()->download($zipFilePath)->deleteFileAfterSend(true);
    }
}
