<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Mail\AbstractSubmissionMail;
use App\Mail\AuthorSubmissionMail;
use App\Mail\AbstractSubmissionStatusMail;
use App\Models\AbstractSubmission;
use App\Models\Event;
use App\Models\Mode;
use App\Models\Registration;
use App\Models\Status;
use App\Models\Theme;
use App\Models\TopicCongress;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use League\Csv\Writer;
use Symfony\Component\HttpFoundation\StreamedResponse;
use App\Models\SubjectArea;
use App\Models\ResearchField;
use App\Models\ResearchDirection;
use Illuminate\Support\Facades\Auth;
use PhpOffice\PhpWord\TemplateProcessor;
use PhpOffice\PhpWord\Element\TextRun;
use Illuminate\Support\Str;
use App\Models\Country;

class AbstractController extends Controller
{

    //
    public function showSubmissionForm($token)
    {
        $user = User::where('email_verification_token', $token)->firstOrFail();
        $events = Event::where('status', 1)->where('parent_id', 0)->orderBy('sequence', 'asc')->get();
        $modes = Mode::where('status', 'active')->get(); // This fetches titles as dropdown options
        $TopicCongress = array();
        return view('abstract.submit', compact('user', 'events', 'TopicCongress', 'modes', 'token'));
    }

    public function resubmit($token)
    {
        $user = User::where('email_verification_token', $token)->firstOrFail();
        $events = Event::where('status', 1)->where('parent_id', 0)->orderBy('sequence', 'asc')->get();
        $modes = Mode::where('status', 'active')->get(); // This fetches titles as dropdown options
        $TopicCongress = array();
        return view('abstract.resubmit', compact('user', 'events', 'TopicCongress', 'modes', 'token'));
    }

    public function getTopics(Request $request)
    {
        // Validate the request
        $request->validate([
            'event_id' => 'required|integer|exists:events,id',
        ]);
        // Fetch topics for the selected event with status 1
        $topics = TopicCongress::where('event_id', $request->event_id)
            ->where('status', 1)
            ->get();
        return response()->json($topics);
    }

    public function getEvents(Request $request)
    {
        // Validate the request
        $request->validate([
            'parent_id' => 'required|integer|exists:events,id',
        ]);
        // Fetch topics for the selected event with status 1
        $events = Event::where('status', 1)->where('parent_id', $request->parent_id)->orderBy('sequence', 'asc')->get();
        return response()->json($events);
    }

    

    public function getThemes(Request $request)
    {
        // Validate the request
        $request->validate([
            'topic_congress_id' => 'required|integer|exists:topic_congress,id',
        ]);

        // Fetch themes for the selected topic_congress with status 1
        $themes = Theme::where('topic_congress_id', $request->topic_congress_id)
            ->where('status', 1)
            ->get();

        return response()->json($themes);
    }

    public function storere(Request $request)
    {
        $request->validate([
            'event_id' => 'required',
            'topic_congress_id' => 'required',
            'theme_id' => 'required',
            'mode_id' => 'required',
            'abstract_title' => 'required',
            'abstract_file' => 'required',
            'captcha_answer' => 'required',
            'accept_policy' => 'required|accepted',
        ]);

        $first_num = $request->input('first_num');
        $second_num = $request->input('second_num');
        $captcha_answer = $request->input('captcha_answer');

        if ($captcha_answer != ($first_num + $second_num)) {
            return back()->withErrors(['captcha_answer' => 'Incorrect CAPTCHA answer. Please try again.'])->withInput();
        }
       
        // Handle file uploads
        $abstractFile = $request->file('abstract_file')->store('abstracts', 'public');
        //$biographyFile = $request->file('biography_file')->store('biographies', 'public');
        $biographyFile = $request->file('biography_file') ? $request->file('biography_file')->store('biographies', 'public') : null;
        $request->status = 1;
        // Create abstract submission
        $request->registernumber = "";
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

        $existingSubmission = AbstractSubmission::where('user_id', $user->id)
        ->where('event_id', $request->event_id)
        ->first();
        $oldnumber="";
        if ($existingSubmission) {
            $oldnumber=$existingSubmission->registernumber;
        }
        
        $submission = AbstractSubmission::create([
            'registernumber' => $request->registernumber,
            'user_id' => $user->id,
            'event_id' => $request->event_id,
            'topic_congress_id' => $request->topic_congress_id,
            'theme_id' => $request->theme_id,
            'mode_id' => $request->mode_id,
            'abstract_title' => $request->abstract_title,
            'webpage' => $request->webpage,
            'abstract_file' => $abstractFile,
            'biography_file' => $biographyFile, // Can be null if not provided
            'status_id' => $request->status,
            'pregisternumber'=>$oldnumber
        ]);


        if ($submission) {
            $eventname = $events->name;
            $subject = "Registration Confirmation and Abstract Submission - " . $eventname;
            $bccEmails = [env('MAIL_BCC', 'iaamsweden20@gmail.com')];
            $fromEmail = env("MAIL_FROM_EMAIL", "support@iaamonline.org");
            $fromName = env("MAIL_FROM_NAME", "IAAM Delegates Portal");
            $registerurl = $events->url;
            $paper_title = $request->abstract_title;
            $registernumber = $request->registernumber;
            $emailBannerUrl = "https://register.iaamonline.org/storage/" . $events->emailbannerurl;
            //$emailBannerUrl=storage_path('app/public/'.$events->emailbannerurl);
            //$imagePath = storage_path('app/public/invitationBanner/invitation_banner.jpg');
            $footername = "Program Manager";
            $footerlink = $events->url;
            Mail::to($user->email)->send(new AbstractSubmissionMail($user, $subject, $bccEmails, $fromEmail, $fromName, $registerurl, $emailBannerUrl, $eventname, $paper_title, $registernumber, $footername, $footerlink));
            Registration::create([
                'registernumber' => $request->registernumber,
                'user_id' => $user->id,
                'event_id' => $request->event_id,
                'abstract_submission_id'=>$submission['id']
            ]);
            return redirect()->route('abstract.thankyou', [
                'registernumber' => $request->registernumber,
                'event_id' => $request->event_id,
            ])->with('success', 'Abstract submitted successfully');
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'event_id' => 'required',
            'topic_congress_id' => 'required',
            'theme_id' => 'required',
            'mode_id' => 'required',
            'abstract_title' => 'required',
            'abstract_file' => 'required',
            'captcha_answer' => 'required',
            'accept_policy' => 'required|accepted',
        ]);

        $first_num = $request->input('first_num');
        $second_num = $request->input('second_num');
        $captcha_answer = $request->input('captcha_answer');

