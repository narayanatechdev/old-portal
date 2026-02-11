<?php
// app/Http/Controllers/RegistrationController.php

namespace App\Http\Controllers;

use App\Models\AbstractSubmission;
use App\Mail\AbstractSubmissionMail;
use App\Mail\SendInvoiceMail;
use App\Mail\SendReceiptMail;
use App\Models\Country;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Event;
use Illuminate\Support\Facades\Mail;
use App\Models\Registration;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use App\Models\Mode;
use App\Models\Status;
use App\Models\TopicCongress;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use League\Csv\Writer;
use Illuminate\Support\Arr;
use Symfony\Component\HttpFoundation\StreamedResponse;

class RegistrationController extends Controller
{
    public function store(Request $request)
    {
        // Validate the request data
        $request->validate([
            'event_id' => 'required|integer|exists:events,id',
            'accept_policy_registration' => 'accepted',
            // 'captcha_answer_reg' => 'required|integer',
        ]);

        // Validate CAPTCHA
        // $expectedAnswer = $request->first_num_reg + $request->second_num_reg;
        // if ($request->captcha_answer_reg != $expectedAnswer) {
        //     return back()->withErrors(['captcha_answer_reg' => 'Incorrect CAPTCHA answer.']);
        // }

        $first_num = $request->input('first_num');
        $second_num = $request->input('second_num');
        $captcha_answer = $request->input('captcha_answer');

        // if ($captcha_answer != ($first_num + $second_num)) {
        //     return back()->withErrors(['captcha_answer' => 'Incorrect CAPTCHA answer. Please try again.'])->withInput();
        // }

        // Handle file uploads
        $request->status = 1;
        // Create abstract submission
        $request->registernumber = "";
        // $latestSubmission = AbstractSubmission::orderBy('id', 'DESC')->first();
        $latestSubmission = AbstractSubmission::where('event_id', $request->event_id)->orderBy('id', 'DESC')->first();
        $events = Event::where('id', $request->event_id)->first();
        if (empty($latestSubmission)) {
            $request->registernumber = env('ABSTRACT_START_NUMBER', $events->startNumber);
        } else {
            $string = $latestSubmission->registernumber;
            $totalString = strlen($string);
            $num = $totalString - 3;

            $rest = substr($string, -4, $num);
            $newNumber = $rest + 1;
            $request->registernumber = env('ABSTRACT_NEXT_NUMBER', 'AMC-A') . $newNumber;
        }
        $user = User::where('email_verification_token', $request->token)->firstOrFail();

        $submission = AbstractSubmission::create([
            'registernumber' => $request->registernumber,
            'user_id' => $user->id,
            'event_id' => $request->event_id,
            'topic_congress_id' => "0",
            'theme_id' => "0",
            'mode_id' => "0",
            'abstract_title' => "Registration without Abstract Submission",
            'webpage' => "",
            'abstract_file' => "",
            'biography_file' => "",
            'status_id' => $request->status,
        ]);


        if ($submission) {
            $eventname = $events->name;
            $subject = "Registration Confirmation - " . $eventname;
            $bccEmails = [env('MAIL_BCC', 'iaamsweden20@gmail.com')];
            $fromEmail = env("MAIL_FROM_EMAIL", "support@iaamonline.org");
            $fromName = env("MAIL_FROM_NAME", "IAAM Delegates Portal");
            $registerurl = $events->url;
            $paper_title = $request->abstract_title;
            $registernumber = $request->registernumber;
            //$emailBannerUrl = env('APP_URL')."/img/emailHeaderBanner/".$events->emailbannerurl;
            //$emailBannerUrl=storage_path('app/public/'.$events->emailbannerurl);
            $emailBannerUrl = "https://register.iaamonline.org/storage/" . $events->emailbannerurl;
            //$imagePath = storage_path('app/public/invitationBanner/invitation_banner.jpg');
            $footername = "Program Manager";
            $footerlink = $events->url;
            Mail::to($user->email)->send(new AbstractSubmissionMail($user, $subject, $bccEmails, $fromEmail, $fromName, $registerurl, $emailBannerUrl, $eventname, $paper_title, $registernumber, $footername, $footerlink));
            Registration::create([
                'registernumber' => $request->registernumber,
                'user_id' => $user->id,
                'event_id' => $request->event_id,
                'abstract_submission_id' => $submission['id']
            ]);
            return redirect()->route('abstract.thankyou', [
                'registernumber' => $request->registernumber,
                'event_id' => $request->event_id
            ])->with('success', 'Registration Successfully');
        }
    }

    public function create($id)
    {
        $events = Event::where('status', 1)->get();
        $registrations = Registration::where('abstract_submission_id', $id)->first();

        if ($registrations->currency_type == "") {
            $registrations->currency_type = 'EUR';
        }

        if ($registrations->reg_price == "" && $registrations->total_price == "") {
            $registrations->reg_price = '950';
        }

        if ($registrations->accommodation_price == "" && $registrations->total_price == "") {
            $registrations->accommodation_price = '750';
        }

        if ($registrations->dinner_price == "" && $registrations->dinner_price == "") {
            $registrations->dinner_price = '150';
        }

        if ($registrations->tour_price == "" && $registrations->tour_price == "") {
            $registrations->tour_price = '150';
        }
        $countries = Country::all();
        return view('registrations.create', compact('events', 'registrations','countries'));
    }

