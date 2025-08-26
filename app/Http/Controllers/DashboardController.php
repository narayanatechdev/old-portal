<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AbstractSubmission;
use App\Models\Registration; // Make sure this model exists and is correctly set up

class DashboardController extends Controller
{
    public function index()
    {
        // Abstract Submissions Data
        $submissionsByStatus = AbstractSubmission::selectRaw('statuses.name as status, count(*) as count')
            ->join('statuses', 'abstract_submissions.status_id', '=', 'statuses.id')
            ->groupBy('statuses.name')
            ->pluck('count', 'status');

        $submissionsByTopic = AbstractSubmission::selectRaw('topic_congress.title as topic, count(*) as count')
            ->join('topic_congress', 'abstract_submissions.topic_congress_id', '=', 'topic_congress.id')
            ->groupBy('topic_congress.title')
            ->pluck('count', 'topic');

        $submissionsByEvent = AbstractSubmission::selectRaw('events.name as event, count(*) as count')
            ->join('events', 'abstract_submissions.event_id', '=', 'events.id')
            ->groupBy('events.name')
            ->pluck('count', 'event');

        $submissionsByTheme = AbstractSubmission::selectRaw('themes.title as theme, count(*) as count')
            ->join('themes', 'abstract_submissions.theme_id', '=', 'themes.id')
            ->groupBy('themes.title')
            ->pluck('count', 'theme');

        // Registrations Data
        $registrationsByStatus = Registration::selectRaw('
                CASE
                    WHEN status = 1 THEN "Payment Received"
                    WHEN status = 0 THEN "Not Payment Received"
                    WHEN status = 2 THEN "Cancelled Registration"
                    ELSE "Unknown"
                END as status,
                count(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status');

       // Send Invoice Data
$sendInvoiceData = Registration::selectRaw('
CASE
    WHEN sendinvoice = 1 THEN "Invoice to be Sent"
    ELSE "No Invoice"
END as status,
count(*) as count')
->groupByRaw('
CASE
    WHEN sendinvoice = 1 THEN "Invoice to be Sent"
    ELSE "No Invoice"
END')
->pluck('count', 'status');

        // Prepare data for charts
        $statusData = $submissionsByStatus->toArray();
        $topicData = $submissionsByTopic->toArray();
        $eventData = $submissionsByEvent->toArray();
        $themeData = $submissionsByTheme->toArray();
        $registrationStatusData = $registrationsByStatus->toArray();
        $sendInvoiceData = $sendInvoiceData->toArray();

        return view('dashboard', compact('statusData', 'topicData', 'eventData', 'themeData', 'registrationStatusData', 'sendInvoiceData'));
    }
}