        if ($captcha_answer != ($first_num + $second_num)) {
            return back()->withErrors(['captcha_answer' => 'Incorrect CAPTCHA answer. Please try again.'])->withInput();
        }

        // Handle file uploads
        $abstractFile = $request->file('abstract_file')->store('abstracts', 'public');
        //$biographyFile = $request->file('biography_file')->store('biographies', 'public');

        $biographyFile = $request->file('biography_file') ? $request->file('biography_file')->store('biographies', 'public') : null;

        $request->status = 1;
        // Create abstract submission
        $request->registernumber = "";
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

        $existingSubmission = AbstractSubmission::where('user_id', $user->id)
        ->where('event_id', $request->event_id)
        ->first();

        if ($existingSubmission) {
            return redirect()->route('abstract.resubmitconfirmation', [
                'registernumber' => $existingSubmission->registernumber,
                'event_id' => $existingSubmission->event_id,
                'token'=>$request->token,
            ])->with('success', 'You have already submitted an abstract for this event.');
        }
        
        $submission = AbstractSubmission::updateOrCreate(
            [
                'registernumber' => $registernumber,
                'user_id'        => $user->id,
                'event_id'       => $request->event_id,
            ],
            [
            'registernumber' => $request->registernumber,
            'user_id' => $user->id,
            'event_id' => $request->event_id,
            'topic_congress_id' => $request->topic_congress_id,
            'theme_id' => $request->theme_id,
            'mode_id' => $request->mode_id,
            'abstract_title' => $request->abstract_title,
            'webpage' => $request->webpage,
            'abstract_file' => $abstractFile,
            'biography_file' => $biographyFile, // Can be null if not provided
            'status_id' => $request->status,
            'pregisternumber'=>""
            ]
        );


