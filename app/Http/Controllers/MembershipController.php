<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Membership;
use App\Models\Nomination;
use Illuminate\Support\Carbon;
use League\Csv\Writer;
use Symfony\Component\HttpFoundation\StreamedResponse;
use App\Models\MembershipStatus;
use App\Mail\MembershipStatusMail;
use App\Models\Country;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;

class MembershipController extends Controller
{ß
    // Save email to unsubscribed table
    public function storeold(Request $request)
    {
    
       
    
        // $request->validate([
        //     'lastname' => 'required',
        //     'firstname' => 'required',
        //     'title' => 'required',
        //     'gender' => 'required',
        //     'email' => 'required',
        //     'date_of_birth' => 'required',
        //     'category_of_membership' => 'required',
        //     'subject_area' => 'required',
        //     'current_position' => 'required',
        //     'affiliation' => 'required',
        //     'highest_qualification' => 'required',
        //     'orcid' => 'required',
        //     'researcher_id' => 'required',
        //     'scopus_id' => 'required',
        //     'google_scholar_url' => 'required',
        //     'h_index' => 'required',
        //     'number_of_publications' => 'required',
        //     'research_interest' => 'required',
        //     'achievements' => 'required',
        //     'five_key_publications' => 'required',
        //     'motivation_letter' => 'required',
        //     'web_page' => 'required',
        //     'city' => 'required',
        //     'country' => 'required',
        // ]);

        // Create record in unsubscribed table
        Membership::create([
            'email' => $request->email,
            'lastname' => $request->lastname,
            'firstname' => $request->firstname,
            'title' => $request->title,
            'gender' => $request->gender,
            'date_of_birth' => $request->date_of_birth,
            'category_of_membership' => $request->category_of_membership,
            'subject_area' => $request->subject_area,
            'other_subject_area' => $request->other_subject_area,
            'current_position' => $request->current_position,
            'affiliation' => $request->affiliation,
            'highest_qualification' => $request->highest_qualification,
            'orcid' => $request->orcid,
            'researcher_id' => $request->researcher_id,
            'scopus_id' => $request->scopus_id,
            'google_scholar_url' => $request->google_scholar_url,
            'h_index' => $request->h_index,
            'number_of_publications' => $request->number_of_publications,
            'research_interest' => $request->research_interest,
            'achievements' => $request->achievements,
            'five_key_publications' => $request->five_key_publications,
            'motivation_letter' => $request->motivation_letter,
            'web_page' => $request->web_page,
            'city' => $request->city,
            'country' => $request->country,
            'type' => $request->type,
            'created_time' => Carbon::now()
        ]);

        return response()->json(
            ['message' => 'Membership added successfully'], 201);
    }

    public function index(Request $request)
    {
        $query = Membership::with(['membershipstatus']);
        if ($request->filled('email')) {
            $query->where('email', $request->email);
        }
        $memberships=$query->orderBy('id', 'DESC')->paginate(perPage: 50);
        return view('membership.index', compact('memberships'));
    }

    public function nomination(Request $request)
    {
        // Start the query for Nomination model
        $query = Nomination::query();
        
        // Apply the filter if an email is provided in the request
        if ($request->filled('email')) {
            $query->where('email', $request->email);
        }
        
        // Get the paginated results, ordered by id descending
        $memberships = $query->orderBy('id', 'DESC')->paginate(50);
        
        // Return the view with the paginated memberships
        return view('membership.nomination', compact('memberships'));
   }

    public function membershipForm()
    {
        $countries = Country::all();
        $user = Auth::user();
        return view('membership.form', compact('countries', 'user'));
    }

    public function nominationForm()
    {
        $countries = Country::all();
        $user = Auth::user();
        return view('membership.nomination-form', compact('countries', 'user'));
    }

