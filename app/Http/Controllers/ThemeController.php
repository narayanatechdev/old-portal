<?php

namespace App\Http\Controllers;

use App\Models\TopicCongress;
use App\Models\Theme;
use App\Models\Event;
use App\Models\Status;
use Illuminate\Http\Request;

class ThemeController extends Controller
{

public function index(Request $request)
{
    $query = Theme::query();

    if ($request->has('topic_congress_id') && $request->input('topic_congress_id') != '') {
        $query->where('topic_congress_id', $request->input('topic_congress_id'));
    }

    if ($request->has('status') && $request->input('status') != '') {
        $query->where('status', $request->input('status'));
    }

    $themes = $query->paginate(10);
    $topics = TopicCongress::all(); // For the filter dropdown

    return view('themes.index', compact('themes', 'topics'));
}

public function create()
{
    $topics = TopicCongress::all();
    return view('themes.create', compact('topics'));
}

public function store(Request $request)
{
    $request->validate([
        'topic_congress_id' => 'required|exists:topic_congress,id',
        'title' => 'required|string|max:255',
        'status' => 'required|in:1,0',
    ]);

    Theme::create($request->all());

    return redirect()->route('themes.index')->with('success', 'Theme created successfully.');
}

public function edit(Theme $theme)
{
    $topics = TopicCongress::all();
    return view('themes.edit', compact('theme', 'topics'));
}

public function update(Request $request, Theme $theme)
{
    $request->validate([
        'topic_congress_id' => 'required|exists:topic_congress,id',
        'title' => 'required|string|max:255',
        'status' => 'required|in:1,0',
    ]);

    $theme->update($request->all());

    return redirect()->route('themes.index')->with('success', 'Theme updated successfully.');
}

public function destroy(Theme $theme)
{
    $theme->delete();
    return redirect()->route('themes.index')->with('success', 'Theme deleted successfully.');
}

}