    public function save(Request $request)
    {
        $validatedData = $request->validate([
            'reg_name' => 'required|string|max:255',
            'reg_price' => 'required|numeric',
            'accommodations_type' => 'nullable|string|max:255',
            'accommodation_price' => 'nullable|numeric',
            'dinner_price' => 'nullable|numeric',
            'tour_price' => 'nullable|numeric',
            'mode_payment_price' => 'required|numeric',
            'discount' => 'nullable|numeric',
            'total_price' => 'required|numeric',
            'currency_type' => 'required|string',
        ]);
        $registration = Registration::findOrFail($request->id);
        $registration->reg_name = $request->reg_name;
        $registration->reg_price = $request->reg_price;
        $registration->fellow_price = $request->fellow_price;
        $registration->kit_price = $request->kit_price;
        $registration->membership_price = $request->membership_price;
        $registration->accommodations_type = $request->accommodations_type;
        $registration->accommodation_price = $request->accommodation_price;
        $registration->dinner_price = $request->dinner_price;
        $registration->tour_price = $request->tour_price;
        $registration->mode_payment_price = $request->mode_payment_price;
        $registration->discount = $request->discount;
        $registration->total_price = $request->total_price;
        $registration->currency_type = $request->currency_type;
        $registration->sub_total = $request->sub_total;
        $dateAfterFiveDays = Carbon::now()->addDays(14)->format('Y-m-d');
        $registration->duedate = $dateAfterFiveDays;
        $registration->save();
        return redirect()->route('abstracts.index')->with('success', 'The Registration has been created successfully.');
    }