        if ($submission) {
            $eventname = $events->name;
            $subject = "Registration Confirmation and Abstract Submission - " . $eventname;
            $bccEmails = [env('MAIL_BCC', 'iaamsweden20@gmail.com')];
            $fromEmail = env("MAIL_FROM_EMAIL", "support@iaamonline.org");
            $fromName = env("MAIL_FROM_NAME", "IAAM Delegates Portal");
            $registerurl = $events->url;
            $paper_title = $request->abstract_title;
            $registernumber = $request->registernumber;
            $emailBannerUrl = "https://register.iaamonline.org/storage/" . $events->emailbannerurl;
            //$emailBannerUrl=storage_path('app/public/'.$events->emailbannerurl);
            //$imagePath = storage_path('app/public/invitationBanner/invitation_banner.jpg');
            $footername = "Program Manager";
            $footerlink = $events->url;
            Mail::to($user->email)->send(new AbstractSubmissionMail($user, $subject, $bccEmails, $fromEmail, $fromName, $registerurl, $emailBannerUrl, $eventname, $paper_title, $registernumber, $footername, $footerlink));
            Registration::create([
                'registernumber' => $request->registernumber,
                'user_id' => $user->id,
                'event_id' => $request->event_id,
                'abstract_submission_id'=>$submission['id']
            ]);
            return redirect()->route('abstract.thankyou', [
                'registernumber' => $request->registernumber,
                'event_id' => $request->event_id,
            ])->with('success', 'Abstract submitted successfully');
        }
    }

    public function resubmitconfirmation($registernumber, $eventId,$token)
    {
        $user = User::where('email_verification_token', $token)->firstOrFail();
        $events = Event::where('id', $eventId)->first();
        $name = $events->name;
        $url = route('register');
        $username=$user->first_name.' '.$user->last_name;
        $resubmiturl=route('abstract.resubmit', ['username'=>$username,'token' => $token]);
        return view('abstract.resubmitconfirmation', compact('registernumber', 'name', 'url','token','resubmiturl'));
    }

    public function thankyou($registernumber, $eventId)
    {
        $events = Event::where('id', $eventId)->first();
        $name = $events->name;
        $url = route('register');
        return view('abstract.thankyou', compact('registernumber', 'name', 'url'));
    }

    public function index(Request $request)
    {
        // Retrieve all events for the filter dropdown
        //$events = Event::all();
        $events = Event::where('status', 1)
        ->where('parent_id', '!=', 0)
        ->orderBy('sequence', 'asc')
        ->get();
        $topics = TopicCongress::all(); // Adjust as per your model names
        $presents = Mode::all();
        $statuses = Status::all();

        // Build the query for abstract submissions with relationships
        $abstracts = AbstractSubmission::with(['event', 'user', 'topicCongress', 'theme', 'mode', 'status']);

        // Apply the event filter if an event is selected
        if ($request->has('event_id') && $request->event_id != '') {
            $abstracts->where('event_id', $request->event_id);
        }

        if ($request->has('topic_id') && $request->topic_id != '') {
            $abstracts->where('topic_congress_id', $request->topic_id);
        }

        if ($request->has('present_id') && $request->present_id != '') {
            $abstracts->where('mode_id', $request->present_id);
        }
        if ($request->has('status_id') && $request->status_id != '') {
            $abstracts->where('status_id', $request->status_id);
        }

        if ($request->has('registernumber') && $request->registernumber != '') {
            $abstracts->where('registernumber', $request->registernumber);
        }

        if ($request->has('email') && $request->email != '') {
            $abstracts->whereHas('user', function ($query) use ($request) {
                $query->where('email', 'like', '%' . $request->email . '%');
            });
        }

        if ($request->has('first_name') && $request->first_name != '') {
            $abstracts->whereHas('user', function ($query) use ($request) {
                $query->where('first_name', 'like', '%' . $request->first_name . '%');
            });
        }
        

        if ($request->has('last_name') && $request->last_name != '') {
            $abstracts->whereHas('user', function ($query) use ($request) {
                $query->where('last_name', 'like', '%' . $request->last_name . '%');
            });
        }
        

        // Paginate the results, you can set the number of items per page
        $abstracts = $abstracts->orderBy('id', 'desc')->paginate(50);

        // Return the view with events for filtering and paginated abstracts
        return view('abstract.index', compact('abstracts', 'events', 'topics', 'statuses', 'presents'));
    }

    // public function downloadFile($type, $id)
    // {
    //     $abstract = AbstractSubmission::findOrFail($id);
    //     $filePath = $type === 'abstract' ? $abstract->abstract_file : $abstract->biography_file;
    //     $filePath = "public/" . $filePath;
    //     if ($filePath && Storage::exists($filePath)) {
    //         return Storage::download($filePath);
    //     }
    //     return redirect()->route('abstracts.index')->with('error', 'File not found.');
    // }


    // public function downloadFile($type, $id)
    // {
    //     $abstract = AbstractSubmission::findOrFail($id);
    //     $filePath = $type === 'abstract' ? $abstract->abstract_file : $abstract->biography_file;
    //     $filePath = "public/" . $filePath;

    //     // Define the custom filename using the registration number
    //     $registrationNumber = $abstract->registernumber; // Assuming this is the field name
    //     $fileName = $type === 'abstract' ? "abstract_$registrationNumber.pdf" : "biography_$registrationNumber.pdf";

    //     if ($filePath && Storage::exists($filePath)) {
    //         return Storage::download($filePath, $fileName);
    //     }

    //     return redirect()->route('abstracts.index')->with('error', 'File not found.');
    // } 


    public function downloadFile($type, $id)
{
    $abstract = AbstractSubmission::findOrFail($id);
    $filePath = $type === 'abstract' ? $abstract->abstract_file : $abstract->biography_file;
    $filePath = "public/" . $filePath;

    // Define the custom filename using the registration number
    $registrationNumber = $abstract->registernumber; // Assuming this is the field name

    // Get the original file name and its extension
    $originalFileName = $type === 'abstract' ? $abstract->abstract_file : $abstract->biography_file;
    $fileExtension = pathinfo($originalFileName, PATHINFO_EXTENSION);

    // Use the original extension for the new filename
    $fileName = $type === 'abstract' ? "abstract_$registrationNumber.$fileExtension" : "biography_$registrationNumber.$fileExtension";

    if ($filePath && Storage::exists($filePath)) {
        return Storage::download($filePath, $fileName);
    }

    return redirect()->route('abstracts.index')->with('error', 'File not found.');
}



    public function generateInvitationLetter($id)
    {
        set_time_limit(120); // Increase execution time
        Log::info('PDF generation started.');
        $abstract = AbstractSubmission::with(['event', 'user', 'topicCongress', 'theme', 'mode', 'status'])->findOrFail($id);
        //$user = User::with(['Country'])->findOrFail($abstract->user_id);
        $user = User::with('country')->findOrFail($abstract->user_id);
        $country = Country::find($user->country_id);
        $currentDate = Carbon::now()->toFormattedDateString();
        $signaturePath = public_path('img/singutofcoordinator.png');

        $invitationbanner = storage_path('app/public/' . $abstract->event->invitationbanner);
        $pdf = Pdf::loadView('pdf.invitation', compact('abstract', 'currentDate', 'signaturePath', 'invitationbanner', 'user','country'))->setPaper('a4');
        Log::info('PDF generated successfully.');

        // Specify the filename
        $fileName = 'Invitation_Letter_' . $abstract->registernumber . '.pdf';
        $filePath = 'pdf/' . $fileName;
        Storage::put($filePath, $pdf->output());

        Log::info('PDF saved successfully.');

        // C_xampphtdocssubmissionstorageapp_pdf_invitation_letter_AMC-A6000 (12).pdf
        return $pdf->download($fileName);
    }

    

    public function export(Request $request)
    {
        $abstracts = AbstractSubmission::with(['event', 'user', 'topicCongress', 'theme', 'mode', 'status'])
            ->filter($request->all()) // Assuming you have a local scope or method to handle filtering
            ->get();

        $csv = Writer::createFromString('');
        $csv->insertOne([
            'Action','Event Category','Event Name', 'ID', 'User Name','Email','Affiliation','Country','Title', 'Present', 'Topic', 'Session', 'Status', 'Status Date', 'Sub Date',
        ]);

        foreach ($abstracts as $abstract) {
            $csv->insertOne([
                'Download Abstract',
                optional( $abstract->event->parent)->name ?? 'No theme',
                $abstract->event->name,
                $abstract->registernumber,
                $abstract->user->title . ' ' . $abstract->user->first_name . ' ' . $abstract->user->last_name,
                $abstract->user->email,
                $abstract->user->affiliation,
                $abstract->user->country->name,
                $abstract->abstract_title,
                optional($abstract->mode)->title ?? 'No mode',
                optional($abstract->topicCongress)->title ?? 'No topic',
                optional($abstract->theme)->title ?? 'No theme',
                optional($abstract->status)->name ?? 'No status',
                $abstract->statusdate,
                $abstract->created_at,
            ]);
        }

        $response = new StreamedResponse(function () use ($csv) {
            echo $csv;
        });

        $response->headers->set('Content-Type', 'text/csv');
        $response->headers->set('Content-Disposition', 'attachment; filename="abstracts.csv"');

        return $response;
    }

    public function setstatus($id)
    {
        $allStatuses = Status::all();
        $abstract = AbstractSubmission::findOrFail($id);
        $subject = "Decision of your Submission " . $abstract->registernumber . " : " . $abstract->event->name;
        $title = $abstract->abstract_title;
        $editor_content = '<p style="text-align: justify;font-family: arial;font-size: 12px;">We are pleased to inform you that your submitted abstract, entitled, ' . $title . ' has been accepted for the {status} in the ' . $abstract->event->name . '. Attached please find a formal invitation letter for your official purposes/visa application.</p>
                        <p style="text-align: justify;font-family: arial;font-size: 12px;">Please feel free to contact us if you need any assistance.</p>
                        <p style="text-align: justify;font-family: arial;font-size: 12px;">We look forward to welcoming you to the Congress.</P>';
        // // Return the view with the status data
        return view('abstract.setstatus', compact('id', 'allStatuses', 'subject', 'editor_content'));
    }

    public function updateStatus(Request $request)
    {

        // Validate the incoming request
        $request->validate([
            'editor_content' => 'required|string',
        ]);

        $content = $request->input('editor_content');
        
        // Handle file upload
        $attachmentPath = null;
        $abstract = AbstractSubmission::findOrFail($request->id);
        // Generate and store PDF if needed
       
        $abstract->status_id = $request->status;
        $abstract->statusdate = now(); // Set current date and time as statusdate
        $abstract->save();

        if ($request->send_attachment) {
            $this->generateInvitationLetter($request->id);
            $fileName = 'Invitation_Letter_' . $abstract->registernumber . '.pdf';
            $filePath = storage_path('app/pdf/' . $fileName);
            $attachmentPath = $filePath;
        }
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

            $afterupdateabstract = AbstractSubmission::findOrFail($request->id);
            $currentStatus=optional($afterupdateabstract->status)->name ?? 'No status';

            try {
                Mail::to($user->email)->send(new AbstractSubmissionStatusMail($user, $subject, $bccEmails, $fromEmail, $fromName, $registerurl, $emailBannerUrl, $eventname, $paper_title, $registernumber, $footername, $footerlink, $attachmentPath,$content,$currentStatus));
                return redirect()->route('abstracts.index')->with('success', 'The usersubmission has been updated.');
            } catch (\Exception $e) {
                // Log the error
                \Log::error('Email sending failed: '.$e->getMessage());
            
                // Optionally, display a user-friendly message
                return redirect()->back()->with('error', 'There was an issue sending the email. Please try again later.');
            }
            
           // Mail::to($user->email)->send(new AbstractSubmissionStatusMail($user, $subject, $bccEmails, $fromEmail, $fromName, $registerurl, $emailBannerUrl, $eventname, $paper_title, $registernumber, $footername, $footerlink,$attachmentPath));
        }else{
            return redirect()->route('abstracts.index')->with('success', 'The usersubmission has been updated.');
        }
    }

      public function userAbstractIndex(Request $request)
    {
        // Retrieve all events for the filter dropdown
        //$events = Event::all();
        $events = Event::where('status', 1)
        ->where('parent_id', '!=', 0)
        ->orderBy('sequence', 'asc')
        ->get();
        $topics = TopicCongress::all(); // Adjust as per your model names
        $presents = Mode::all();
        $statuses = Status::all();

        // Build the query for abstract submissions with relationships
        $abstracts = AbstractSubmission::with(['event', 'user', 'topicCongress', 'theme', 'mode', 'status','SubjectArea','ResearchField']);
        $abstracts->where('user_id',  auth()->id());
       
        // Apply the event filter if an event is selected
        if ($request->has('event_id') && $request->event_id != '') {
            $abstracts->where('event_id', $request->event_id);
        }

        if ($request->has('topic_id') && $request->topic_id != '') {
            $abstracts->where('topic_congress_id', $request->topic_id);
        }

        if ($request->has('present_id') && $request->present_id != '') {
            $abstracts->where('mode_id', $request->present_id);
        }
        if ($request->has('status_id') && $request->status_id != '') {
            $abstracts->where('status_id', $request->status_id);
        }

        if ($request->has('registernumber') && $request->registernumber != '') {
            $abstracts->where('registernumber', $request->registernumber);
        }

        if ($request->has('email') && $request->email != '') {
            $abstracts->whereHas('user', function ($query) use ($request) {
                $query->where('email', 'like', '%' . $request->email . '%');
            });
        }

        if ($request->has('first_name') && $request->first_name != '') {
            $abstracts->whereHas('user', function ($query) use ($request) {
                $query->where('first_name', 'like', '%' . $request->first_name . '%');
            });
        }
        

        if ($request->has('last_name') && $request->last_name != '') {
            $abstracts->whereHas('user', function ($query) use ($request) {
                $query->where('last_name', 'like', '%' . $request->last_name . '%');
            });
        }
        

        // Paginate the results, you can set the number of items per page
        $abstracts = $abstracts->orderBy('id', 'desc')->paginate(50);

        // Return the view with events for filtering and paginated abstracts
        return view('abstract.user-abstract-index', compact('abstracts', 'events', 'topics', 'statuses', 'presents'));
    }

    public function userAbstract(Request $request)
    {
        $subjectAreas = SubjectArea::all();
        $events = Event::where('status', 1)->orderBy('sequence', 'asc')->get();

        //$modes = Mode::where('status', 'active')->get(); // This fetches titles as dropdown options
        $modes = Mode::where('status', 'active')
             ->orderBy('sequence', 'asc')
             ->get();
        // Check if a subject_area_id is provided in the request
        $researchFields = [];
        if ($request->has('subject_area_id')) {
            $researchFields = ResearchField::where('subject_area_id', $request->subject_area_id)->get();
        }
        return view('abstract.user-index', compact('subjectAreas','events','modes','researchFields'));
    }


    public function userAbstractStore(Request $request)
    {
        $validated = $request->validate([
            'event_id' => 'required',
            'topic_congress_id' => 'required',
            'theme_id' => 'required',
            'mode_id' => 'required',
            'abstract_title' => 'required|string|max:50',
            'abstract' => [
                'required',
                'string',
                function ($attribute, $value, $fail) {
                    // Normalize the value by trimming spaces and removing excessive line breaks
                    $value = preg_replace('/[\r\n]+/', ' ', trim($value)); // Remove newlines
                    $value = preg_replace('/\s+/', ' ', $value); // Replace multiple spaces with a single space

                    // Split the string into words based on spaces
                    $words = preg_split('/\s+/', $value);

                    // Get the word count
                    $wordCount = count($words);

                    if ($wordCount > 500) {
                        $fail('The ' . $attribute . ' field must not be greater than 500 words. Currently, there are ' . $wordCount . ' words.');
                    }
                },
            ],
            'keywords' => 'nullable|array',
            'abstract_file' => 'nullable|file|image|max:10240',
            'authors' => 'required|array|min:1',
            'authors.*.first_name' => 'required|string',
            'authors.*.last_name' => 'required|string',
            'authors.*.email' => 'required|email',
            'authors.*.presenting' => 'nullable',
            'authors.*.affiliations' => 'required|array|min:1',
            'authors.*.affiliations.*' => 'required|string',
            'authors.*.biography' => 'required|string',
            'author_approval' => 'required|accepted',
            'copyright' => 'required|accepted',
            'author_attend' => 'required|accepted',
            'data_protection' => 'nullable'
        ]);

        $existingAbstract = AbstractSubmission::where('user_id', Auth::id())
            ->where('event_id', $request->event_id)
            ->first();

        // if ($existingAbstract) {
        // return redirect()->back()
        //     ->withInput()
        //     ->with('error', 'You have already submitted an abstract for this event. Your Abstract Submission number is: ' . $existingAbstract->registernumber . '. Please go to "Manage Abstract Submission" to view or edit your submission.');
        // }

        // if ($validated->fails()) {
        //     $data = $this->loadFormData($request->input('subject_area_id'));
        //     return view('abstract.user-index', $data)
        //         ->withErrors($validated)
        //         ->withInput();
        // }

        // Handle file upload
        $abstractFile = $request->file('abstract_file') ? $request->file('abstract_file')->store('abstracts', 'public') : null;

        $request->status = 1;

        // Generate register number
        $latestSubmission = AbstractSubmission::where('event_id', $request->event_id)->orderBy('id', 'DESC')->first();
        $events = Event::where('id', $request->event_id)->first();

        if (!$latestSubmission) {
            $request->registernumber = env('ABSTRACT_START_NUMBER', $events->startNumber);
        } else {
            $string = $latestSubmission->registernumber;
            $totalString = strlen($string);
            $num = $totalString - 3;
            $rest = substr($string, -4, $num);
            $newNumber = $rest + 1;
            $request->registernumber = env('ABSTRACT_NEXT_NUMBER', 'AMC-A') . $newNumber;
        }

        $user = User::where('id', auth()->id())->firstOrFail();

        $existingSubmission = AbstractSubmission::where('user_id', $user->id)
            ->where('event_id', $request->event_id)
            ->first();

        $oldnumber = $existingSubmission ? $existingSubmission->registernumber : "";

          $submission = AbstractSubmission::updateOrCreate(
            [
                'registernumber' => $request->registernumber,
                'user_id'        => $user->id,
                'event_id'       => $request->event_id,
            ],
            [
            'subject_area_id' => $request->subject_area_id,
            'research_field_id' => $request->research_field_id,
            'mode_id' => $request->mode_id,
            'abstract_title' => $request->abstract_title,
            'abstract' => $request->abstract,
            'keywords' => json_encode(['keywords' => $validated['keywords'] ?? []]),
            'authors' => json_encode([
                'authors' => $this->processAuthorsData($validated['authors'],$request)
            ]),
            'abstract_file' => $abstractFile,
            'status_id' => $request->status,
            'copyright' => $request->copyright,
            'author_attend' => $request->author_attend,
            'data_protection' => $request->data_protection,
            'pregisternumber' => $oldnumber
        ]);

        if ($submission) {
            
            $directions = $request->input('directions', []);
            $submission->researchDirections()->sync($directions);

            $eventname = $events->name;
            $subject = "Registration Confirmation and Abstract Submission - " . $eventname;
            $bccEmails = [env('MAIL_BCC', 'iaamsweden20@gmail.com')];
            $fromEmail = env("MAIL_FROM_EMAIL", "support@iaamonline.org");
            $fromName = env("MAIL_FROM_NAME", "IAAM Delegates Portal");
            $registerurl = $events->url;
            $paper_title = $request->abstract_title;
            $registernumber = $request->registernumber;
            $emailBannerUrl = "https://register.iaamonline.org/storage/" . $events->emailbannerurl;
            $footername = "Program Manager";
            $footerlink = $events->url;

            Mail::to($user->email)->send(new AbstractSubmissionMail(
                $user,
                $subject,
                $bccEmails,
                $fromEmail,
                $fromName,
                $registerurl,
                $emailBannerUrl,
                $eventname,
                $paper_title,
                $registernumber,
                $footername,
                $footerlink
            ));

            Registration::create([
                'registernumber' => $request->registernumber,
                'user_id' => $user->id,
                'event_id' => $request->event_id,
                'abstract_submission_id' => $submission->id
            ]);
            


            $authors = $this->processAuthorsData($validated['authors'],$request);
            foreach ($authors as $author) {
                if (!empty($author['email']) && $author['email']!=1) {
                        Mail::to($author['email'])->send(new AuthorSubmissionMail(
                            $user,
                            $author,
                            $subject,
                            $bccEmails,
                            $fromEmail,
                            $fromName,
                            $registerurl,
                            $emailBannerUrl,
                            $eventname,
                            $paper_title,
                            $registernumber,
                            $footername,
                            $footerlink
                        ));
                }
            }        
            return redirect()->route('abstract.thankyou', [
                'registernumber' => $request->registernumber,
                'event_id' => $request->event_id,
            ])->with('success', 'Abstract submitted successfully');
        }

      
    }

    /**
     * Reusable helper to load dropdown data and research fields.
     */
    private function loadFormData($subjectAreaId = null): array
    {
        return [
            'subjectAreas' => SubjectArea::all(),
            'events' => Event::where('status', 1)->where('parent_id', 0)->orderBy('sequence', 'asc')->get(),
            'modes' => Mode::where('status', 'active')->get(),
            'researchFields' => $subjectAreaId
                ? ResearchField::where('subject_area_id', $subjectAreaId)->get()
                : [],
        ];
    }


    public function userAbstractStoreold(Request $request)
    {
        // Validate the form data
        $validated = $request->validate([
            'congress' => 'required|string',
            'subject' => 'required|string',
            'research_field' => 'required|string',
            'directions' => 'required|array|min:1|max:5',
            'presentation_mode' => 'required|string',
            'title' => 'required|string|max:50',
            'abstract' => 'required|string|max:300',
            'keywords' => 'nullable|array',
            'graphical_abstract' => 'nullable|file|image|max:10240', // 10MB max
            'authors' => 'required|array|min:1',
            'authors.*.first_name' => 'required|string',
            'authors.*.last_name' => 'required|string',
            'authors.*.email' => 'required|email',
            'authors.*.presenting' => 'nullable',
            'authors.*.affiliations' => 'required|array|min:1',
            'authors.*.affiliations.*' => 'required|string',
            'authors.*.biography' => 'required|string|min:100|max:400',
            'author_approval' => 'required|accepted',
            'copyright' => 'required|accepted',
            'author_attend' => 'required|accepted',
            'data_protection' => 'nullable',
        ]);
        
        try {
            // Start database transaction
            DB::beginTransaction();
            
            // Generate unique register number
            $registerNumber = 'ABS-' . date('Ymd') . '-' . uniqid();
            
            // Map congress to event_id
            $eventMappings = [
                'amwc' => 1, // Advanced Materials World Congress
                'eamc' => 2, // European Advanced Materials Congress
                'baam' => 3, // Baltic Assembly of Advanced Materials
            ];
            $event_id = $eventMappings[$validated['congress']] ?? null;
            
            if (!$event_id) {
                throw new \Exception('Invalid congress selection');
            }
            
            // Map subject area to topic_congress_id
            $topicMappings = [
                'nano' => 1, // Nanomaterials & Nanotechnology
                'bio' => 2,  // Biomaterials & Biodevices
                'energy' => 3, // Energy & Environment
                'smart' => 4, // Smart & Functional Materials
                'comp' => 5,  // Composite & Ceramic Materials
            ];
            $topic_congress_id = $topicMappings[$validated['subject']] ?? null;
            
            if (!$topic_congress_id) {
                throw new \Exception('Invalid subject area selection');
            }
            
            // Map research field to theme_id
            $themeMappings = [
                'synth' => 1, // Materials Synthesis & Processing
                'char' => 2,  // Materials Characterization
                'theory' => 3, // Theoretical & Computational Materials Science
                'app' => 4,   // Materials Applications
                'other' => 5, // Other
            ];
            $theme_id = $themeMappings[$validated['research_field']] ?? null;
            
            if (!$theme_id) {
                throw new \Exception('Invalid research field selection');
            }
            
            // Complete mapping for presentation mode to mode_id
            $modeMappings = [
                'advanced_materials_scientist_medal_lecture' => 1,
                'advanced_materials_young_scientist_medal_lecture' => 2,
                'advanced_materials_research_innovation_lecture' => 3,
                'advanced_materials_laureate_lecture' => 4,
                'advanced_materials_award_lecture' => 5,
                'advanced_materials_innovation_lecture' => 6,
                'advanced_materials_lecture' => 7,
                'iaam_fellow_lecture' => 8,
                'iaam_scientist_award_lecture' => 9,
                'iaam_scientist_medal_lecture' => 10,
                'iaam_medal_lecture' => 11,
                'iaam_young_scientist_award_lecture' => 12,
                'keynote_lecture' => 13,
                'invited_lecture' => 14,
                'oral_presentation' => 15,
                'poster_presentation' => 16
            ];
            $mode_id = $modeMappings[$validated['presentation_mode']] ?? null;
            
            if (!$mode_id) {
                throw new \Exception('Invalid presentation mode: ' . $validated['presentation_mode']);
            }
            
            // Handle graphical abstract file upload
            $abstractFilePath = null;
            if ($request->hasFile('graphical_abstract')) {
                $file = $request->file('graphical_abstract');
                $fileName = $registerNumber . '-' . time() . '.' . $file->getClientOriginalExtension();
                $path = $file->storeAs('abstract_images', $fileName, 'public');
                $abstractFilePath = $path;
            }
            
            // Create and save a new AbstractSubmission record
            $abstract = new AbstractSubmission([
                'registernumber' => $registerNumber,
                'user_id' => auth()->id(),
                'event_id' => $event_id,
                'topic_congress_id' => $topic_congress_id,
                'theme_id' => $theme_id,
                'mode_id' => $mode_id,
                'abstract_title' => $validated['title'],
                'webpage' => json_encode([
                    'abstract' => $validated['abstract'],
                    'keywords' => $validated['keywords'] ?? [],
                    'directions' => $validated['directions'],
                    'authors' => $this->processAuthorsData($validated['authors']),
                    'data_protection' => isset($validated['data_protection'])
                ]),
                'abstract_file' => $abstractFilePath,
                'status_id' => 1, // Set initial status (e.g., 1 for "Submitted")
            ]);
            
            $abstract->save();
            
            // Commit transaction
            DB::commit();
            
            // Send confirmation email
            try {
                $this->sendConfirmationEmail($abstract, auth()->user());
            } catch (\Exception $emailException) {
                // Log email error but don't fail the submission
                Log::error('Email sending failed: ' . $emailException->getMessage());
            }
            
            return redirect()->route('user.abstracts.index')
                ->with('success', 'Your abstract has been successfully submitted with reference number: ' . $registerNumber);
                
        } catch (\Exception $e) {
            // Rollback transaction on error
            DB::rollBack();
            
            // Log the error
            Log::error('Abstract submission error: ' . $e->getMessage());
            
            return back()->withInput()
                ->with('error', 'Submission error: ' . $e->getMessage());
        }
    }
    
    /**
     * Process and format authors data
     *
     * @param array $authors
     * @return array
     */
  private function processAuthorsDataold(array $authors)
    {
        $processedAuthors = [];

        foreach ($authors as $author) {
            $processedAuthors[] = [
                'name' => trim(($author['first_name'] ?? '') . ' ' . ($author['last_name'] ?? '')),
                'first_name' => $author['first_name'] ?? '',
                'last_name' => $author['last_name'] ?? '',
                'email' => $author['email'] ?? '',
                'presenting' => isset($author['presenting']) && $author['presenting'] == '1',
                'affiliations' => $author['affiliations'] ?? [],
                'biography' => $author['biography'] ?? ''
            ];
        }

        return $processedAuthors;
    }

    private function processAuthorsData(array $authors, Request $request)
{
    $processedAuthors = [];
    $presentingIndex = $request->input('presenting_author'); // only one index

    foreach ($authors as $index => $author) {
        // Keep old relative path if exists (not URL)
        $photoPath = $author['photo_url'] ?? null;

        // If this author is the presenting one and has uploaded a photo
        if ((string)$index === (string)$presentingIndex && $request->hasFile("authors.$index.photo")) {
            $file = $request->file("authors.$index.photo");

            // Log file details before storing
            \Log::info('Storing author photo locally', [
                'author_index' => $index,
                'file_name' => $file->getClientOriginalName(),
                'path' => $file->getPathname(),
                'is_readable' => is_readable($file->getPathname()),
                'size' => $file->getSize(),
            ]);

            // Store the file locally in storage/app/public/authors/photos
            $path = $file->store('authors/photos', 'public'); // relative path

            if ($path) {
                $photoPath = $path; // store relative path
                \Log::info('Author photo stored locally', [
                    'author_index' => $index,
                    'relative_path' => $photoPath,
                    'public_url' => Storage::url($photoPath),
                ]);
            } else {
                \Log::error('Failed to store author photo locally', [
                    'author_index' => $index,
                    'file_name' => $file->getClientOriginalName(),
                ]);
                $photoPath = null;
            }
        }

        $processedAuthors[] = [
            'name'         => trim(($author['first_name'] ?? '') . ' ' . ($author['last_name'] ?? '')),
            'first_name'   => $author['first_name'] ?? '',
            'last_name'    => $author['last_name'] ?? '',
            'email'        => $author['email'] ?? '',
            'presenting'   => (string)$index === (string)$presentingIndex, // only one true
            'affiliations' => $author['affiliations'] ?? [],
            'biography'    => $author['biography'] ?? '',     // relative path for template usage
            'photo_url'    => $photoPath
        ];
    }

    return $processedAuthors;
}




    
    /**
     * Send confirmation email to user
     *
     * @param AbstractSubmission $abstract
     * @param User $user
     * @return void
     */
    private function sendConfirmationEmail(AbstractSubmission $abstract, User $user)
    {
        // Extract abstract data
        $abstractData = json_decode($abstract->webpage, true);
        
        // Find the presenting author(s)
        $presentingAuthors = array_filter($abstractData['authors'], function($author) {
            return $author['presenting'] === true;
        });
        
        // Send email
        // Mail::to($user->email)->send(new AbstractSubmissionConfirmation(
        //     $abstract,
        //     $user,
        //     $presentingAuthors
        // ));
    }

    public function getResearchFields($subjectAreaId)
    {
        $researchFields = ResearchField::where('subject_area_id', $subjectAreaId)->get();
        return response()->json($researchFields);
    }

    public function getResearchDirections($fieldId)
    {
        // Get the directions for the selected research field
        $directions = ResearchDirection::where('research_field_id', $fieldId)->get();

        return response()->json([
            'directions' => $directions
        ]);
    }

    public function exportWord($id)
    {
        // Fetch the abstract submission
        $submission = AbstractSubmission::findOrFail($id);

        // Load template
        $templatePath = storage_path('app/public/templates/Advanced-Materials-Congress-Abstract-Template.docx');
        $templateProcessor = new \PhpOffice\PhpWord\TemplateProcessor($templatePath);

        // Title
       // $templateProcessor->setValue('title', $submission->abstract_title);


        $title = $submission->abstract_title;

        // Decode HTML entities (&nbsp; etc.)
        $title = html_entity_decode($title, ENT_QUOTES | ENT_HTML5, 'UTF-8');

        // Remove all HTML tags
        $title = strip_tags($title);

        // Normalize spaces
        $title = preg_replace('/\s+/', ' ', $title);
        $title = trim($title);

        $templateProcessor->setValue('title', $title);


        // Decode authors JSON
        $authorsData = json_decode($submission->authors, true);
        $authorsList = [];
        $affiliationsList = [];
        $presentingPhoto = null;
        $biography="";

        if (!empty($authorsData['authors']) && is_array($authorsData['authors'])) {
            foreach ($authorsData['authors'] as $index => $author) {
                $first = trim($author['first_name'] ?? '');
                $last  = trim($author['last_name'] ?? '');
                $name  = trim($first . ' ' . $last);

                if ($name === '') {
                    continue;
                }

                // superscript number
                $sup = $this->intToSuperscript($index + 1);

                // check presenting author
                $presenting = (!empty($author['presenting']) && $author['presenting'] === true) ? '*' : '';

                 // If presenting and has photo, store the local path
                if (!empty($author['presenting']) && $author['presenting'] === true && !empty($author['photo_url'])) {
                    // For local storage, $author['photo'] is already the storage path
                    // Convert to public URL if needed
                    $presentingPhoto = Storage::url($author['photo_url']);
                    $biography=$author['biography'];
                }

                // Build author string
                $authorsList[] = $name . $sup . $presenting;

                // Affiliations
                if (!empty($author['affiliations']) && is_array($author['affiliations'])) {
                    foreach ($author['affiliations'] as $aff) {
                        if (!empty($aff)) {
                            $affiliationsList[] = $sup . $aff;
                        }
                    }
                }
            }
        }

        // Author string
        $authorsString = empty($authorsList) ? '' : implode(', ', $authorsList);
        $templateProcessor->setValue('author', $authorsString);
        $templateProcessor->setValue('biography',$biography);

        // Affiliations string
        $affiliationsString = implode("\n", $affiliationsList);
        $templateProcessor->setValue('affiliation', $affiliationsString);

        // Abstract
        //$templateProcessor->setValue('abstract', $submission->abstract);
        $abstract = $submission->abstract;

        // Convert HTML entities (&nbsp;, &amp;, etc.)
        $abstract = html_entity_decode($abstract, ENT_QUOTES | ENT_HTML5, 'UTF-8');

        // Keep line breaks
        $abstract = strip_tags($abstract, '<br><p>');
        $abstract = str_replace(
            ['<br>', '<br/>', '<p>', '</p>'],
            "\n",
            $abstract
        );

        // Optional: clean extra spaces & blank lines
        $abstract = preg_replace("/[ \t]+/", ' ', $abstract);
        $abstract = preg_replace("/\n{2,}/", "\n\n", $abstract);
        $abstract = trim($abstract);

        $templateProcessor->setValue('abstract', $abstract);

        
        //$templateProcessor->setValue('abstract', nl2br(htmlspecialchars($submission->abstract)));

        // Keywords
        $keywordsData = json_decode($submission->keywords, true);
        $keywordsList = [];
        if (!empty($keywordsData['keywords'])) {
            foreach ($keywordsData['keywords'] as $keyword) {
                if (!empty($keyword)) {
                    $keywordsList[] = trim($keyword);
                }
            }
        }
        $keywordsString = !empty($keywordsList) ? implode('; ', $keywordsList) . '.' : '(Include 3-5 Keywords)';
        $templateProcessor->setValue('keywords', $keywordsString);

        // Acknowledgements
        $templateProcessor->setValue('acknowledgements', $submission->acknowledgements ?? '');

        // Insert presenting author photo (if available)
        if (!empty($presentingPhoto)) {
            // $presentingPhoto is now relative to storage/app/public
            $relativePath = Str::replaceFirst('/storage/', '', $presentingPhoto);
            $localPath = storage_path('app/public/' . $relativePath);
            //$localPath = storage_path('app/public/' . $presentingPhoto);

            \Log::info('Processing presenting author photo', [
                'presentingPhoto' => $presentingPhoto,
                'localPath' => $localPath,
                'file_exists' => file_exists($localPath),
            ]);

            if (file_exists($localPath)) {
                $templateProcessor->setImageValue('author_photo', [
                    'path' => $localPath,
                    'width' => 200,
                    'height' => 250,
                    'ratio' => true,
                ]);
                \Log::info('Author photo set in template', [
                    'author_index' => $index ?? null,
                    'localPath' => $localPath,
                ]);
            } else {
                $templateProcessor->setValue('author_photo', 'Photo file not found');
                \Log::warning('Author photo file not found', [
                    'author_index' => $index ?? null,
                    'expected_path' => $localPath,
                ]);
            }
        } else {
            $templateProcessor->setValue('author_photo', 'No photo provided');
            \Log::info('No presenting author photo provided', [
                'author_index' => $index ?? null,
            ]);
        }
        
        // Insert graphical abstract
        if ($submission->abstract_file && file_exists(storage_path('app/public/' . $submission->abstract_file))) {
            $templateProcessor->setImageValue('graphical_abstract', [
                'path'   => storage_path('app/public/' . $submission->abstract_file),
                'width'  => 250,
                'height' => 150,
                'ratio'  => true,
            ]);
        } else {
            $templateProcessor->setValue('graphical_abstract', 'No image provided');
        }

        // Save the generated file
        $fileName = 'Abstract-' . $submission->registernumber . '.docx';
        $savePath = storage_path('app/public/' . $fileName);
        $templateProcessor->saveAs($savePath);

        return response()->download($savePath)->deleteFileAfterSend(true);
    }

     function intToSuperscript(int $n): string {
            $map = ['0'=>'⁰','1'=>'¹','2'=>'²','3'=>'³','4'=>'⁴','5'=>'⁵','6'=>'⁶','7'=>'⁷','8'=>'⁸','9'=>'⁹'];
            $s = (string)$n;
            $out = '';
            foreach (str_split($s) as $c) {
                $out .= $map[$c] ?? $c;
            }
            return $out;
        }


    function revoke($id)
    {
        $abstract = AbstractSubmission::findOrFail($id);
        $abstract->status_id = 24; // Or use your status ID like 3
        $abstract->save();
        return redirect()->back()->with('success', 'Submission revoked successfully.');
    } 


     public function userAbstractEdit($id)
{
    $submission = AbstractSubmission::findOrFail($id);

    $subjectAreas = SubjectArea::all();
    $events = Event::where('status', 1)->orderBy('sequence', 'asc')->get();
    $modes = Mode::where('status', 'active')->orderBy('sequence', 'asc')->get();
    $topics = TopicCongress::where('event_id', $submission->event_id)->where('status', 1)->get();

    // Decode authors JSON safely
    $oldAuthors = json_decode($submission->authors, true)['authors'] ?? [];

    // Decode keywords if needed
    $oldKeywords = json_decode($submission->keywords, true)['keywords'] ?? [];

    $researchFields = ResearchField::where('subject_area_id', $submission->subject_area_id)->get();

    $themes = Theme::where('topic_congress_id', $submission->topic_congress_id)->where('status', 1)->get();

    return view('abstract.user-edit', compact(
        'submission',
        'subjectAreas',
        'events',
        'modes',
        'oldAuthors',
        'oldKeywords',
        'researchFields',
        'topics',
        'themes'
    ));
}


    // Update submission
    public function userAbstractUpdate(Request $request, $id)
    {
        $submission = AbstractSubmission::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $validated = $request->validate([
            'event_id' => 'required',
            'topic_congress_id' => 'required',
            'theme_id' => 'required',
            'mode_id' => 'required',
            'abstract_title' => 'required|string|max:50',
            'abstract' => [
                'required',
                'string',
                function ($attribute, $value, $fail) {
                    $value = preg_replace('/[\r\n]+/', ' ', trim($value));
                    $value = preg_replace('/\s+/', ' ', $value);
                    $words = preg_split('/\s+/', $value);
                    $wordCount = count($words);
                    if ($wordCount > 500) {
                        $fail('The ' . $attribute . ' field must not be greater than 500 words. Currently, there are ' . $wordCount . ' words.');
                    }
                },
            ],
            'keywords' => 'nullable|array',
            'abstract_file' => 'nullable|file|image|max:10240',
            'authors' => 'required|array|min:1',
            'authors.*.first_name' => 'required|string',
            'authors.*.last_name' => 'required|string',
            'authors.*.email' => 'required|email',
            'authors.*.presenting' => 'nullable',
            'authors.*.affiliations' => 'required|array|min:1',
            'authors.*.affiliations.*' => 'required|string',
            'authors.*.biography' => 'required|string',
            'author_approval' => 'required|accepted',
            'copyright' => 'required|accepted',
            'author_attend' => 'required|accepted',
            'data_protection' => 'nullable'
        ]);

        // File upload: if new file provided, delete old and store new
        if ($request->hasFile('abstract_file')) {
            if ($submission->abstract_file && Storage::disk('public')->exists($submission->abstract_file)) {
                Storage::disk('public')->delete($submission->abstract_file);
            }
            $abstractFile = $request->file('abstract_file')->store('abstracts', 'public');
        } else {
            $abstractFile = $submission->abstract_file;
        }

        // Process authors array and handle optional author photos
        $processedAuthors = $this->processAuthorsData($validated['authors'], $request);

        // Update the submission (keep the same registernumber)
        $submission->update([
            'event_id' => $request->event_id,
            'subject_area_id' => $request->subject_area_id ?? $submission->subject_area_id,
            'research_field_id' => $request->research_field_id ?? $submission->research_field_id,
            'topic_congress_id' => $request->topic_congress_id ?? $submission->topic_congress_id,
            'theme_id'=>$request->theme_id ?? $submission->theme_id,
            'mode_id' => $request->mode_id,
            'abstract_title' => $request->abstract_title,
            'abstract' => $request->abstract,
            'keywords' => json_encode(['keywords' => $validated['keywords'] ?? []]),
            'authors' => json_encode(['authors' => $processedAuthors]),
            'abstract_file' => $abstractFile,
            // Reset status to pending review (we chose to reset after edit)
            'status_id' => 1,
            'copyright' => $request->copyright,
            'author_attend' => $request->author_attend,
            'data_protection' => $request->data_protection
        ]);

        // Sync research directions if the relationship exists and directions supplied
        $directions = $request->input('directions', []);
        if (method_exists($submission, 'researchDirections')) {
            $submission->researchDirections()->sync($directions);
        }

        // Resend emails to submitting user + all authors
        $user = Auth::user();
        $events = Event::where('id', $request->event_id)->first();
        $eventname = $events->name ?? '';
        $subject = "Updated Abstract Submission - " . $eventname;
        $bccEmails = [env('MAIL_BCC', 'iaamsweden20@gmail.com')];
        $fromEmail = env('MAIL_FROM_EMAIL', 'support@iaamonline.org');
        $fromName = env('MAIL_FROM_NAME', 'IAAM Delegates Portal');
        $registerurl = $events->url ?? '';
        $paper_title = $request->abstract_title;
        $registernumber = $submission->registernumber;
        $emailBannerUrl = isset($events->emailbannerurl) ? "https://register.iaamonline.org/storage/" . $events->emailbannerurl : null;
        $footername = 'Program Manager';
        $footerlink = $events->url ?? '';

        // Send updated submission mail to submitting user
        Mail::to($user->email)->send(new AbstractSubmissionMail(
            $user,
            $subject,
            $bccEmails,
            $fromEmail,
            $fromName,
            $registerurl,
            $emailBannerUrl,
            $eventname,
            $paper_title,
            $registernumber,
            $footername,
            $footerlink
        ));

        // Send email to each author
        foreach ($processedAuthors as $author) {
            if (!empty($author['email']) && filter_var($author['email'], FILTER_VALIDATE_EMAIL)) {
                Mail::to($author['email'])->send(new AuthorSubmissionMail(
                    $user,
                    $author,
                    $subject,
                    $bccEmails,
                    $fromEmail,
                    $fromName,
                    $registerurl,
                    $emailBannerUrl,
                    $eventname,
                    $paper_title,
                    $registernumber,
                    $footername,
                    $footerlink
                ));
            }
        }
         return redirect()->route('abstract.thankyou', [
                'registernumber' => $submission->registernumber,
                'event_id' => $submission->event_id,
            ])->with('success', 'Abstract updated successfully');
        //return redirect()->route('user-abstracts-index')->with('success', 'Abstract updated and confirmation emails sent.');

        //return redirect()->route('abstract.manage')->with('success', 'Abstract updated and confirmation emails sent.');
    }

}