    public function storeMembershipForm(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'title' => 'required|in:Mr,Ms,Dr,Prof',
                'first_name' => 'required|string|max:255',
                'last_name' => 'required|string|max:255',
                'date_of_birth' => 'required|date|before:today',
                'gender' => 'required|in:Male,Female,Other',
                'email' => 'required|email|max:255',
                'alternative_email' => 'nullable|email|max:255|different:email',
                'country' => 'required|exists:countries,id',
                'work_phone' => 'nullable|string|max:20',
                'category' => 'required|string|in:academic-member,associate-fellow-member,corporate-member,fellow-member,student-member',
                'subject_area' => 'required|string|max:255',
                'other_subject_area' => 'required_if:subject_area,Other|nullable|string|max:255',
                'current_position' => 'required|string|max:255',
                'academic_affiliation' => 'required|string|max:255',
                'city' => 'required|string|max:255',
                'academic_country' => 'required|exists:countries,id',
                'website' => 'nullable|url|max:255',
                'orcid' => 'nullable|string|max:50',
                'researcher_id' => 'nullable|string|max:50',
                'scopus_id' => 'nullable|string|max:50',
                'google_scholar' => 'nullable|url|max:255',
                'h_index' => 'nullable|integer|min:0',
                'publications' => 'nullable|integer|min:0',
                'research_interest' => 'nullable|string|max:300',
                'research_summary' => 'nullable|string|max:300',
                'achievements' => 'nullable|string|max:300',
                'key_publications' => 'nullable|string|max:300',
                'motivation_letter' => 'nullable|string|max:300',
                'terms' => 'required|accepted',
            ]);

            if ($validator->fails()) {
                return redirect()->back()
                    ->withErrors($validator)
                    ->withInput();
            }

            $membershipData = [
                'title' => $request->title,
                'firstname' => $request->first_name,
                'lastname' => $request->last_name,
                'date_of_birth' => $request->date_of_birth,
                'gender' => $request->gender,
                'email' => $request->email,
                'category_of_membership' => $request->category,
                'subject_area' => $request->subject_area,
                'other_subject_area' => $request->subject_area == 'Other' ? $request->other_subject_area : null,
                'current_position' => $request->current_position,
                'affiliation' => $request->academic_affiliation,
                'web_page' => $request->website,
                'city' => $request->city,
                'country' => $request->academic_country,
                'orcid' => $request->orcid,
                'researcher_id' => $request->researcher_id,
                'scopus_id' => $request->scopus_id,
                'google_scholar_url' => $request->google_scholar,
                'h_index' => $request->h_index,
                'number_of_publications' => $request->publications,
                'research_interest' => $request->research_interest,
                'achievements' => $request->achievements,
                'five_key_publications' => $request->key_publications,
                'motivation_letter' => $request->motivation_letter,
                'created_time' => now(),
                'membership_status_id' => 1, 
            ];

            $membership = Membership::create($membershipData);
            return redirect()->back()->with('success', 'Your membership application has been submitted successfully!');

        } catch (\Exception $e) {
            Log::error('Error submitting membership form: ' . $e->getMessage());
            
            return redirect()->back()
                ->with('error', 'An error occurred while submitting your application. Please try again later.')
                ->withInput();
        }
    }

    public function storeNominationForm(Request $request)
    {
        $validator = Validator::make($request->all(), [
            // Personal Information
            'title' => 'required|in:Mr,Ms,Dr,Prof',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'date_of_birth' => 'required|date',
            'gender' => 'required|in:Male,Female,Other',
            'work_email' => 'required|email|max:255',
            'alternative_email' => 'nullable|email|max:255',
            'country' => 'required|string|max:255',
            'country_code' => 'nullable|string|max:10',
            'work_phone' => 'nullable|string|max:20',
            'category' => 'required|string|max:255',
            'subject_area' => 'required|string|max:255',
            'other_subject_area' => 'nullable|string|max:255|required_if:subject_area,Other',
            
            // Academic Information
            'current_position' => 'required|string|max:255',
            'affiliation' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'country_of_affiliation' => 'required|string|max:255',
            'website' => 'nullable|url|max:255',
            'orcid' => 'nullable|string|max:255',
            'researcher_id' => 'nullable|string|max:255',
            'scopus_id' => 'nullable|string|max:255',
            'google_scholar' => 'nullable|url|max:255',
            'h_index' => 'nullable|numeric',
            'publications_count' => 'nullable|numeric',
            'research_interest' => 'nullable|string|max:300',
            'research_summary' => 'nullable|string|max:300',
            'achievements' => 'nullable|string|max:300',
            'publications' => 'nullable|string|max:300',
            'motivation_letter' => 'nullable|string|max:300',
            
            // Terms
            'terms' => 'required|accepted',
            
            // Nominator Information
            'nominator_title' => 'required|in:Mr,Ms,Dr,Prof',
            'nominator_name' => 'required|string|max:255',
            'nominator_email' => 'required|email|max:255',
            'nominator_affiliation' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $nomination = new Nomination();
            
            $nomination->title = $request->title;
            $nomination->firstname = $request->first_name;
            $nomination->lastname = $request->last_name;
            $nomination->date_of_birth = $request->date_of_birth;
            $nomination->gender = $request->gender;
            $nomination->email = $request->work_email;
            $nomination->category_of_nomination = $request->category;
            $nomination->subject_area = $request->subject_area;
            $nomination->other_subject_area = $request->other_subject_area;
            $nomination->current_position = $request->current_position;
            $nomination->affiliation = $request->affiliation;
            $nomination->city = $request->city;
            $nomination->country = $request->country;
            $nomination->web_page = $request->website;
            $nomination->orcid = $request->orcid;
            $nomination->researcher_id = $request->researcher_id;
            $nomination->scopus_id = $request->scopus_id;
            $nomination->google_scholar_url = $request->google_scholar;
            $nomination->h_Index = $request->h_index;
            $nomination->number_of_publications = $request->publications_count;
            $nomination->research_interest = $request->research_interest;
            $nomination->achievements = $request->achievements;
            $nomination->five_key_publications = $request->publications;
            $nomination->motivation_letter = $request->motivation_letter;
            
            $nomination->your_name_as_nominator = $request->nominator_name;
            $nomination->your_email = $request->nominator_email;
            $nomination->your_affiliation = $request->nominator_affiliation;
            $nomination->created_time = now();
            $nomination->save();
            
            return redirect()->back()
                ->with('success', 'Your nomination has been successfully submitted.');
                
        } catch (\Exception $e) {
            Log::error('Error saving nomination: ' . $e->getMessage());
            
            return redirect()->back()
                ->with('error', 'There was an error submitting your nomination. Please try again.')
                ->withInput();
        }
    }
    
    public function export(Request $request)
    {
        $abstracts = Membership::orderBy('id', 'DESC')->get();
            //->filter($request->all()) // Assuming you have a local scope or method to handle filtering
        $csv = Writer::createFromString('');
        $csv->insertOne(['Title','First Name','Last Name','Email','Affiliation','Country','Date Of Birth','Category of Membership','Subject Area','Current Position','Registration Date']);
        foreach ($abstracts as $abstract) {
            $csv->insertOne([
                $abstract->title, 
                $abstract->firstname, 
                $abstract->lastname,
                $abstract->email,
                $abstract->affiliation,
                $abstract->country,
                $abstract->date_of_birth,
                $abstract->category_of_membership,
                $abstract->subject_area,
                $abstract->current_position,
                $abstract->created_time
            ]);
        }

        $response = new StreamedResponse(function () use ($csv) {
            echo $csv;
        });

        $response->headers->set('Content-Type', 'text/csv');
        $response->headers->set('Content-Disposition', 'attachment; filename="membership.csv"');

        return $response;
    }
    

    public function exportnomination(Request $request)
    {
        $abstracts = Nomination::orderBy('id', 'DESC')->get();
            //->filter($request->all()) // Assuming you have a local scope or method to handle filtering
            
        $csv = Writer::createFromString('');
        $csv->insertOne(['Title','First Name','Last Name','Email','Affiliation','Country','Date Of Birth','Category of Membership','Subject Area','Current Position','Other Subject Area','Your Affiliation','City','Web Page','Orcid','Researcher Id','Scopus Id','Google Scholar URL','H Index','Number of Publications','Research Interest','Achievements','Five Key Publications','Motivation Letter','Nomination Status','In Unsubscribed','In Events 2024','Scopus','Internal Data','Events Attended','Iaam Citations','Firstname Scopus','lastname Scopus','Affiliation Scopus','Country Scopus','Highest Hindex','Highest Hindex Year','Ranking','NominationStatus','DecisionDate','First Reminder','Second Reminder','Registration Date']);

        foreach ($abstracts as $abstract) {
            $csv->insertOne([
                $abstract->title, 
                $abstract->firstname, 
                $abstract->lastname,
                $abstract->email,
                $abstract->affiliation,
                $abstract->country,
                $abstract->date_of_birth,
                $abstract->category_of_nomination,
                $abstract->subject_area,
                $abstract->current_position,
                $abstract->other_subject_area,
                $abstract->your_affiliation,
                $abstract->city,
                $abstract->web_page,
                $abstract->orcid,
                $abstract->researcher_id,
                $abstract->scopus_id,
                $abstract->google_scholar_url,
                $abstract->h_Index,
                $abstract->number_of_publications,
                $abstract->research_interest,
                $abstract->achievements,
                $abstract->five_key_publications,
                $abstract->motivation_letter,
                $abstract->nomination_status,
                $abstract->in_unsubscribed,
                $abstract->in_events_2024,
                $abstract->in_scopus,
                $abstract->in_internal_data,
                $abstract->in_events_attended,
                $abstract->iaam_citations,
                $abstract->firstname_scopus,
                $abstract->lastname_scopus,
                $abstract->affiliation_Scopus,
                $abstract->country_Scopus,
                $abstract->highest_hindex,
                $abstract->highest_hindex_year,
                $abstract->ranking,
                $abstract->nomination_status,
                $abstract->decision_date,
                $abstract->first_reminder,
                $abstract->second_reminder,
                $abstract->created_time
            ]);
        }

        $response = new StreamedResponse(function () use ($csv) {
            echo $csv;
        });

        $response->headers->set('Content-Type', 'text/csv');
        $response->headers->set('Content-Disposition', 'attachment; filename="nomination.csv"');

        return $response;
    }

    public function destroy($id)
    {
        // Find the membership by ID
        $membership = Membership::findOrFail($id);

        // Delete the membership
        $membership->delete();

        // Redirect back with a success message
        return redirect()->route('membership.index')->with('success', 'Membership deleted successfully.');
    }


    public function destroyNomation($id)
    {
        // Find the membership by ID
        $membership = Nomination::findOrFail($id);

        // Delete the membership
        $membership->delete();

        // Redirect back with a success message
        return redirect()->route('nomination.index')->with('success', 'Nomination deleted successfully.');
    }

    
    public function setstatusmembership($id)
    {
        $allStatuses = MembershipStatus::all();
        $abstract = Membership::findOrFail($id);
        $membership_fee=$abstract->membership_fee;
        $subject = $abstract->category_of_membership." Approval of International Association of Advanced Materials";
        $title = $abstract->abstract_title;
        $editor_content = '<p style="text-align: justify;font-family: arial;font-size: 12px;">We are delighted to inform you that your application for '.$abstract->category_of_membership.' of the International Association of Advanced Materials (IAAM) has been approved!</p>
                        <p style="text-align: justify;font-family: arial;font-size: 12px;">To confirm your membership and activate your benefits, we kindly request you to complete the payment of the three-year membership fee.</p>
                        <p style="text-align: justify;font-family: arial;font-size: 12px;"><b>How do I settle the invoice?</b></p>
                        <p style="text-align: justify;font-family: arial;font-size: 12px;">You have multiple options to pay your invoice. Payments can be made online via credit/debit card or PayPal at https://gateway.iaamonline.org/. Alternatively, you can opt for a bank transfer using the details provided in the attached invoice.</p>
                        <p style="text-align: justify;font-family: arial;font-size: 12px;">Once your payment is confirmed, we will promptly send you a receipt along with your official IAAM '.$abstract->category_of_membership.' Certificate. This will grant you access to IAAM’s exclusive resources, events, and opportunities to collaborate with global experts.</p>    
                        <p style="text-align: justify;font-family: arial;font-size: 12px;">We look forward to welcoming you to the IAAM community and working together to advance materials science and technology for sustainable future!</P>';
        // // Return the view with the status data
        return view('membership.setstatus', compact('membership_fee','id', 'allStatuses', 'subject', 'editor_content','abstract'));
    }

    public function sendcertificate($id)
    {
        $allStatuses = MembershipStatus::all();
        $abstract = Membership::findOrFail($id);
        $membership_fee=$abstract->membership_fee;
        $subject = $abstract->category_of_membership." Approval of International Association of Advanced Materials";
        $title = $abstract->abstract_title;
        $editor_content = '<p style="text-align: justify;font-family: arial;font-size: 12px;">We are delighted to inform you that your application for '.$abstract->category_of_membership.' of the International Association of Advanced Materials (IAAM) has been approved!</p>
                        <p style="text-align: justify;font-family: arial;font-size: 12px;">To confirm your membership and activate your benefits, we kindly request you to complete the payment of the three-year membership fee.</p>
                        <p style="text-align: justify;font-family: arial;font-size: 12px;"><b>How do I settle the invoice?</b></p>
                        <p style="text-align: justify;font-family: arial;font-size: 12px;">You have multiple options to pay your invoice. Payments can be made online via credit/debit card or PayPal at https://gateway.iaamonline.org/. Alternatively, you can opt for a bank transfer using the details provided in the attached invoice.</p>
                        <p style="text-align: justify;font-family: arial;font-size: 12px;">Once your payment is confirmed, we will promptly send you a receipt along with your official IAAM '.$abstract->category_of_membership.' Certificate. This will grant you access to IAAM’s exclusive resources, events, and opportunities to collaborate with global experts.</p>    
                        <p style="text-align: justify;font-family: arial;font-size: 12px;">We look forward to welcoming you to the IAAM community and working together to advance materials science and technology for sustainable future!</P>';
        // // Return the view with the status data
        return view('membership.sendcertificate', compact('membership_fee','id', 'allStatuses', 'subject', 'editor_content','abstract'));
    }

    public function updatecertificate(Request $request){
         // Validate the incoming request
         $request->validate([
            'editor_content' => 'required|string',
        ]);

        $content = $request->input('editor_content');
        
        // Handle file upload
        $attachmentPath = null;
        $abstract = Membership::findOrFail($request->id);
        // Generate and store PDF if needed
        
        // Get the current month and day
        $currentMonth = date('m');  // This gets the current month (01-12)
        $currentDay = date('d');    // This gets the current day (01-31)

        // Build the string
        //$formattedString = 'IAAM/MEM' . str_pad($abstract->id, 2, '0', STR_PAD_LEFT) . '/' . $currentMonth . '-' . $currentDay;
       
        $abstract->membership_status_id = 7;
        $abstract->statusdate = now(); // Set current date and time as statusdate
        $abstract->save();
        $user=$abstract->title.' '.$abstract->firstname.' '.$abstract->lastname;
        $subject=$request->subject;
        
        $bccEmails = [env('MAIL_BCC', 'iaamsweden20@gmail.com')];
        $fromEmail = env("MAIL_FROM_EMAIL", "support@iaamonline.org");
        $fromName = env("MAIL_FROM_NAME", "Membership, International Association of Advanced Materials");

        
        if ($request->send_attachment) {
            $this->membergenerateCertificate($request->id);
            $fileName = 'Certificate_' . $request->id . '.pdf';
            $filePath = storage_path('app/pdf/certificate/' . $fileName);
            $attachmentPath = $filePath;
        }
        // Send email if requested
        if ($request->send_email) {
            try {
               
                $paper_title = $abstract->abstract_title;
                $registernumber = $abstract->registernumber;
                $emailBannerUrl = "https://register.iaamonline.org/img/emailHeaderBanner/mermbership.jpg";
                //$request->send_email
              // Mail::to('gaurav.rai39@gmail.com')->send(new MembershipStatusMail($user, subject: $subject, $bccEmails, $fromEmail, $fromName, $registerurl, $emailBannerUrl, $eventname, $paper_title, $registernumber, $footername, $footerlink, $attachmentPath,$content,$currentStatus));
                Mail::to($request->send_email)->send(new MembershipStatusMail($user, $subject, $bccEmails, $fromEmail, $fromName, "",$emailBannerUrl,"", $paper_title, $registernumber, "", "", $attachmentPath,$content,""));
                return redirect()->route('membership.index')->with('success', 'The usersubmission has been updated.');
            } catch (\Exception $e) {
                // Log the error
                \Log::error('Email sending failed: '.$e->getMessage());
            
                // Optionally, display a user-friendly message
                return redirect()->back()->with('error', 'There was an issue sending the email. Please try again later.');
            }
           
        }else{
            return redirect()->route('membership.index')->with('success', 'Invoice Send Sucessfully.');
        }
    }

    public function updateStatus(Request $request)
    {

        // Validate the incoming request
        $request->validate([
            'editor_content' => 'required|string',
        ]);

        // Handle file upload
        $attachmentPath = null;
        $abstract = Membership::findOrFail($request->id);
        // Generate and store PDF if needed
        $abstract->membership_fee= $request->membership_fee;
        // Get the current month and day
        $currentMonth = date('m');  // This gets the current month (01-12)
        $currentDay = date('d');    // This gets the current day (01-31)

        // Build the string
        $formattedString = 'IAAM/MEM' . str_pad($abstract->id, 2, '0', STR_PAD_LEFT) . '/' . $currentMonth . '-' . $currentDay;
        $abstract->ir_number=$formattedString;
        $abstract->membership_status_id = $request->status;
        $abstract->statusdate = now(); // Set current date and time as statusdate
        $abstract->save();
        $user=$abstract->title.' '.$abstract->firstname.' '.$abstract->lastname;

        $membership = Membership::with(['membershipstatus'])->findOrFail($request->id);

        $subject='IAAM '.$membership->membershipstatus->name." Application Approval & Next Steps";
        

        $content ='<p style="text-align: justify;font-family: arial;font-size: 12px;">We are pleased to inform you that your IAAM '.$membership->membershipstatus->name.' application has been approved for an initial two-year term. Thank you for your interest in IAAM and your commitment to advanced materials.</p>
                   <p style="text-align: justify;font-family: arial;font-size: 12px;">Please settle the attached invoice by 15 February 2025 to confirm your membership. Your official membership certificate will be issued within two weeks of receiving your payment.</p>
                   <p style="text-align: justify;font-family: arial;font-size: 12px;">Below is an overview of the key benefits of IAAM membership based on your membership category</p>
                   <p style="text-align: justify;font-family: arial;font-size: 12px;">As an '.$membership->membershipstatus->name.', you gain access to:';
       
        if ($request->status == 2) {
        $content .= '<ul style="font-family: arial;font-size: 12px;">
                        <li>Academic Collaboration: Connect with researchers, educators, and professionals in multidisciplinary fields to foster collaborative projects, including potentially establishing an IAAM Chapter on your campus.</li>
                        <li>Publication & Dissemination: Contribute to IAAM journals and conference proceedings, thereby reaching a global audience.</li>
                        <li>Conference Opportunities: Session organizers, invited lecturers, and symposium chairs at IAAM assemblies and congresses receive priority consideration.</li>
                        <li>Professional Growth: Participate in exclusive workshops, mentorship programs, and advanced training sessions tailored for academic leaders.</li>
                        <li>Nomination for Recognition and Awards: Become eligible to be nominated—or nominate colleagues—for prestigious IAAM recognitions, including medals, fellowships, and special honors.</li>
                    </ul>';
        }

        if($request->status==3){
            $content .= '<ul style="font-family: arial;font-size: 12px;">
                    <li>Advisory & Leadership Roles: There is an opportunity to serve on IAAM’s scientific committees, editorial boards, and strategic task forces in an early and mid-career future leadership role.</li>
                    <li>Global Visibility: Associate Fellow status is prominently recognized at IAAM assemblies and in official publications.</li>
                    <li>Networking Opportunities: Priority seating at special networking functions, invitation-only sessions, and collaboration roundtables.</li>
                    <li>Conference Opportunities: Priority consideration for session organizers, invited lecturers, and symposium chairs at IAAM events.</li>
                    <li>Nomination for Recognition and Awards: Eligibility for a broad range of IAAM honors, including medals, fellowships, and special accolades.</li>
                </ul>';
        }

        
        if($request->status == 4) {
            $content .= '<ul style="font-family: arial;font-size: 12px;">
                             <li>Business Networking: Connect with leading universities, research institutes, and other industry players to foster strategic partnerships and technology transfer.</li>
                             <li>Market Visibility: Showcase your company’s innovations in IAAM marketing channels, including congresses, newsletters, and industry bulletins.</li>
                             <li>Thought Leadership & Insights: Contribute to corporate forums, workshops, and panel discussions on emerging trends and market opportunities.</li>
                             <li>Talent Acquisition & Development: Access top-tier researchers, engineers, and scientists worldwide. Participate in specialized hiring events and mentorship programs.</li>
                             <li>Conference Opportunities: Priority consideration for organizing sessions, delivering invited lectures, or chairing symposia at IAAM gatherings.</li>
                             <li>Nomination for Recognition and Awards: Eligibility for IAAM’s prestigious medals, fellowships, and honorary recognitions.</li>
                         </ul>';
        }

        if($request->status == 5) {
            $content .= '<ul style="font-family: arial;font-size: 12px;">
                             <li>High-Level Advisory & Leadership Roles: You may be invited to serve on IAAM’s scientific committees, editorial boards, and strategic task forces.</li>
                             <li>Expanded Global Visibility: Your Fellowship status will be prominently recognized at IAAM assemblies and in official publications.</li>
                             <li>Exclusive Networking Opportunities: Priority seating at VIP networking functions, invitation-only sessions, and collaboration roundtables with fellow experts.</li>
                             <li>Influential Mentorship Programs: Opportunities to mentor emerging scientists and offer guidance to the next generation of materials researchers.</li>
                             <li>Conference Opportunities: Priority consideration for session organizers, invited lecturers, or symposium chairs at IAAM assemblies and congresses.</li>
                             <li>Nomination for Recognition and Awards: Through your membership, you can be nominated—or nominate deserving colleagues—for a wide range of IAAM recognitions and awards, including prestigious medals, fellowships, and special honors.</li>
                         </ul>';
        }


        if($request->status == 6) {
            $content .= '<ul style="font-family: arial;font-size: 12px;">
                             <li>Networking & Mentorship: Connect with internationally renowned scientists and industry leaders for valuable guidance.</li>
                             <li>Reduced Registration Fees: Enjoy discounted rates for IAAM events, workshops, and advanced training programs.</li>
                             <li>Access to IAAM Resources: Stay updated with the latest advancements through IAAM journals, publications, and digital platforms.</li>
                             <li>Presentation & Publication Opportunities: Present research at IAAM assemblies and potentially publish in peer-reviewed journals and proceedings.</li>
                         </ul>';
        }
        
        $content .='<p style="text-align: justify;font-family: arial;font-size: 12px;">Please contact us if you have any questions about your membership, invoice, or payment process. We look forward to your active participation in IAAM`s global community.</p>';
        


        $bccEmails = [env('MAIL_BCC', 'iaamsweden20@gmail.com')];
        $fromEmail = env("MAIL_FROM_EMAIL", "support@iaamonline.org");
        $fromName = env("MAIL_FROM_NAME", "Membership, International Association of Advanced Materials");

        
        if ($request->send_attachment) {
            $this->membergenerateInvoice($request->id);
            $fileName = 'Invoice_' . $request->id . '.pdf';
            $filePath = storage_path('app/pdf/invoice/' . $fileName);
            $attachmentPath = $filePath;
        }
        // Send email if requested
        if ($request->send_email) {
            try {
               
                $paper_title = $abstract->abstract_title;
                $registernumber = $abstract->registernumber;
                $emailBannerUrl = "https://register.iaamonline.org/img/emailHeaderBanner/mermbership.jpg";
                
                //Mail::to('gaurav.rai39@gmail.com')->send(new MembershipStatusMail($user, subject: $subject, $bccEmails, $fromEmail, $fromName, $registerurl, $emailBannerUrl, $eventname, $paper_title, $registernumber, $footername, $footerlink, $attachmentPath,$content,$currentStatus));
                Mail::to('gaurav.rai39@gmail.com')->send(new MembershipStatusMail($user, $subject, $bccEmails, $fromEmail, $fromName, "",$emailBannerUrl,"", $paper_title, $registernumber, "", "", $attachmentPath,$content,""));
                return redirect()->route('membership.index')->with('success', 'The usersubmission has been updated.');
            } catch (\Exception $e) {
                // Log the error
                \Log::error('Email sending failed: '.$e->getMessage());
            
                // Optionally, display a user-friendly message
                return redirect()->back()->with('error', 'There was an issue sending the email. Please try again later.');
            }
           
        }else{
            return redirect()->route('membership.index')->with('success', 'Invoice Send Sucessfully.');
        }
    }

    public function membergenerateCertificate($id){
        $registration = Membership::with(['membershipstatus'])->where('id',$id)->first();
        
        set_time_limit(120); // Increase execution 
        Log::info('PDF generation Invoice started.');
        //$abstract = Membership::with(['event', 'user', 'topicCongress', 'theme', 'mode', 'status'])->findOrFail($id);
       // $user = User::with(['Country'])->findOrFail($abstract->user_id);
        $currentDate = Carbon::now()->format('d/m/Y');
        $dateAfterFiveDays = Carbon::now()->addDays(14)->format('d/m/Y');
        // Get the current month and day
        $currentMonth = date('m');  // This gets the current month (01-12)
        $currentDay = date('d');    // This gets the current day (01-31)

        // Build the string
       // $formattedString = 'IAAM/MEM' . str_pad($registration->id, 2, '0', STR_PAD_LEFT) . '/' . $currentMonth . '-' . $currentDay;

        //$invitationbanner = storage_path('app/public/invitationBanner/mermbership.jpg');
        $data = [
            'name' => 'Saad ALjlil',
            'contribution' => 'Water Sustainability',
            'issueDate' => '20 December 2024',
            'place' => 'Ulrika, Sweden',
            'certificateNumber' => 'IAAM/AL-908/10-24',
        ];
        $invitationbanner = public_path('img/mermbership.jpg');
        $pdf = Pdf::loadView('pdf.certificate',$data);
        $pdf->setPaper('a4', 'landscape'); // Options: portrait or landscape
        //$pdf->setPaper([0, 0, 846.75, 595.5]); // Width: 846.75pt, Height: 595.5pt
        
       
         // Specify the filename
         $fileName = 'Certificate_' . $id . '.pdf';
         $filePath = 'pdf/certificate/' . $fileName;
         Storage::put($filePath, $pdf->output());
 
         Log::info('PDF generation Invoice saved successfully.');
 
        return $pdf->download($fileName);
    }

    public function membergenerateInvoice($id)
    {
        //$registration = Registration::findOrFail($id);
        $registration = Membership::with(['membershipstatus'])->where('id',$id)->first();

        
        set_time_limit(120); // Increase execution 
        Log::info('PDF generation Invoice started.');
        //$abstract = Membership::with(['event', 'user', 'topicCongress', 'theme', 'mode', 'status'])->findOrFail($id);
       // $user = User::with(['Country'])->findOrFail($abstract->user_id);
        $currentDate = Carbon::now()->format('d/m/Y');
        $dateAfterFiveDays = Carbon::now()->addDays(14)->format('d/m/Y');
        // Get the current month and day
        $currentMonth = date('m');  // This gets the current month (01-12)
        $currentDay = date('d');    // This gets the current day (01-31)

        // Build the string
       // $formattedString = 'IAAM/MEM' . str_pad($registration->id, 2, '0', STR_PAD_LEFT) . '/' . $currentMonth . '-' . $currentDay;
        $registration->registernumber=$registration->ir_number;
        $registration->total_price=$registration->membership_fee;
        $registration->total_price=$registration->membership_fee;
        $registration->reg_price=$registration->membership_fee;
        $registration->currency_type="EUR";
        $registration->invoice_type=2;
        //$invitationbanner = storage_path('app/public/invitationBanner/mermbership.jpg');
        $invitationbanner = public_path('img/mermbership.jpg');
        $pdf = Pdf::loadView('pdf.memregistration', compact('currentDate','invitationbanner','registration','dateAfterFiveDays'))->setPaper('a4');
       
         // Specify the filename
         $fileName = 'Invoice_' . $id . '.pdf';
         $filePath = 'pdf/invoice/' . $fileName;
         Storage::put($filePath, $pdf->output());
 
         Log::info('PDF generation Invoice saved successfully.');
 
        return $pdf->download($fileName);
    }


    public function membergeneratereceipt($id)
    {
        //$registration = Registration::findOrFail($id);
        $registration = Membership::with('membershipstatus')->where('id', $id)->first();
        set_time_limit(120); // Increase execution 
        Log::info('PDF generation Receipt started.');
        //$abstract = Membership::with(['event', 'user', 'topicCongress', 'theme', 'mode', 'status'])->findOrFail($id);
       // $user = User::with(['Country'])->findOrFail($abstract->user_id);
        $currentDate = Carbon::now()->format('d/m/Y');
        $dateAfterFiveDays = Carbon::now()->addDays(14)->format('d/m/Y');
        $registration->registernumber=$registration->ir_number;
        $registration->total_price=$registration->membership_fee;
        $registration->total_price=$registration->membership_fee;
        $registration->reg_price=$registration->membership_fee;
        $registration->currency_type="EUR";
        $registration->invoice_type=2;
        //$invitationbanner = storage_path('app/public/invitationBanner/mermbership.jpg');
        $invitationbanner = public_path('img/mermbership.jpg');
        $pdf = Pdf::loadView('pdf.memreceiptregistration', compact('currentDate','invitationbanner','registration','dateAfterFiveDays'))->setPaper('a4');
       
         // Specify the filename
         $fileName = 'Receipt_' . $id . '.pdf';
         $filePath = 'pdf/receipt/' . $fileName;
         Storage::put($filePath, $pdf->output());
 
         Log::info('PDF generation Receipt saved successfully.');
 
        return $pdf->download($fileName);
    }

    public function sendReceipt($id)
    {
        $allStatuses = MembershipStatus::all();
        $abstract = Membership::findOrFail($id);
        $subject = "Payment Confirmation and Membership Activation";
        $title = $abstract->abstract_title;
        $editor_content = '<p style="text-align: justify;font-family: arial;font-size: 12px;">Thank you for completing the payment for your IAAM Academic Membership. We are pleased to confirm that your payment for the three-year membership fee has been successfully received.</p>
                        <p style="text-align: justify;font-family: arial;font-size: 12px;">Your official IAAM Academic Member Certificate is attached to this email. With this membership, you now have access to IAAM’s exclusive resources, events, and opportunities to collaborate with global experts.</p>
                        <p style="text-align: justify;font-family: arial;font-size: 12px;">If you have any questions or require further assistance, please do not hesitate to contact us.</p>
                        <p style="text-align: justify;font-family: arial;font-size: 12px;">Welcome to the IAAM community! We look forward to your contributions to advancing materials science and technology for a sustainable future.</p>';
        // // Return the view with the status data
        return view('membership.sendreceipt', compact('id', 'allStatuses', 'subject', 'editor_content'));
    }


    public function updateReceipt(Request $request)
    {

        // Validate the incoming request
        $request->validate([
            'editor_content' => 'required|string',
        ]);

        $content = $request->input('editor_content');
        
        // Handle file upload
        $attachmentPath = null;
        $abstract = Membership::findOrFail($request->id);
        // Generate and store PDF if needed
       
        $abstract->membership_status_id = $request->status;
        $abstract->statusdate = now(); // Set current date and time as statusdate
        $abstract->save();
        $user=$abstract->title.' '.$abstract->firstname.' '.$abstract->lastname;
        $subject=$request->subject;
        
        $bccEmails = [env('MAIL_BCC', 'iaamsweden20@gmail.com')];
        $fromEmail = env("MAIL_FROM_EMAIL", "support@iaamonline.org");
        $fromName = env("MAIL_FROM_NAME", "Membership, International Association of Advanced Materials");

        
        if ($request->send_attachment) {
            $this->membergeneratereceipt($request->id);
            $fileName = 'Receipt_' . $request->id . '.pdf';
            $filePath = storage_path('app/pdf/receipt/' . $fileName);
            $attachmentPath = $filePath;
        }
        // Send email if requested
        if ($request->send_email) {
            try {
               
                $paper_title = $abstract->abstract_title;
                $registernumber = $abstract->registernumber;
                $emailBannerUrl = "https://register.iaamonline.org/img/emailHeaderBanner/mermbership.jpg";
                
              // Mail::to('gaurav.rai39@gmail.com')->send(new MembershipStatusMail($user, subject: $subject, $bccEmails, $fromEmail, $fromName, $registerurl, $emailBannerUrl, $eventname, $paper_title, $registernumber, $footername, $footerlink, $attachmentPath,$content,$currentStatus));
                Mail::to($abstract->email)->send(new MembershipStatusMail($user, $subject, $bccEmails, $fromEmail, $fromName, "",$emailBannerUrl,"", $paper_title, $registernumber, "", "", $attachmentPath,$content,""));
                return redirect()->route('membership.index')->with('success', 'Receipt Send Sucessfully.');
            } catch (\Exception $e) {
                // Log the error
                \Log::error('Email sending failed: '.$e->getMessage());
            
                // Optionally, display a user-friendly message
                return redirect()->back()->with('error', 'There was an issue sending the email. Please try again later.');
            }
           
        }else{
            return redirect()->route('membership.index')->with('success', 'Receipt Send Sucessfully!');
        }
    }


     public function store(Request $request)
    {
        $validated = $this->validateForm($request);

        $application = MembershipApplication::create([
            'membership_type' => $validated['membership_type'],
            'status' => 'submitted',
            'submitted_at' => now(),
        ]);

        ApplicantInformation::create([
            'application_id' => $application->id,
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'institution_name' => $validated['institution_name'] ?? null,
            'institution_type' => $validated['institution_type'] ?? null,
            'department' => $validated['department'] ?? null,
            'job_title' => $validated['job_title'] ?? null,
            'country' => $validated['country'] ?? null,
            'city' => $validated['city'] ?? null,
        ]);

        ProfessionalBackground::create([
            'application_id' => $application->id,
            'highest_qualification' => $validated['highest_qualification'] ?? null,
            'field_of_study' => $validated['field_of_study'] ?? null,
            'sector' => $validated['sector'] ?? null,
            'fields_of_expertise' => $validated['fields_of_expertise'] ?? [],
            'research_interests' => $validated['research_interests'] ?? null,
            'research_interests_word_count' => $this->countWords($validated['research_interests'] ?? ''),
        ]);

        if ($validated['membership_type'] === 'institutional') {
            InstitutionalEngagement::create([
                'application_id' => $application->id,
                'num_representatives' => $validated['num_representatives'] ?? 1,
                'areas_of_interest' => $validated['areas_of_interest'] ?? [],
            ]);
        }

        if ($validated['membership_type'] === 'fellow') {
            FellowshipNomination::create([
                'application_id' => $application->id,
                'nominator_name' => $validated['nominator_name'] ?? null,
                'nominator_email' => $validated['nominator_email'] ?? null,
                'nominator_institution' => $validated['nominator_institution'] ?? null,
                'nomination_statement' => $validated['nomination_statement'] ?? null,
                'contribution_summary' => $validated['contribution_summary'] ?? null,
            ]);

            $this->handleFileUploads($application, $request);
        }

        MembershipDuration::create([
            'application_id' => $application->id,
            'duration_years' => $validated['duration_years'] ?? null,
            'is_lifetime' => $validated['is_lifetime'] ?? false,
            'start_date' => now()->toDateString(),
            'end_date' => $validated['is_lifetime'] ? null : now()->addYears($validated['duration_years'] ?? 1)->toDateString(),
        ]);

        DeclarationsCompliance::create([
            'application_id' => $application->id,
            'code_of_conduct_accepted' => $validated['code_of_conduct'] ?? false,
            'confidentiality_accepted' => $validated['confidentiality'] ?? false,
            'no_plagiarism_accepted' => $validated['no_plagiarism'] ?? false,
            'conflict_interest_accepted' => $validated['conflict_interest'] ?? false,
            'ethics_approval_accepted' => $validated['ethics_approval'] ?? false,
            'data_privacy_accepted' => $validated['data_privacy'] ?? false,
        ]);

        return redirect()->route('membership.confirmation', ['reference_id' => $application->reference_id])
            ->with('success', 'Your membership application has been submitted successfully.');
    }

    public function confirmation($referenceId)
    {
        $application = MembershipApplication::where('reference_id', $referenceId)
            ->with(['applicantInformation', 'professionalBackground', 'membershipDuration'])
            ->firstOrFail();

        return view('confirmation', ['application' => $application]);
    }

    private function validateForm(Request $request): array
    {
        $rules = [
            'membership_type' => 'required|in:individual,fellow,institutional',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'institution_name' => 'nullable|string|max:255',
            'institution_type' => 'nullable|string|max:255',
            'department' => 'nullable|string|max:255',
            'job_title' => 'nullable|string|max:255',
            'country' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:255',
            'highest_qualification' => 'nullable|string|max:255',
            'field_of_study' => 'nullable|string|max:255',
            'sector' => 'nullable|string|max:255',
            'fields_of_expertise' => 'nullable|array',
            'fields_of_expertise.*' => 'string|max:255',
            'research_interests' => 'nullable|string|max:5000',
            'duration_years' => 'nullable|in:1,3,5',
            'is_lifetime' => 'nullable|boolean',
            'code_of_conduct' => 'required|boolean|accepted',
            'confidentiality' => 'required|boolean|accepted',
            'no_plagiarism' => 'required|boolean|accepted',
            'conflict_interest' => 'required|boolean|accepted',
            'ethics_approval' => 'required|boolean|accepted',
            'data_privacy' => 'required|boolean|accepted',
        ];

        if ($request->input('membership_type') === 'institutional') {
            $rules['num_representatives'] = 'required|integer|min:1|max:100';
            $rules['areas_of_interest'] = 'nullable|array';
            $rules['areas_of_interest.*'] = 'string|max:255';
        }

        if ($request->input('membership_type') === 'fellow') {
            $rules['nominator_name'] = 'required|string|max:255';
            $rules['nominator_email'] = 'required|email|max:255';
            $rules['nominator_institution'] = 'required|string|max:255';
            $rules['nomination_statement'] = 'required|string|max:5000';
            $rules['contribution_summary'] = 'required|string|max:5000';
            $rules['cv_file'] = 'nullable|file|mimes:pdf,doc,docx|max:5120';
            $rules['recommendation_files'] = 'nullable|array';
            $rules['recommendation_files.*'] = 'file|mimes:pdf,doc,docx|max:5120';
            $rules['publication_files'] = 'nullable|array';
            $rules['publication_files.*'] = 'file|mimes:pdf,doc,docx|max:10240';
        }

        return $request->validate($rules);
    }

    private function handleFileUploads(MembershipApplication $application, Request $request): void
    {
        $baseDir = "membership-applications/{$application->id}";

        if ($request->hasFile('cv_file')) {
            $file = $request->file('cv_file');
            $path = $file->store($baseDir . '/cv', 'private');
            MembershipAttachment::create([
                'application_id' => $application->id,
                'file_type' => 'cv',
                'file_path' => $path,
                'original_filename' => $file->getClientOriginalName(),
                'file_size' => $file->getSize(),
            ]);
        }

        if ($request->hasFile('recommendation_files')) {
            foreach ($request->file('recommendation_files') as $file) {
                $path = $file->store($baseDir . '/recommendations', 'private');
                MembershipAttachment::create([
                    'application_id' => $application->id,
                    'file_type' => 'recommendation',
                    'file_path' => $path,
                    'original_filename' => $file->getClientOriginalName(),
                    'file_size' => $file->getSize(),
                ]);
            }
        }

        if ($request->hasFile('publication_files')) {
            foreach ($request->file('publication_files') as $file) {
                $path = $file->store($baseDir . '/publications', 'private');
                MembershipAttachment::create([
                    'application_id' => $application->id,
                    'file_type' => 'publication',
                    'file_path' => $path,
                    'original_filename' => $file->getClientOriginalName(),
                    'file_size' => $file->getSize(),
                ]);
            }
        }
    }

    private function countWords(string $text): int
    {
        return str_word_count(trim($text));
    }
    
}
