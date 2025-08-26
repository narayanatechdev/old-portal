<?php

namespace App\Http\Controllers;
use App\Models\Registration;
use App\Models\AbstractSubmission;
use App\Models\Event;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\Register; // Or whatever your model is
use Illuminate\Support\Facades\Response;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Carbon;
class CertificateController extends Controller
{
    public function download($id)
    {
        $register = Registration::findOrFail($id);

        $user = User::where('id', $register->user_id)->firstOrFail();
        $event = Event::findOrFail($register->event_id)->firstOrFail();
        $abstracts = AbstractSubmission::where('id', $register->abstract_submission_id)->firstOrFail();
         
        // $abstracts = AbstractSubmission::with(['event', 'user', 'topicCongress', 'theme', 'mode', 'status'])
        //     ->filter($request->all()) // Assuming you have a local scope or method to handle filtering
        //     ->get();
        // Optional: Ensure only paid users can download
        if ($register->status != 1) {
            return redirect()->back()->with('error', 'Certificate not available for unpaid registrations.');
        }

        // Assuming certificate is a PDF stored in storage/app/certificates
        $fileName = "certificate_{$id}.pdf";
        $filePath = storage_path("app/certificates/{$fileName}");

        // Create directory if not exists
        // if (!file_exists(storage_path("app/certificates"))) {
        //     mkdir(storage_path("app/certificates"), 0755, true);
        // }

        // Generate certificate if it doesn't exist
        $data = [
            'name' => $user->title.' '.$user->first_name.' '.$user->last_name,
            'affiliationdata'=>$user->affiliation,
            'lectureType'=>'Lecture Type',
            'papertitle'=>$abstracts->abstract_title,
            'eventName'=>$event->name,
            'eventDate'=>$event->eventdate,
            'address'=>'M/S Cinderella Conference Center, Stockholm, Sweden',
            'date'=>$event->eventdate,
            'place'=>'Stockholm, Sweden'
        ];
        $pdf = Pdf::loadView('certificates.template',$data)->setPaper('A4', 'portrait');
        $timestamp = Carbon::now()->timestamp; // current Unix timestamp
        $filePath = storage_path("app/public/certificate_{$timestamp}.pdf");
        $pdf->save($filePath);
        return response()->download($filePath, "certificate_{$timestamp}.pdf");
    }

    
    public function index()
    {
        $registrations = Registration::where('user_id', auth()->id())
            ->where('status', 1)
            ->with('user')
        ->paginate(5);

        return view('certificates.index', compact('registrations'));
    }

    
    public function searchCertificate(Request $request)
    {
        $query = Registration::query();

        if ($request->filled('registernumber')) {
            $query->where('registernumber', $request->registernumber);
        }

        $registrations = $query->paginate(5);

        return view('certificates.index', compact('registrations'));
    }
}
