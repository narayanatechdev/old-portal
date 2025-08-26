<?php
namespace App\Http\Controllers;

use App\Models\EmailTemplate;
use Illuminate\Http\Request;

class EmailTemplateController extends Controller
{
    // Display a listing of the resource
    public function index()
    {
        $emailTemplates = EmailTemplate::paginate(10);
        return view('email-templates.index', compact('emailTemplates'));
    }

    // Show the form for creating a new resource
    public function create()
    {
        return view('email-templates.create');
    }

    // Store a newly created resource in storage
    public function store(Request $request)
    {
        $request->validate([
            'reminder_type' => 'required|string|max:255',
            'content' => 'required|string',
            'status' => 'required|Integer',
        ]);

        EmailTemplate::create($request->all());

        return redirect()->route('email-templates.index')->with('success', 'Email template created successfully.');
    }

    // Show the form for editing the specified resource
    public function edit(EmailTemplate $emailTemplate)
    {
        return view('email-templates.edit', compact('emailTemplate'));
    }

    // Update the specified resource in storage
    public function update(Request $request, EmailTemplate $emailTemplate)
    {
        $request->validate([
            'reminder_type' => 'required|string|max:255',
            'content' => 'required|string',
            'status' => 'required|Integer',
        ]);

        $emailTemplate->update($request->all());

        return redirect()->route('email-templates.index')->with('success', 'Email template updated successfully.');
    }

    // Remove the specified resource from storage
    public function destroy(EmailTemplate $emailTemplate)
    {
        $emailTemplate->delete();

        return redirect()->route('email-templates.index')->with('success', 'Email template deleted successfully.');
    }
}    