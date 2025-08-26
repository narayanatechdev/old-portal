<?php

namespace App\Http\Controllers;

use App\Models\YesNoFrom;
use Illuminate\Http\Request;
use League\Csv\Writer;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\Support\Str;

class YesNoFromController extends Controller
{
    public function index(Request $request)
    {
        $query = YesNoFrom::query();

        if ($request->filled('email')) {
            $query->where('email', $request->email);
        }
        $yes_no_forms = $query->orderBy('id', 'desc')->paginate(5);
        return view('yes_no_form.index', compact('yes_no_forms'));
    }

    public function export(Request $request)
    {
        $abstracts = YesNoFrom::orderBy('id', 'DESC')->get();
        $csv = Writer::createFromString('');
        $csv->insertOne([
            'Full Name',
            'Email',
            'Affiliation',
            'Country',
            'Title',
            'Response',
            'First Name',
            'Last Name',
            'Alternative Email',
            'Note',
            'Created At',
            'In Users',
            'In Abstract Submission',
            'Register Number',
            'In Paid Registration',
            'In Nomination',
            'In Membership',
            'In Unsubscribed',
            'Events Attended',
            'Subject', 
            'Template Name',
        ]);
    
        foreach ($abstracts as $abstract) {
            $csv->insertOne([
                $abstract->full_name ?? '',
                $abstract->email ?? '',
                $abstract->affiliation ?? '',
                $abstract->country ?? '',
                $abstract->title ?? '',
                $abstract->Response ?? '',
                $abstract->firstname ?? '',
                $abstract->lastname ?? '',
                $abstract->email_alternative ?? '',
                $abstract->note ?? '',
                $abstract->created_at ?? '',
                $abstract->in_users ?? '',
                $abstract->in_abstract_submission ?? '',
                $abstract->registernumber ?? '',
                $abstract->in_paid_registration ?? '',
                $abstract->in_nomination ?? '',
                $abstract->in_membership ?? '',
                $abstract->in_unsubscribed ?? '',
                $abstract->events_attended ?? '',
                Str::limit($abstract->subject ?? '', 50), 
                $abstract->template_name ?? '',
            ]);
        }
    
        $response = new StreamedResponse(function () use ($csv) {
            echo $csv;
        });
    
        $response->headers->set('Content-Type', 'text/csv');
        $response->headers->set('Content-Disposition', 'attachment; filename="yes_no_forms.csv"'); 
    
        return $response;
    }
}
