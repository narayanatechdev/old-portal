<?php
namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;
use App\Mail\PaymentReminderMail; // This is the Mailable class
use Illuminate\Support\Facades\Log;
use App\Models\User;
use App\Models\Registration;
use App\Models\AbstractSubmission;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
class SendPaymentReminder extends Command
{
    protected $signature = 'reminder:sendpayment';
    protected $description = 'Send reminders for pending payments';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
{
    $today = Carbon::now()->startOfDay();
    //$today = Carbon::now()->addDays(9)->format('Y-m-d');
    $registrations = DB::table('registrations')
        ->join('users', 'registrations.user_id', '=', 'users.id')
        ->join('events', 'registrations.event_id', '=', 'events.id')
        ->where('sendinvoice', 1)
        ->where('registrations.status', 0)
        ->where('registrations.id', 10)
        ->select('registrations.*', 'users.email','events.invoice_type as event_invoice_type','events.payment_reminder as event_payment_reminder','events.url as event_url', 'events.emailbannerurl as emailbannerurl', 'events.name as event_name', 'events.eventdate as event_date', 'events.payment_reminder as event_payment_reminder')
        ->get();

    Log::info('registrations details' . $registrations);
    
    foreach ($registrations as $registration) {
        $dueDate = Carbon::parse($registration->duedate);
        $daysUntilDue = $dueDate->diffInDays($today);
       
        // Check if event payment reminder is active
        if (!$registration->event_payment_reminder) {
            Log::info('Skip if reminders are not active' . $registration->event_name);
            continue; // Skip if reminders are not active
        }
      
            // Reminder logic based on days until due date
            $reminderType = '';
            if ($daysUntilDue == -2) {
                $reminderType = "Before 2 days";
            } elseif ($daysUntilDue == 5) {
                $reminderType = "After 5 days";
            } elseif ($daysUntilDue == 7) {
                $reminderType = "After 7 days";
            }

        if ($reminderType) {
            // Check for last reminder in the reminder_logs table
            $lastReminder = DB::table('reminder_logs')
                ->where('registration_id', $registration->id)
                ->where('status', 1) // Add this line to filter by status
                ->orderBy('reminder_sent_at', 'desc')
                ->first();

             if($lastReminder){
              // Determine if we can send a new reminder based on last reminder
                $lastSentDate = Carbon::parse($lastReminder->reminder_sent_at);

               // echo $lastSentDate->diffInDays($today);
                // Check if reminder is sent too recently
                if ($lastSentDate->diffInDays($today) < 2) {
                    Log::info('Skip sending reminder if last reminder was sent less than 5 days ago ' . $registration->registernumber);
                    continue; // Skip sending reminder if last reminder was sent less than 5 days ago
                }
             }
                $reminderCount = DB::table('registrations')
                ->where('id', $registration->id)
                ->value('reminder_count');

                if ($reminderCount > 2) {
                    Log::info('Skip sending if this type has already been sent ' . $registration->registernumber);
                    continue; // Skip sending if this type has already been sent
                }

                  // Fetch the email template based on the reminder type
                    $emailTemplate = DB::table('email_templates')
                    ->where('reminder_type', $reminderType)
                    ->first();

                    if (!$emailTemplate) {
                        Log::info('Skip if no template is found ' . $registration->registernumber);
                        continue; // Skip if no template is found
                    }

                  

                // Send the reminder email
                $user = User::where('id', $registration->user_id)->firstOrFail();
                  // Prepare email data
                  $emailData = [
                    'user' => $user,
                    'registration' => $registration,
                    'event_url' => $registration->event_url,
                    'email_banner_url' => $registration->emailbannerurl,
                    'event_name' => $registration->event_name,
                    'template_content' => $emailTemplate->content, // Assuming 'content' is the column name
                ];
    
                Log::info('Payment Reminder sending: ' . $registration->registernumber);
                //Mail::to($registration->email)->send(new PaymentReminderMail($emailData));
                //$subject = $emailTemplate->subject.' '.$registration->event_name;
                $subject = str_replace('{{conferenvceName}}', $registration->event_name, $emailTemplate->subject);

                $emailTemplate->content=str_replace('{{DUEDATE}}', $registration->duedate, $emailTemplate->content);
                if($registration->event_invoice_type === 1){
                     $emailTemplate->content=str_replace('{{PAYMENTLINK}}', '<a href="https://pays.vbrigroup.com/"  target="_blank">https://pays.vbrigroup.com/</a>', $emailTemplate->content);
                }else{
                    $emailTemplate->content=str_replace('{{PAYMENTLINK}}', '<a href="https://gateway.iaamonline.org/"  target="_blank">https://gateway.iaamonline.org/</a>', $emailTemplate->content);
                }

                $this->generateInvoice($registration->id);
                $fileName = 'Invoice_' . $registration->registernumber . '.pdf';
                $filePath = storage_path('app/pdf/invoice/' . $fileName);
                $attachmentPath = $filePath;
               
                $bccEmails = [env('MAIL_BCC', 'iaamsweden20@gmail.com')];
                $emailBannerUrl = "https://register.iaamonline.org/storage/" . $registration->emailbannerurl;
                Mail::to('gaurav.rai39@gmail.com')->send(new PaymentReminderMail($user, $registration, $registration->event_url, $emailBannerUrl, $registration->event_name, "Account Department", $registration->event_url,$emailTemplate->content,$subject,$bccEmails,$attachmentPath));

                // Log reminder
                DB::table('reminder_logs')->insert([
                    'registration_id' => $registration->id,
                    'reminder_sent_at' => $today,
                    'days_before_or_after' => $daysUntilDue,
                    'status'=>1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                // Update registration with new reminder details
                DB::table('registrations')->where('id', $registration->id)->update([
                    'reminder_count' => DB::raw('reminder_count + 1'),
                    'reminder_date' => $today,
                    'reminder_type' => $reminderType,
                    'updated_at' => now(),
                ]);

                Log::info('Payment Reminder Send: ' . $registration->registernumber);
                Log::info('Payment Reminder Send Email: ' . $registration->email);
                $this->info("Reminder sent to: {$registration->email}");
          
        }
    }
}

public function generateInvoice($id)
{
    //$registration = Registration::findOrFail($id);
    $registration = Registration::where('id',$id)->first();

    set_time_limit(120); // Increase execution 
    Log::info('PDF generation Invoice started.');
    $abstract = AbstractSubmission::with(['event', 'user', 'topicCongress', 'theme', 'mode', 'status'])->findOrFail($registration->abstract_submission_id);
    $user = User::with(['Country'])->findOrFail($abstract->user_id);
    $currentDate = $registration->sendinvoicedate;
    $dateAfterFiveDays =$registration->duedate;

    $invitationbanner = storage_path('app/public/' . $abstract->event->invitationbanner);
    $pdf = Pdf::loadView('pdf.registration', compact('abstract', 'currentDate','invitationbanner', 'user','registration','dateAfterFiveDays'))->setPaper('a4');
   
     // Specify the filename
     $fileName = 'Invoice_' . $abstract->registernumber . '.pdf';
     $filePath = 'pdf/invoice/' . $fileName;
     Storage::put($filePath, $pdf->output());

     Log::info('PDF generation Invoice saved successfully.');

    return $pdf->download($fileName);
}

    public function handleoldold()
{
    $today = Carbon::now()->startOfDay(); // Ensure it's only the date part
    $registrations = DB::table('registrations')
        ->join('users', 'registrations.user_id', '=', 'users.id')
        ->join('events', 'registrations.event_id', '=', 'events.id')
        ->where('sendinvoice', 1)
        ->where('registrations.status', 0) // Check for status 0
        ->select('registrations.*', 'users.email', 'events.url as event_url', 'events.emailbannerurl as emailbannerurl', 'events.name as event_name', 'events.eventdate as event_date')
        ->get();

    foreach ($registrations as $registration) {
        $sendInvoiceDate = Carbon::parse($registration->sendinvoicedate)->startOfDay();
        \Log::error('sendInvoiceDate: '.$sendInvoiceDate); 
        \Log::error('diffInDays: '.$sendInvoiceDate->diffInDays(date: $today));
        \Log::error('lastReminder: '.$registration->registernumber);
        // Check if today is a multiple of 5 days from the sendinvoicedate
        if ($sendInvoiceDate->diffInDays(date: $today) >= 14 && $today->isAfter($sendInvoiceDate)) {
             // Check for last reminder in the reminder_logs table
            $lastReminder = DB::table('reminder_logs')
            ->where('registration_id', $registration->id)
            ->orderBy('reminder_sent_at', 'desc')
            ->first();

            // Determine if the last reminder was sent at least 5 days ago
            if ($lastReminder) {
                $lastSentDate = Carbon::parse($lastReminder->reminder_sent_at);
                if ($lastSentDate->diffInDays($today) < 5) {
                   
                    \Log::error('lastReminder: '.$lastSentDate->diffInDays($today));
                    \Log::error('lastReminder: '.$registration->registernumber);
                    continue; // Skip sending reminder if last reminder was sent less than 5 days ago
                }
            }
            $user = User::where('id', $registration->user_id)->firstOrFail();
           // $registration->email
          //  Log::info('lastReminder: '.$lastSentDate->diffInDays($today));
            Log::info('Invoice Reminder sending: '.$registration->registernumber);
            //$emailBannerUrl = "https://register.iaamonline.org/storage/" . $registration->emailbannerurl;
            $subject = "Payment Registration Reminder - " . $registration->event_name;
            $bccEmails = [env('MAIL_BCC', 'iaamsweden20@gmail.com')];
            //Mail::to($registration->email)->send(new PaymentReminderMail($user,$registration, $registration->event_url, $emailBannerUrl, $registration->event_name, "Program Manager", $registration->event_url,$subject,$bccEmails));
            // Log reminder
            DB::table('reminder_logs')->insert([
                'registration_id' => $registration->id,
                'reminder_sent_at' => $today,
                'days_before_or_after' => $sendInvoiceDate->diffInDays($today),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            Log::info('Invoice Reminder Send: '.$registration->registernumber);
            Log::info('Invoice Reminder Send Email: '.$registration->email);
            $this->info("Reminder sent to: {$registration->email}");
        }
    }
}


    public function handleold()
    {
        $today = Carbon::now();
        $datesToCheck = [
            $today->subDays(2)->format('Y-m-d'), // 2 days before today
            $today->addDays(4)->format('Y-m-d'), // 2 days after today
            $today->addDays(3)->format('Y-m-d'), // 5 days after today
        ];

        echo "<pre>";
        print_r($datesToCheck);
        $registrations = DB::table('registrations')
            ->join('users', 'registrations.user_id', '=', 'users.id')
            ->join('events', 'registrations.event_id', '=', 'events.id')
            ->where('sendinvoice', 1)
            ->where('status', 0)
            ->where(function($query) use ($datesToCheck) {
                $query->whereIn(DB::raw('DATE(sendinvoicedate + INTERVAL 5 DAY)'), $datesToCheck);
            })
            ->select('registrations.*', 'users.email', 'events.url as event_url', 'events.emailbannerurl as emailbannerurl','events.name as event_name', 'events.eventdate as event_date')
            ->get();

        
            echo "<pre>";
            print_r($registrations);
           
        // foreach ($registrations as $registration) {
        //     $emailBannerUrl = "https://register.iaamonline.org/storage/" . $registration->emailbannerurl;
        //     Mail::to($registration->email)->send(new PaymentReminderMail($registration, $registration->event_url, $emailBannerUrl, $registration->event_name, "Program Manager", $registration->event_url));
          
        //     $sendInvoiceDate = Carbon::parse($registration->sendinvoicedate)->startOfDay();
        //     $reminderSentAt = Carbon::now()->startOfDay(); // Ensure it's only the date part

        //     $sendInvoiceDatePlus5Days = $sendInvoiceDate->copy()->addDays(5);

        //     $daysBeforeOrAfter = $sendInvoiceDatePlus5Days->diffInDays($reminderSentAt, false);

        //     DB::table('reminder_logs')->insert([
        //         'registration_id' => $registration->id,
        //         'reminder_sent_at' => $reminderSentAt,
        //         'days_before_or_after' => $daysBeforeOrAfter,
        //         'created_at' => now(),
        //         'updated_at' => now(),
        //     ]);

        //     $this->info("Reminder sent to: {$registration->email}");
        // }
    }
}