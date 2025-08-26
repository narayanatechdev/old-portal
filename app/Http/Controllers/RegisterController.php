<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Mail\AbstractSubmissionMail;
use App\Mail\RegisterMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Mews\Captcha\Captcha;
use App\Models\Country;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{

    public function showRegistrationForm()
    {
        $countries = Country::all();

        return view('auth.register', compact('countries'));
    }

    // protected function create(array $data)
    // {
    //     return User::create([
    //         'registration_type' =>"Academia",
    //         'submit_abstract' =>"1",
    //         'title' => $data['title'],
    //         'first_name' => $data['first_name'],
    //         'middle_name' => "",
    //         'last_name' => $data['last_name'],
    //         'gender' => $data['gender'],
    //         'date_of_birth' => $data['date_of_birth'],
    //         'affiliation' => $data['affiliation'],
    //         'email' => $data['email'],
    //         'country_id' => $data['country_id'],
    //         'email_verification_token' => Str::random(60),
    //     ]);
    // }

    // public function register(Request $request)
    // {
    //     $request->validate([
    //         'title' => 'required|string',
    //         'first_name' => 'required|string|max:255',
    //         'middle_name' => 'nullable|string|max:255',
    //         'last_name' => 'required|string|max:255',
    //         'gender' => 'required|string',
    //         'date_of_birth' => 'required|date',
    //         'affiliation' => 'required|string|max:255',
    //         'email' => 'required|string|email|max:255',
    //         'country_id' => 'required|exists:countries,id',
    //         'captcha_answer' => 'required|numeric',
    //         'accept_policy' => 'required|accepted'
    //     ]);

    //     $firstNum = $request->input('first_num');
    //     $secondNum = $request->input('second_num');
    //     $answer = $request->input('captcha_answer');

    //      // Check if the captcha answer is correct
    //      if ($answer != ($firstNum + $secondNum)) {
    //         return redirect()->back()->withInput()->withErrors(['captcha_answer' => 'Incorrect captcha answer.']);
    //     }

    //     $user = $this->create($request->all());
    //     // $countries = Country::all();
    //     // return view('auth.register', compact('countries'));
    //     if ($user) {
    //         //Mail::to($user->email)->send(new AbstractSubmissionMail($user));
    //         $subject="Instead of delegates portal write this, IAAM Submission & Registration System";
    //         $bccEmails = [env('MAIL_BCC','iaamsweden20@gmail.com')];
    //         $fromEmail=env("MAIL_FROM_EMAIL","support@iaamonline.org");
    //         $fromName=env("MAIL_FROM_NAME","Welcome to the IAAM Conference Registration and Abstract Submission System");
    //         $emailBannerUrl = "https://register.iaamonline.org/img/emailHeaderBanner/letterheademail.jpg";
    //         $footername="IAAM Conference Registration and Abstract Submission System";
    //         $eventname="Support Team";
    //         $footerlink="";
    //         Mail::to($user->email)->send(new RegisterMail($user,$subject,$bccEmails,$fromEmail,$fromName,$emailBannerUrl,$eventname,$footername,$footerlink));
    //     }
    //     return redirect()->route('register')->with('success', 'Thank you for registering with the IAAM Conference Registration and Abstract Submission System. Please check your inbox for the next steps to complete your conference registration.');
    // }

    protected function create(array $data)
    {
        return User::create([
            'registration_type' => "Academia",
            'submit_abstract' => "1",
            'title' => $data['title'],
            'first_name' => $data['first_name'],
            'middle_name' => $data['middle_name'] ?? "", // Handle null value for middle_name
            'last_name' => $data['last_name'],
            'gender' => $data['gender'],
            'date_of_birth' => $data['date_of_birth'],
            'affiliation' => $data['affiliation'],
            'email' => $data['email'],
            'country_id' => $data['country_id'],
            'country_code'=>$data['country_code'],
            'work_phone'=>$data['work_phone'],
            'email_verification_token' => Str::random(60), // Generate token on creation
        ]);
    }

    public function register(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'first_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'last_name' => 'required|string|max:255',
            'gender' => 'required|string',
            'date_of_birth' => 'required|date',
            'affiliation' => 'required|string|max:255',
            'email' => 'required|string|email|max:255',
            'country_id' => 'required|exists:countries,id',
            'country_code'=>'required',
            'work_phone'=>'required',
            // 'captcha' => 'required|captcha',
            'accept_policy' => 'required|accepted',
            'terms' => 'required|accepted'
        ]);   

        // Add email confirmation code before update or create user

        // Check if user exists by email
        $user = User::where('email', $request->input('email'))->first();
        $tokenExpiryTime = now()->subHours(48);  // Calculate 48 hours ago
        
        $isNewUser = false;
    
        if ($user) {
            if (!$user->hasRole('admin')) {
                $user->assignRole('user');
            }
            // Check if the token has expired
            if ($user->updated_at < $tokenExpiryTime) {
                // Update the token if expired
                $user->update([
                    'email_verification_token' => Str::random(64),
                    'country_code'=>$request->input('country_code'),
                    'work_phone'=>$request->input('work_phone'),
                    'updated_at' => now(),
                ]);
                
                // Log token refresh
                activity()
                    ->performedOn($user)
                    ->withProperties([
                        'reason' => 'token_expired',
                        'country_id' => $request->input('country_id'),
                        'affiliation' => $request->input('affiliation')
                    ])
                    ->log('User verification token refreshed');
            } else {
                $user->update([
                    'email_verification_token' => Str::random(64),
                    'country_code'=>$request->input('country_code'),
                    'work_phone'=>$request->input('work_phone'),
                    'token_expires_at' => now()->addHours(48),
                    'updated_at' => now(),
                ]);
                
                // Log regular token update
                activity()
                    ->performedOn($user)
                    ->withProperties([
                        'country_id' => $request->input('country_id'),
                        'affiliation' => $request->input('affiliation')
                    ])
                    ->log('User verification token updated');
            }
        } else {
            // Create a new user if not exists
            $request->merge([
                'token_expires_at' => now()->addHours(48),
            ]);
            // echo "<pre>";
            // print_r($request->all());
            // die();
            $user = $this->create($request->all());
            $user->assignRole('user');
            $isNewUser = true;
            
            // Log new user creation
            activity()
                ->performedOn($user)
                ->withProperties([
                    'title' => $request->input('title'),
                    'first_name' => $request->input('first_name'),
                    'last_name' => $request->input('last_name'),
                    'country_id' => $request->input('country_id'),
                    'affiliation' => $request->input('affiliation'),
                    'registration_method' => 'web_form'
                ])
                ->log('New user registered');
        }
    
        // Send email for both new and existing users
        if ($user) {
            $subject = "Welcome to the IAAM Conference Registration and Abstract Submission System";
            $bccEmails = [env('MAIL_BCC', 'iaamsweden20@gmail.com')];
            $fromEmail = env("MAIL_FROM_EMAIL", "support@iaamonline.org");
            $fromName = env("MAIL_FROM_NAME", "IAAM Submission & Registration System");
            $emailBannerUrl = "https://register.iaamonline.org/img/emailHeaderBanner/letterheademail.jpg";
            $footername = "IAAM Conference Registration and Abstract Submission System";
            $eventname = "Support Team";
            $footerlink = "";
    
            Mail::to($user->email)->send(new RegisterMail(
                $user,
                $subject,
                $bccEmails,
                $fromEmail,
                $fromName,
                $emailBannerUrl,
                $eventname,
                $footername,
                $footerlink
            ));

            if (!$user->hasRole('admin')) {
                $user->assignRole('user');
            }
            
            // Log email sent
            activity()
                ->performedOn($user)
                ->withProperties([
                    'email_type' => 'registration_welcome',
                    'user_type' => $isNewUser ? 'new' : 'existing',
                    'subject' => $subject
                ])
                ->log('Registration welcome email sent');
        }
    
        return redirect()->route('register')->with('success', 'Thank you for registering with the IAAM Conference Registration and Abstract Submission System. Please check your inbox for the next steps to complete your conference registration.');
    }

}