<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\UserAddress;

class LoginController extends Controller
{
    public function login(Request $request)
    {
        // Validate the request data
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Check if the user is active
        $user = User::where('email', $request->email)->first();

        if (is_null($user)) {
            // User is inactive
            return redirect()->back()->withErrors(['email' => 'Your are not registered!.']);
        }

        if ($user->status == 0) {
            // User is inactive
            return redirect()->back()->withErrors(['email' => 'Your account is inactive. Please contact support.']);
        }

        // Attempt to authenticate the user
        if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            // Authentication successful
            return redirect()->route('orders'); // or any route you want to redirect to
        }

        // Authentication failed
        return redirect()->back()->withErrors(['email' => 'The provided credentials do not match our records.']);
    }
    
    public function logout(Request $request)
    {
        Auth::logout(); // Logs out the user
    
        $request->session()->invalidate(); // Invalidates the session
        $request->session()->regenerateToken(); // Regenerates the CSRF token
    
        return redirect()->route('home')->with('success', 'You are Successfully Logged Out!');
    }

    public function accountSetting()
    {
        return view('customer.account-setting');
    }

    public function updateUserProfile(Request $request)
    {
        $user = auth()->user();
        $user->first_name = $request->first_name;
        $user->last_name = $request->last_name;
        $user->gender = $request->gender;
        $user->save();

        return redirect()->back()->with('success', 'Profile is successfully updated.');
    }

    public function changePassord(){

        return view('customer.change_password');
    }

    public function updatePassword(Request $request)
    {
        $user = auth()->user();
        $user->password = bcrypt($request->new_password);
        $user->without_hash_password = $request->new_password;
        $user->save();

        // Redirect with success message
        return redirect()->back()->with('success', 'Password is successfully updated.');
    }

    public function userProfile(){
        return view('customer.user-profile');
    }

    public function userAddress(){
        
        $data = [
                'user_address' => UserAddress::where('user_id',auth()->user()->id)->first(),
            ];
        
        return view('customer.address',$data);
    }
    
    public function userUpdateAddress(Request $request)
    {
            
            $request->validate([
                'first_name' => 'required|string|max:255',
                'last_name' => 'required|string|max:255',
                'address_one' => 'required|string|max:500',
                'address_two' => 'nullable|string|max:500',
                'country' => 'required|string|max:100',
                'state' => 'required|string|max:100',
                'city' => 'required|string|max:100',
                'zip' => 'required|string|max:20',
                'phone' => 'required|string|max:20',
            ]);
    
           UserAddress::where('user_id',auth()->user()->id)->delete();
    
           UserAddress::updateOrCreate(
            
            ['user_id' => auth()->user()->id], 
         
            [
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'address_one' => $request->address_one,
                'address_two' => $request->address_two,
                'country' => $request->country,
                'state' => $request->state,
                'city' => $request->city,
                'zip' => $request->zip,
                'phone' => $request->phone,
            ]
        );
    
        // Redirect with success message
        return redirect()->back()->with('success', 'Address has been successfully updated.');
    }
    
    

    
}
