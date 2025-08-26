<?php

namespace App\Http\Controllers;

use App\Models\TopicCongress;
use App\Models\Event;
use App\Models\Status;
use Illuminate\Http\Request;

class TopicCongressController extends Controller
{
    public function index(Request $request)
    {
        $topics = TopicCongress::with('event');
        $events = Event::all();
        //$statuses = Status::all();

         // Apply the event filter if an event is selected
         if ($request->has('event_id') && $request->event_id != '') {
            $topics->where('event_id', $request->event_id);
        }

        // if ($request->has('status') && $request->status != '') {
        //     $topics->where('status',$request->status); // Cast to integer if needed
        // }

       // dd($request->all());
        // Paginate the results, you can set the number of items per page
        $topics = $topics->paginate(10);

        return view('topic_congress.index', compact('topics','events'));
    }

    public function create()
    {
        $events = Event::all();
        return view('topic_congress.create', compact('events'));
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'event_id' => 'required|exists:events,id',
            'title' => 'required|string|max:255',
            'alias_name' => 'nullable|string|max:255',
            'status' => 'nullable|string|max:50',
            'sequence' => 'nullable|integer',
        ]);

        TopicCongress::create($validatedData);

        return redirect()->route('topic_congress.index')
                         ->with('success', 'Topic created successfully.');
    }

    public function show(TopicCongress $topicCongress)
    {
        return view('topic_congress.show', compact('topicCongress'));
    }

    public function edit(TopicCongress $topicCongress)
    {
        $events = Event::all();
        return view('topic_congress.edit', compact('topicCongress', 'events'));
    }

    public function update(Request $request, TopicCongress $topicCongress)
    {
        $validatedData = $request->validate([
            'event_id' => 'required|exists:events,id',
            'title' => 'required|string|max:255',
            'alias_name' => 'nullable|string|max:255',
            'status' => 'nullable|string|max:50',
            'sequence' => 'nullable|integer',
        ]);

        $topicCongress->update($validatedData);

        return redirect()->route('topic_congress.index')
                         ->with('success', 'Topic updated successfully.');
    }

    public function destroy(TopicCongress $topicCongress)
    {
        $topicCongress->delete();

        return redirect()->route('topic_congress.index')
                         ->with('success', 'Topic deleted successfully.');
    }
}

