<?php

namespace App\Http\Controllers;

use App\Models\Mode;
use Illuminate\Http\Request;

class ModeController extends Controller
{
    public function index()
    {
        $modes = Mode::paginate(10);
        return view('modes.index', compact('modes'));
    }

    public function create()
    {
        return view('modes.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'status' => 'required|boolean',
            'sequence' => 'required|integer',
        ]);

        Mode::create($request->all());
        return redirect()->route('modes.index')->with('success', 'Mode created successfully.');
    }

    public function edit(Mode $mode)
    {
        return view('modes.edit', compact('mode'));
    }

    public function update(Request $request, Mode $mode)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'status' => 'required|boolean',
            'sequence' => 'required|integer',
        ]);

        $mode->update($request->all());
        return redirect()->route('modes.index')->with('success', 'Mode updated successfully.');
    }

    public function destroy(Mode $mode)
    {
        $mode->delete();
        return redirect()->route('modes.index')->with('success', 'Mode deleted successfully.');
    }
}

