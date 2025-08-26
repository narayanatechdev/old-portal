<?php

namespace App\Http\Controllers;

use App\Models\Organizer;
use App\Models\CoOrganizer;
use App\Models\SessionDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class ProposalController extends Controller
{
    public function index(Request $request)
    {
        $query = Organizer::query();

        if ($request->filled('email')) {
            $query->where('email', $request->email);
        }
        $proposals = $query->with(['coOrganizers', 'sessionDetails'])->orderBy('id', 'desc')->paginate(5);
        return view('proposals.index', compact('proposals'));
    }

    public function create()
    {
        return view('proposals.create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'captcha' => 'required|captcha',

            // Organizer validation
            'title' => 'required|max:10',
            'first_name' => 'required|max:100',
            'last_name' => 'required|max:100',
            'affiliation' => 'required|max:200',
            'address' => 'required|max:300',
            'country' => 'required|max:100',
            'phone' => 'required|max:20',
            'email' => 'required|email|max:150',
            'alt_email' => 'nullable|email|max:150',

            // Session Details validation
            'conference' => 'required|max:150',
            'mode' => 'required|max:50',
            'session_title' => 'required|max:100',
            'introduction' => 'required',
            'scope' => 'required',
            // 'topics' => 'required',
            'speakers' => 'required',
            'committee_members' => 'required',
            'sponsors' => 'nullable',
            'expected_attendees' => 'required|integer',
            'proposed_date' => 'required|date',
            'proposed_place' => 'required|max:200',

            // Co-organizers validation (assuming it's an array of co-organizers)
            'co_organizers' => 'nullable|array',
            'co_organizers.*.title' => 'required|max:10',
            'co_organizers.*.first_name' => 'required|max:100',
            'co_organizers.*.last_name' => 'required|max:100',
            'co_organizers.*.affiliation' => 'required|max:200',
            'co_organizers.*.address' => 'required|max:300',
            'co_organizers.*.country' => 'required|max:100',
            'co_organizers.*.phone' => 'required|max:20',
            'co_organizers.*.email' => 'required|email|max:150',
            'co_organizers.*.alt_email' => 'nullable|email|max:150',
        ]);

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            DB::beginTransaction();

            $organizer = Organizer::create($request->only([
                'title', 'first_name', 'last_name', 'affiliation',
                'address', 'country', 'phone', 'email', 'alt_email'
            ]));

            $sessionDetails = $request->only([
                'conference', 'mode', 'session_title', 'introduction',
                'scope', 'topics', 'speakers', 'committee_members',
                'sponsors', 'expected_attendees', 'additional_comments',
                'proposed_date', 'proposed_place'
            ]);
            $organizer->sessionDetails()->create($sessionDetails);

            if ($request->has('co_organizers')) {
                foreach ($request->co_organizers as $coOrganizerData) {
                    $organizer->coOrganizers()->create($coOrganizerData);
                }
            }

            DB::commit();

            return redirect()
                ->route('proposals.index')
                ->with('success', 'Proposal created successfully.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()
                ->back()
                ->with('error', 'An error occurred while creating the proposal.')
                ->withInput();
        }
    }
}