    public function generateInvoice($id,Request $request)
    {
        //$registration = Registration::findOrFail($id);
        $registration = Registration::where('id', $id)->first();
        if ($request->methodcall === 'admin') {
            $registration = Registration::where('abstract_submission_id',$id)->first();
        }

        set_time_limit(120); // Increase execution 
        Log::info('PDF generation Invoice started.');

        //$abstract = event::with(['event', 'user', 'topicCongress', 'theme', 'mode', 'status'])->findOrFail($registration->event_id);

        $events = Event::where('id', $registration->event_id)->first();

        $user = User::with(['Country'])->findOrFail($registration->user_id);
        
        $currentDate = Carbon::now()->format('d/m/Y');
        $dateAfterFiveDays = Carbon::now()->addDays(14)->format('d/m/Y');

        $invitationbanner = storage_path('app/public/' . $events->invitationbanner);
        $pdf = Pdf::loadView('pdf.registration', compact('currentDate', 'invitationbanner', 'user', 'registration', 'dateAfterFiveDays','events'))->setPaper('a4');

        // Specify the filename
        $fileName = 'Invoice_' . $registration->registernumber . '.pdf';
        $filePath = 'pdf/invoice/' . $fileName;
        Storage::put($filePath, $pdf->output());

        Log::info('PDF generation Invoice saved successfully.');

        if ($request->type === 'view') {
         return response($pdf->output(), 200)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'inline; filename="'.$fileName.'"');
        }
        return $pdf->download($fileName);
    }

    public function sendinvoice($id)
    {
        $abstract = AbstractSubmission::with(['event', 'user', 'topicCongress', 'theme', 'mode', 'status'])->findOrFail($id);
        $subject = "Invoice for payment: " . $abstract->event->name;
        if ($abstract->event->invoice_type === 1) {
            $editor_content = '<p style="text-align: justify;font-family: arial;font-size: 12px;">Thank you for your registration in ' . $abstract->event->name . '. Please find the attached invoice against your bookings. Kindly make your payments within due date. Your congress registration will be confirmed after receiving the payment.</p>
            <P style="text-align: justify;font-family: arial;font-size: 12px;"><strong>Payment Instructions:?</strong></p>
            <p style="text-align: justify;font-family: arial;font-size: 12px;">To make the payment, please click the link <a href="https://pays.vbrigroup.com/"  target="_blank">https://pays.vbrigroup.com/</a> and fill in all the required details. If you have a PayPal account, then proceed with “PayPal Check” to pay; if you <strong>don’t have a PayPal account, please proceed with the “Debit or Credit Card” option for the online payment.</strong></p> 
            <p style="text-align: justify;font-family: arial;font-size: 12px;">NB: Please note that the price in your invoice may be modified after the due date.</p>
            <p style="text-align: justify;font-family: arial;font-size: 12px;">Please feel free to contact us if you need any assistance. We look forward to welcoming you to the Congress.</p>';
        } else {
            $editor_content = '<p style="text-align: justify;font-family: arial;font-size: 12px;">Thank you for your registration in ' . $abstract->event->name . '. Please find the attached invoice against your bookings. Kindly make your payments within due date. Your congress registration will be confirmed after receiving the payment.</p>
            <P style="text-align: justify;font-family: arial;font-size: 12px;"><strong>Payment Instructions:?</strong></p>
            <p style="text-align: justify;font-family: arial;font-size: 12px;">To make the payment, please click the link <a href="https://gateway.iaamonline.org/"  target="_blank">https://gateway.iaamonline.org/</a> and fill in all the required details. If you have a PayPal account, then proceed with “PayPal Check” to pay; if you <strong>don’t have a PayPal account, please proceed with the “Debit or Credit Card” option for the online payment.</strong></p> 
            <p style="text-align: justify;font-family: arial;font-size: 12px;">NB: Please note that the price in your invoice may be modified after the due date.</p>
            <p style="text-align: justify;font-family: arial;font-size: 12px;">Please feel free to contact us if you need any assistance. We look forward to welcoming you to the Congress.</p>';
        }
        // // Return the view with the status data
        return view('registrations.sendinvoice', compact('id', 'subject', 'editor_content'));
    }



    public function generateReceipt($id)
    {
        //$registration = Registration::findOrFail($id);
        $registration = Registration::where('abstract_submission_id', $id)->first();

        set_time_limit(120); // Increase execution 
        Log::info('PDF generation Receipt started.');
        $abstract = AbstractSubmission::with(['event', 'user', 'topicCongress', 'theme', 'mode', 'status'])->findOrFail($id);
        $user = User::with(['Country'])->findOrFail($abstract->user_id);
        $currentDate = Carbon::now()->format('d/m/Y');
        $dateAfterFiveDays = Carbon::now()->addDays(14)->format('d/m/Y');

        $invitationbanner = storage_path('app/public/' . $abstract->event->invitationbanner);
        $pdf = Pdf::loadView('pdf.receipt', compact('abstract', 'currentDate', 'invitationbanner', 'user', 'registration', 'dateAfterFiveDays'))->setPaper('a4');

        // Specify the filename
        $fileName = 'Receipt_' . $abstract->registernumber . '.pdf';
        $filePath = 'pdf/receipt/' . $fileName;
        Storage::put($filePath, $pdf->output());

        Log::info('PDF generation Receipt saved successfully.');

        return $pdf->download($fileName);
    }

    public function updateStatusInvoice(Request $request)
    {

        // Validate the incoming request
        $request->validate([
            'editor_content' => 'required|string',
        ]);

        $content = $request->input('editor_content');

        // Handle file upload
        $attachmentPath = null;

        $abstract = AbstractSubmission::findOrFail($request->id);

        $registration = Registration::where('abstract_submission_id', $request->id)->first();


        // Generate and store PDF if needed
        if ($request->send_attachment) {
            $this->generateInvoice($request->id);
            $fileName = 'Invoice_' . $abstract->registernumber . '.pdf';
            $filePath = storage_path('app/pdf/invoice/' . $fileName);
            $attachmentPath = $filePath;
        }

        $registration->sendinvoice = 1;
        $dateAfterFiveDays = Carbon::now()->addDays(14)->format('Y-m-d');
        $registration->duedate = $dateAfterFiveDays;
        $registration->sendinvoicedate = now(); // Set current date and time as statusdate
        $registration->save();

        // Send email if requested
        if ($request->send_email) {

            // Prepare the email data
            $events = Event::where('id', $abstract->event_id)->first();

            $eventname = $events->name;
            $user = User::where('id', $abstract->user_id)->firstOrFail();

            $subject = $request->subject;
            $bccEmails = [env('MAIL_BCC', 'iaamsweden20@gmail.com')];
            $fromEmail = env("MAIL_FROM_EMAIL", "support@iaamonline.org");
            $fromName = env("MAIL_FROM_NAME", "IAAM Delegates Portal");

            $registerurl = $events->url;
            $paper_title = $abstract->abstract_title;
            $registernumber = $abstract->registernumber;

            $emailBannerUrl = "https://register.iaamonline.org/storage/" . $events->emailbannerurl;

            $footername = "Program Manager";
            $footerlink = $events->url;


            $currentStatus = optional($abstract->status)->name ?? 'No status';

            try {
                Mail::to($user->email)->send(new SendInvoiceMail($user, $subject, $bccEmails, $fromEmail, $fromName, $registerurl, $emailBannerUrl, $eventname, $registernumber, $footername, $footerlink, $attachmentPath, $content, $currentStatus));
                return redirect()->route('abstracts.index')->with('success', 'The Send Invoice has been sent Sucessfully.');
            } catch (\Exception $e) {
                // Log the error
                \Log::error('Email sending failed: ' . $e->getMessage());

                // Optionally, display a user-friendly message
                return redirect()->back()->with('error', 'There was an issue sending the email. Please try again later.');
            }

            // Mail::to($user->email)->send(new AbstractSubmissionStatusMail($user, $subject, $bccEmails, $fromEmail, $fromName, $registerurl, $emailBannerUrl, $eventname, $paper_title, $registernumber, $footername, $footerlink,$attachmentPath));
        } else {
            return redirect()->route('abstracts.index')->with('success', 'The Send Invoice has been sent Sucessfully.');
        }
    }

    public function index(Request $request)
    {
        // Retrieve all events for the filter dropdown
        $events = Event::all();

        // Build the query for abstract submissions with relationships
        $Registration = Registration::with(['event', 'user']);

        // Apply the event filter if an event is selected
        if ($request->has('event_id') && $request->event_id != '') {
            $Registration->where('event_id', $request->event_id);
        }

        // Paginate the results, you can set the number of items per page
        $registrations = $Registration->paginate(10);

        // Return the view with events for filtering and paginated abstracts
        return view('registrations.index', compact('registrations', 'events'));
    }

    public function paymentStatus(Request $request)
    {
        // Find the registration record by ID
        $registration = Registration::find($request->id);

        if (!$registration) {
            return response()->json(['message' => 'Registration not found'], 404);
        }

        // Update the status based on the user selection
        if ($request->status == 'received' || $request->status == 'confirmed') {
            $registration->status = 1; // Confirmed/Payment Received
        } elseif ($request->status == 'canceled' || $request->status == 'cancelled') {
            $registration->status = 2; // Cancelled
            $registration->cancel_reason = $request->reason;  // Save the cancellation reason
        } elseif ($request->status == 'pending') {
            $registration->status = 0; // Pending
        }

        // Save the record to the database
        $registration->save();

        // Return a success response
        return response()->json(['message' => 'Status updated successfully']);
    }


    public function sendreceipt($id)
    {
        $abstract = AbstractSubmission::with(['event', 'user', 'topicCongress', 'theme', 'mode', 'status'])->findOrFail($id);
        $subject = "Receipt for payment: " . $abstract->event->name;
        if ($abstract->event->invoice_type === 1) {
            $editor_content = '<p style="text-align: justify;font-family: arial;font-size: 12px;">We are pleased to inform you that the payment against your bookings for ' . $abstract->event->name . ' has been received by us. Please find the attached copy of receipt for your payment. Please feel free to contact us if you need any assistance.</a></p>
                <p style="text-align: justify;font-family: arial;font-size: 12px;">We look forward to welcoming you in congress.</p>';
        } else {
            $editor_content = '<p style="text-align: justify;font-family: arial;font-size: 12px;">We are pleased to inform you that the payment against your bookings for ' . $abstract->event->name . ' has been received by us. Please find the attached copy of receipt for your payment. Please feel free to contact us if you need any assistance.</a></p>
            <p style="text-align: justify;font-family: arial;font-size: 12px;">We look forward to welcoming you in congress.</p>';
        }
        // // Return the view with the status data
        return view('registrations.sendreceipt', compact('id', 'subject', 'editor_content'));
    }


    public function updateStatusReceipt(Request $request)
    {

        // Validate the incoming request
        $request->validate([
            'editor_content' => 'required|string',
        ]);

        $content = $request->input('editor_content');

        // Handle file upload
        $attachmentPath = null;

        $abstract = AbstractSubmission::findOrFail($request->id);

        $registration = Registration::where('abstract_submission_id', $request->id)->first();


        // Generate and store PDF if needed
        if ($request->send_attachment) {
            $this->generateReceipt($request->id);
            $fileName = 'Receipt_' . $abstract->registernumber . '.pdf';
            $filePath = storage_path('app/pdf/receipt/' . $fileName);
            $attachmentPath = $filePath;
        }

        $registration->sendreceipt = 1;

        $registration->sendreceiptdate = now(); // Set current date and time as statusdate
        $registration->save();

        // Send email if requested
        if ($request->send_email) {

            // Prepare the email data
            $events = Event::where('id', $abstract->event_id)->first();

            $eventname = $events->name;
            $user = User::where('id', $abstract->user_id)->firstOrFail();

            $subject = $request->subject;
            $bccEmails = [env('MAIL_BCC', 'iaamsweden20@gmail.com')];
            $fromEmail = env("MAIL_FROM_EMAIL", "support@iaamonline.org");
            $fromName = env("MAIL_FROM_NAME", "IAAM Delegates Portal");

            $registerurl = $events->url;
            $paper_title = $abstract->abstract_title;
            $registernumber = $abstract->registernumber;

            $emailBannerUrl = "https://register.iaamonline.org/storage/" . $events->emailbannerurl;

            $footername = "Program Manager";
            $footerlink = $events->url;


            $currentStatus = optional($abstract->status)->name ?? 'No status';

            try {
                Mail::to($user->email)->send(new SendReceiptMail($user, $subject, $bccEmails, $fromEmail, $fromName, $registerurl, $emailBannerUrl, $eventname, $registernumber, $footername, $footerlink, $attachmentPath, $content, $currentStatus));
                return redirect()->route('abstracts.index')->with('success', 'The Send Receipt has been sent Sucessfully.');
            } catch (\Exception $e) {
                // Log the error
                \Log::error('Email sending failed: ' . $e->getMessage());

                // Optionally, display a user-friendly message
                return redirect()->back()->with('error', 'There was an issue sending the email. Please try again later.');
            }

            // Mail::to($user->email)->send(new AbstractSubmissionStatusMail($user, $subject, $bccEmails, $fromEmail, $fromName, $registerurl, $emailBannerUrl, $eventname, $paper_title, $registernumber, $footername, $footerlink,$attachmentPath));
        } else {
            return redirect()->route('abstracts.index')->with('success', 'The Send Receipt has been sent Sucessfully.');
        }
    }


    public function export(Request $request)
    {
        $abstracts = Registration::with(['event', 'user', 'user.country'])
            ->filter($request->all()) // Assuming you have a local scope or method to handle filtering
            ->get();
        // Create CSV writer instance
        $csv = Writer::createFromString('');

        // Insert headers into the CSV
        $csv->insertOne([
            'Event Name',
            'Registration ID',
            'User Name',
            'Email',
            'Affiliation',
            'Country',
            'Registration Name',
            'Accommodation Type',
            'Registration Date',
            'Registration Fee',
            'Send Invoice Date',
            'Payment Status',
            'Reason'
        ]);

        // Loop through each abstract to populate the CSV data
        foreach ($abstracts as $abstract) {
            $csv->insertOne([
                $abstract->event->name,
                $abstract->registernumber,
                "{$abstract->user->title} {$abstract->user->first_name} {$abstract->user->last_name}",
                $abstract->user->email,
                $abstract->user->affiliation,
                $abstract->user->country->name ?? 'N/A',
                $abstract->reg_name,
                $abstract->accommodations_type,
                $abstract->created_at ? $abstract->created_at->format('Y-m-d H:i:s') : 'N/A', // Null check for created_at
                $this->formatPrice($abstract->total_price, $abstract->currency_type),
                !empty($abstract->sendinvoicedate) ? Carbon::parse($abstract->sendinvoicedate)->format('Y-m-d') : 'N/A', // Use Carbon::parse
                $abstract->status == 1 ? 'Payment Received' : 'Payment Not Received', // Payment status logic
                $abstract->cancel_reason
            ]);
        }

        // Create streamed response for the CSV file download
        $response = new StreamedResponse(function () use ($csv) {
            echo $csv;
        });

        // Set response headers for CSV download
        $response->headers->set('Content-Type', 'text/csv');
        $response->headers->set('Content-Disposition', 'attachment; filename="registration.csv"');

        return $response;
    }

    // Helper function to format price based on currency type
    private function formatPrice($price, $currencyType)
    {
        switch ($currencyType) {
            case 'USD':
                return '$' . number_format($price, 2);
            case 'EUR':
                return '€' . number_format($price, 2);
            case 'GBP':
                return '£' . number_format($price, 2);
            default:
                return number_format($price, 2) . ' ' . $currencyType;
        }
    }

    public function updateDueDate(Request $request)
    {
        // Validate the incoming request
        $request->validate([
            'id' => 'required|integer|exists:registrations,id',
            'due_date' => 'required|date',
        ]);

        // Find the registration
        $registration = Registration::find($request->id);
        $registration->duedate = $request->due_date;
        $registration->reminder_count = 0;
        $registration->reminder_date = null;
        $registration->reminder_type = "";
        $registration->save();

        // Update reminder_logs status to 2 for the specific registration
        DB::table('reminder_logs')
            ->where('registration_id', $registration->id)
            ->update(['status' => 2]); // Set the status to 2

        return response()->json(['success' => 'Due date updated successfully.']);
    }

    public function congressRagistration()
    {
        $countries = Country::all();
        // $user = Auth::user();
        $user = User::where('id', auth()->id())->first();
        $events = Event::where('status', 1)->get();
        
        return view('registrations.user-index', compact('countries', 'user','events'));
    }

    public function congressRegistrationStore(Request $request)
    {
        
        $latestSubmission = AbstractSubmission::where('event_id', $request->event_id)->where('user_id', Auth::id())->orderBy('id', 'DESC')->first();
        $existingRegistration = Registration::where('event_id', $request->event_id)->where('user_id', Auth::id())->first();
        if ($existingRegistration && !$latestSubmission) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'type'    => 'already_registered',
                'message' => 'You have already registered for this event.',
                'registernumber' => $existingRegistration->registernumber,
                'redirect_url' => route('stripe.invoices') // Manage Invoice page
            ], 422);
        }
        DB::beginTransaction();
        try {
             /* ---------------------------------------------
           1. GENERATE REGISTER NUMBER
        ---------------------------------------------*/
       
        $event = Event::findOrFail($request->event_id);
        $request->registernumber="";

        // if (!$latestSubmission) {
        //     $registerNumber = env('ABSTRACT_START_NUMBER', $event->startNumber);
        // } else {
        //     $string = $latestSubmission->registernumber;
        //     preg_match('/(\d+)$/', $string, $matches);
        //     $next = isset($matches[1]) ? ((int)$matches[1] + 1) : 1;
        //     $registerNumber = env('ABSTRACT_NEXT_NUMBER', 'AMC-A') . $next;
        // }

        //$latestSubmission = AbstractSubmission::where('event_id', $request->event_id)->orderBy('id', 'DESC')->first();
        $request->status=1;
        $events = Event::where('id',$request->event_id)->first();
        if (empty($latestSubmission)) {
            $request->registernumber= env('ABSTRACT_START_NUMBER',$event->startNumber);
            $submission = AbstractSubmission::create([
                'registernumber' =>$request->registernumber,
                'user_id' => Auth::id(),
                'event_id' => $request->event_id,
                'topic_congress_id' =>"0",
                'theme_id' => "0",
                'mode_id' => "0",
                'abstract_title' => "Registration without Abstract Submission",
                'webpage' =>"",
                'abstract_file' =>"",
                'biography_file' =>"",
                'status_id' => $request->status,
            ]);
            $abstract_submission_id = $submission['id'];
        } else {
            $string = $latestSubmission->registernumber;
            // $totalString = strlen($string);
            // $num = $totalString - 3;
            // $rest = substr($string, -4, $num);
            //$newNumber = $rest + 1;
            $request->registernumber = $string;
            $abstract_submission_id=$latestSubmission->id;
        }
        $registerNumber=$request->registernumber;
        /* ---------------------------------------------
           2. PARTICIPANT DETAILS (STEP 1)
        ---------------------------------------------*/
        $participant = [
            'first_name'   => $request->first_name,
            'last_name'    => $request->last_name,
            'gender'       => $request->gender,
            'dob'          => $request->dob,
            'nationality'  => $request->nationality,
            'meal_option'  => $request->meal_option,
            'dietary'      => $request->dietary,
            'price'        => $request->participant_price ?? 0, // include participant pric
        ];


        /* ---------------------------------------------
           3. ORGANIZATION DETAILS (STEP 2)
        ---------------------------------------------*/
        $organization = [
            'organization'   => $request->organization,
            'department'     => $request->department,
            'designation'    => $request->designation,
            'vat'            => $request->vat,
            'invoice_notes'  => $request->invoice_notes,
        ];

        /* ---------------------------------------------
           4. ACCOMPANYING PERSONS (STEP 4)
        ---------------------------------------------*/
        // $accompanying = [];

        // foreach ($request->all() as $key => $value) {
        //     if (Str::startsWith($key, 'accompany_first_name_')) {
        //         $index = str_replace('accompany_first_name_', '', $key);

        //          $accompanying[] = [
        //             'first_name'  => $request->input("accompany_first_name_$index"),
        //             'last_name'   => $request->input("accompany_last_name_$index"),
        //             'gender'      => $request->input("accompany_gender_$index"),
        //             'dob'         => $request->input("accompany_dob_$index"),
        //             'nationality' => $request->input("accompany_nationality_$index"),
        //             'meal'        => $request->input("accompany_meal_$index"),
        //             'dietary'     => $request->input("accompany_dietary_$index"),
        //             'dinner'      => $request->has("accompany_dinner_$index") ? true : false,
        //             'tour1'       => $request->has("accompany_tour1_$index"),
        //             'tour2'       => $request->has("accompany_tour2_$index")
        //         ];
        //     }
        // }

        $accompanying = [];

        $indexes = collect($request->keys())
            ->filter(fn ($key) => Str::startsWith($key, 'accompany_first_name_'))
            ->map(fn ($key) => (int) str_replace('accompany_first_name_', '', $key))
            ->unique();

        foreach ($indexes as $index) {

            // Skip empty cards
            if (!$request->filled("accompany_first_name_$index")) {
                continue;
            }

            $accompanying[] = [
                'first_name'  => $request->input("accompany_first_name_$index"),
                'last_name'   => $request->input("accompany_last_name_$index"),
                'gender'      => $request->input("accompany_gender_$index"),
                'dob'         => $request->input("accompany_dob_$index"),
                'nationality' => $request->input("accompany_nationality_$index"),
                'meal'        => $request->input("accompany_meal_$index"),
                'dietary'     => $request->input("accompany_dietary_$index"),
                'dinner'      => $request->boolean("accompany_dinner_$index"),
                'tour1'       => $request->input("accompany_tour1_$index"),
                'tour2'       => $request->input("accompany_tour2_$index"),
            ];
        }

        /* ---------------------------------------------
           5. PRE / POST DETAILS
        ---------------------------------------------*/
         $prepost = [
            'hotel_before'     => $request->has('hotelBefore'),
            'hotel_after'      => $request->has('hotelAfter'),
            'airport_pickup'   => $request->has('airportToHotel'),
            'airport_drop'     => $request->has('hotelToAirport'),
            'dinner_nights'    => $request->dinnerNights ?? 0,
            'price'            => $request->prepost_price ?? 0, // include price if any
        ];

            $participantTours = $request->input('participant_tour', []);

        /* ---------------------------------------------
           6. MAIN REGISTRATION SAVE
        ---------------------------------------------*/
        $dateAfterFiveDays = Carbon::now()->addDays(14)->format('Y-m-d');
        //$registration->duedate = $dateAfterFiveDays;

        $registration = Registration::updateOrCreate(
            [
                'event_id'       => $request->event_id,
                'user_id'        => Auth::id(),
                'registernumber' => $registerNumber,
             ],
             [
                'abstract_submission_id'=>$abstract_submission_id,
                'event_id'            => $request->event_id,
                'user_id'             => Auth::id(),
                'registernumber'      => $registerNumber,
                'reg_name'            => $request->registration_type,
                'reg_price'           => $request->reg_price,
                'accommodations_type' => $request->choose_accommodation_type,
                'accommodation_price' => $request->accommodation_price,
                'accompanying_price'    => $request->accompanying_price,
                'participant_tours'   => json_encode($participantTours),
                'dinner_price'        => $request->dinner_price,
                'tour_price'          => $request->tour_price,
                'currency_type'       => 'EUR',
                'mode_payment_price' => $request->total_price-$request->sub_total,
                'sub_total'           => $request->sub_total,
                'total_price'         => $request->total_price,
                'participant_details'   => json_encode($participant),
                'organization_details'  => json_encode($organization),
                'accompanying_details'  => json_encode($accompanying),
                'prepost_details'       => json_encode($prepost),
                'status'               => 0,
                'duedate'              => $dateAfterFiveDays
            ]
          );

            DB::commit();
           return response()->json([
                'success' => true,
                'invoice_url' => route('stripe.invoices.view', $registration->id)
            ]);


        } catch (\Throwable $e) {

            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function congressRegistrationStore123(Request $request)
    {
        $validated = $request->validate([
            'event_id' => 'required',
            'organization_name' => 'required|string|max:255',
            'vat_number' => 'nullable|string|max:50',
            'no_vat_number' => 'nullable|boolean',
            'title' => 'required|string|in:Mr,Ms,Dr,Prof',
            'first_name' => 'required|string|max:100',
            'middle_name' => 'nullable|string|max:100',
            'last_name' => 'required|string|max:100',
            'gender' => 'required',
            'email' => 'required|email|max:255|unique:users,email,' . Auth::id(),
            'work_phone' => 'nullable|string|max:20',
            'phone' => 'required|string|max:20',
            'alt_email' => 'nullable|email|max:255',
            'date_of_birth' => 'nullable|date',
            'country_id' => 'required',
            'current_position' => 'required|string|max:100',
            'academic_affiliation' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:100',
            'highest_qualification' => 'nullable|string|max:100',
            'website' => 'nullable|url|max:255',
            'orcid' => 'nullable|string|max:50',
            'research_interest' => 'nullable|string',
            'emergency_name' => 'nullable|string|max:255',
            'emergency_relation' => 'nullable|string|max:100',
            'emergency_email' => 'nullable|email|max:255',
            'emergency_phone' => 'nullable|string|max:20',
            'permanent_address' => 'nullable|string',
            'postal_code' => 'nullable|string|max:20',
            'postal_country' => 'nullable|string|max:100',
            'registration_type' => 'required|string|in:academic,industry,student,exhibitor',
            'participation_type' => 'required|string|in:in_person,virtual',
            'submit_abstract' => 'required',
            'abstract_title' => 'nullable|required_if:submit_abstract,yes|string|max:255',
            'dietary' => 'nullable|string',
            'accessibility' => 'nullable|string'
        ], [
            'email.unique' => 'This email is already registered with another account.',
            'accept_terms.accepted' => 'You must accept the terms and conditions.',
            'required_if' => 'The :attribute field is required when submitting an abstract.',
        ]);

        $pricing = [
            'academic' => ['in_person' => 500, 'virtual' => 300],
            'industry' => ['in_person' => 800, 'virtual' => 500],
            'student' => ['in_person' => 300, 'virtual' => 150],
            'exhibitor' => ['in_person' => 1000, 'virtual' => 600],
        ];

        $regType = $validated['registration_type'];
        $participationType = $validated['participation_type'];
        $price = $pricing[$regType][$participationType] ?? 0;

        try {
            $existingRegistration = Registration::where('user_id', Auth::id())
            ->where('event_id', $request->event_id)
            ->first();

            if ($existingRegistration) {
               return redirect()->back()
                ->withInput()
                ->with('error', 'You have already registered for this event. Your registration number is: ' . $existingRegistration->registernumber . '. Please go to "Manage Registration" to view or edit your registration before proceeding to payment.');
            }

            DB::beginTransaction();

            $user = Auth::user();

            $user->update(array_merge(
                Arr::only($validated, [
                    'title',
                    'first_name',
                    'middle_name',
                    'last_name',
                    'gender',
                    'email',
                    'phone',
                    'work_phone',
                    'alternative_email',
                    'date_of_birth',
                    'country',
                    'current_position',
                    'academic_affiliation',
                    'city',
                    'highest_qualification',
                    'website',
                    'orcid',
                    'research_interest',
                    'emergency_name',
                    'emergency_relation',
                    'emergency_email',
                    'emergency_phone',
                    'permanent_address',
                    'postal_code',
                    'postal_country',
                ]),
                [
                    'affiliation' => $validated['organization_name'],
                    'vat_number' => $validated['vat_number'] ?? null,
                    'no_vat_number' => $validated['no_vat_number'] ?? false,
                    'submit_abstract' => $validated['submit_abstract'],
                    'dietary' => $validated['dietary'] ?? null,
                    'accessibility' => $validated['accessibility'] ?? null
                ]
            ));

           // $event = Event::findOrFail($request->event_id);
           // $latestSubmission = AbstractSubmission::where('event_id', $event->id)->latest()->first();
           // $startNumber = env('ABSTRACT_START_NUMBER', $event->startNumber);

            $latestSubmission = AbstractSubmission::where('event_id', $request->event_id)->orderBy('id', 'DESC')->first();
            $events = Event::where('id',$request->event_id)->first();
            if (empty($latestSubmission)) {
                $request->registernumber= env('ABSTRACT_START_NUMBER',$events->startNumber);
            } else {
                $string = $latestSubmission->registernumber;
                $totalString = strlen($string);
                $num = $totalString - 3;

                $rest = substr($string, -4, $num);
                $newNumber = $rest + 1;
                $request->registernumber = env('ABSTRACT_NEXT_NUMBER','AMC-A').$newNumber;
            }

            $submission = AbstractSubmission::create([
                'registernumber' => $request->registernumber,
                'user_id' => $user->id,
                'event_id' => $request->event_id,
                'topic_congress_id' => 0,
                'theme_id' => 0,
                'mode_id' => 0,
                'abstract_title' => 'Registration without Abstract Submission',
                'webpage' => '',
                'abstract_file' => '',
                'biography_file' => '',
                'status_id' => 1,
            ]);

             if ($submission) {
                    $eventname=$events->name;
                    $subject="Registration Confirmation - ".$eventname;
                    $bccEmails = [env('MAIL_BCC','iaamsweden20@gmail.com')];
                    $fromEmail=env("MAIL_FROM_EMAIL","support@iaamonline.org");
                    $fromName=env("MAIL_FROM_NAME","IAAM Delegates Portal");
                    $registerurl=$events->url;
                    $paper_title=$request->abstract_title;
                    $registernumber=$request->registernumber;
                    //$emailBannerUrl = env('APP_URL')."/img/emailHeaderBanner/".$events->emailbannerurl;
                    //$emailBannerUrl=storage_path('app/public/'.$events->emailbannerurl);
                    $emailBannerUrl = "https://register.iaamonline.org/storage/" . $events->emailbannerurl;
                    //$imagePath = storage_path('app/public/invitationBanner/invitation_banner.jpg');
                    $footername="Program Manager";
                    $footerlink=$events->url;
                    Mail::to($user->email)->send(new AbstractSubmissionMail($user,$subject,$bccEmails,$fromEmail,$fromName,$registerurl,$emailBannerUrl,$eventname,$paper_title,$registernumber,$footername,$footerlink));
                    Registration::create([
                        'abstract_submission_id' => $submission->id,
                        'user_id' => $user->id,
                        'event_id' => $request->event_id,
                        'registernumber' => $registernumber,
                        'reg_name' => "{$regType}_{$participationType}",
                        'registration_type' => $regType,
                        'participation_type' => $participationType,
                        'reg_price' => $price,
                        'total_price' => $price,
                        'currency_type' => 'EUR',
                        'status' => 0,
                     ]);
                      DB::commit();
                    return redirect()->route('abstract.thankyou', [
                        'registernumber' => $request->registernumber,
                        'event_id' => $request->event_id
                    ])->with('success', 'Registration Successfully'); 
                }
        } catch (\Exception $e) {
            //DB::rollBack();
             DB::rollBack();
             dd($e); // 
            //Log::error('Congress registration error: ' . $e->getMessage());

            // return redirect()->back()
            //     ->withInput()
            //     ->with('error', 'An error occurred during registration. Please try again or contact support.');
        }
    }

    public function details($id)
    {
        $registration = Registration::findOrFail($id);

        return view('registrations.partials.review-modal', [
            'registration'     => $registration,
            'participant'      => json_decode($registration->participant_details, true) ?? [],
            'organization'     => json_decode($registration->organization_details, true) ?? [],
            'accompanying'     => json_decode($registration->accompanying_details, true) ?? [],
            'participantTours' => json_decode($registration->participant_tours, true) ?? [],
            'prepost'          => json_decode($registration->prepost_details, true) ?? [],
        ]);
    }

    public function bankReceipt($id)
    {
         $registration = Registration::findOrFail($id);
        // 🔒 Security check (important)
        if (auth()->id() != $registration->user_id && !auth()->user()->is_admin) {
            abort(403);
        }

        $filePath = $registration->bank_receipt; 

         dd(
        $filePath,
        Storage::disk('public')->exists($filePath),
        storage_path('app/public/'.$filePath)
            );
        // Example: bank-receipts/file.jpg

        if (!Storage::disk('public')->exists($filePath)) {
            abort(404, 'File not found');
        }
        
       // return Storage::disk('public')->download($filePath);
    }

}
