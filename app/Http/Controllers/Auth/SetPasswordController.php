<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class SetPasswordController extends Controller
{
    public function showSetPasswordForm(Request $request)
    {
       
       
        //echo "now()".now();
        $user = User::where('email', $request->email)
                    ->where('email_verification_token', $request->token)->firstOrFail();
                    //->where('token_expires_at', '>=', now())
                   
        // echo "<pre>";
        // print_r($user);
        // die();
        return view('auth.set-password', compact('user'));
    }

    public function setPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'token' => 'required',
            'password' => 'required|confirmed|min:8',
        ]);

        $user = User::where('email', $request->email)
                    ->where('email_verification_token', $request->token)->firstOrFail();
                   // ->where('token_expires_at', '>=', now())
                    

        $user->password = Hash::make($request->password);
        $user->email_verification_token = null;
        $user->token_expires_at = null;
        $user->email_verified_at = now();
        $user->save();

        auth()->login($user);

        return redirect()->route('dashboard')->with('success', 'Password set successfully!');
    }
}
