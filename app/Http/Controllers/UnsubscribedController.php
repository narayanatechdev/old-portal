<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Unsubscribed;
use Illuminate\Support\Carbon;
use League\Csv\Writer;
use Symfony\Component\HttpFoundation\StreamedResponse;

class UnsubscribedController extends Controller
{
    public function index(Request $request)
    {
        $query = Unsubscribed::query();

        if ($request->filled('email')) {
            $query->where('email', $request->email);
        }
        $unsubscribeds = $query->orderBy('id', 'desc')->paginate(15);
        return view('unsubscribed.index', compact('unsubscribeds'));
    }

    // Save email to unsubscribed table
    public function store(Request $request)
    {
    
        // Validate input
        $request->validate([
            'email' => 'required|email'
        ]);

        // Create record in unsubscribed table
        Unsubscribed::create([
            'email' => $request->email,
            'created_time' => Carbon::now()
        ]);

        return response()->json(
            ['message' => 'Email unsubscribed successfully'], 201);
    }

    public function export(Request $request)
    {
        $abstracts = Unsubscribed::orderBy('id', 'DESC')->get();            
        $csv = Writer::createFromString('');
        $csv->insertOne(['email', 'created_time', 'not_in_unsubscribed']);

        foreach ($abstracts as $abstract) {
            $csv->insertOne([
                $abstract->email,
                $abstract->created_time,
                $abstract->not_in_unsubscribed == 1 ? 'Yes' : 'No',
            ]);
        }

        $response = new StreamedResponse(function () use ($csv) {
            echo $csv;
        });

        $response->headers->set('Content-Type', 'text/csv');
        $response->headers->set('Content-Disposition', 'attachment; filename="unsubscribed.csv"');

        return $response;
    }
}
