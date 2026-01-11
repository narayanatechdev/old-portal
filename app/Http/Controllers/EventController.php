<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::paginate(10);
        return view('events.index', compact('events'));
    }

    public function create()
    {
        return view('events.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'url' => 'required|url',
            'emailbannerurl' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'invitationbanner' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'startNumber' => 'required|string|max:255',
            'nextNumber' => 'required|string|max:255',
            'status' => 'required|integer',
            'eventdate' => 'required|string',
            'sequence'=>'required|integer',
            'invoice_type'=>'required|integer'
        ]);

        $data = $request->except(['emailbannerurl', 'invitationbanner']);

        if ($request->hasFile('emailbannerurl')) {
            $data['emailbannerurl'] = $request->file('emailbannerurl')->store('emailHeaderBanner', 'public');
        }

        if ($request->hasFile('invitationbanner')) {
            $data['invitationbanner'] = $request->file('invitationbanner')->store('invitationBanner', 'public');
        }

        Event::create($data);

        return redirect()->route('events.index')->with('success', 'Event created successfully.');
    }

    public function show(Event $event)
    {
        return view('events.show', compact('event'));
    }

    public function edit($id)
    {
        $event = Event::findOrFail($id);
        return view('events.edit', compact('event'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'url' => 'required|string|max:255',
            'emailbannerurl' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'invitationbanner' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'startNumber' => 'required|string|max:255',
            'nextNumber' => 'required|string|max:255',
            'status' => 'required|integer',
            'eventdate' => 'required|string',
            'sequence'=>'required|integer',
            'invoice_type'=>'required|integer',
            'payment_reminder'=>'required|integer'
        ]);

        $event = Event::findOrFail($id);
        $event->name = $request->name;
        $event->url = $request->url;
        $event->startNumber = $request->startNumber;
        $event->nextNumber = $request->nextNumber;
        $event->status = $request->status;
        $event->eventdate = $request->eventdate;
        $event->invoice_type = $request->invoice_type;
        $event->sequence=$request->sequence;
        $event->payment_reminder=$request->payment_reminder;

        // Handle image uploads
        // if ($request->hasFile('emailbannerurl')) {

        //     //$emailBannerPath1 = $request->file('emailbannerurl')->store('public/emailHeaderBanner');
        //     $emailBannerPath = $request->file('emailbannerurl')->store('emailHeaderBanner', 'public');

        //     $source = '/var/www/html/register-develop.iaamonline.org/storage/app/public/'.$emailBannerPath;  // Source file
           
        //     $destination = '/var/www/html/register-develop.iaamonline.org/public/storage/'.$emailBannerPath;  // Destination file

        //     // Use PHP's copy() function to copy the file
        //     if (copy($source, $destination)) {
        //        // echo "File copied successfully!";
        //     } 
        //     $event->emailbannerurl = $emailBannerPath;
        // }

        // if ($request->hasFile('invitationbanner')) {
        //    $invitationBannerPath = $request->file('invitationbanner')->store('invitationBanner', 'public');

        //     $source = '/var/www/html/register-develop.iaamonline.org/storage/app/public/'.$invitationBannerPath;  // Source file
           
        //     $destination = '/var/www/html/register-develop.iaamonline.org/public/storage/'.$invitationBannerPath;  // Destination file

        //     // Use PHP's copy() function to copy the file
        //     if (copy($source, $destination)) {
        //        // echo "File copied successfully!";
        //     } 

        //     $event->invitationbanner = $invitationBannerPath;
        // }


                // Handle image uploads
        if ($request->hasFile('emailbannerurl')) {

            $emailBannerPath = $request->file('emailbannerurl')
                ->store('emailHeaderBanner', 'public');

            $event->emailbannerurl = $emailBannerPath;
        }

        if ($request->hasFile('invitationbanner')) {

            $invitationBannerPath = $request->file('invitationbanner')
                ->store('invitationBanner', 'public');

            $event->invitationbanner = $invitationBannerPath;
        }



        
        $event->save();
        return redirect()->route('events.index')->with('success', 'Event updated successfully.');
    }

    public function destroy(Event $event)
    {
        if ($event->email_banner_url) {
            Storage::disk('public')->delete($event->email_banner_url);
        }

        if ($event->invitation_banner) {
            Storage::disk('public')->delete($event->invitation_banner);
        }
        $event->delete();
        return redirect()->route('events.index')->with('success', 'Event deleted successfully.');
    }

    public function downloadEmailBanner(Event $event)
    {
        if ($event->emailbannerurl && Storage::disk('public')->exists($event->emailbannerurl)) {
            return Storage::disk('public')->download($event->emailbannerurl);
        }
        return redirect()->route('events.index')->with('error', 'Email Banner not found.');
    }

    public function downloadInvitationBanner(Event $event)
    {
        if ($event->invitationbanner && Storage::disk('public')->exists($event->invitationbanner)) {
            return Storage::disk('public')->download($event->invitationbanner);
        }
        return redirect()->route('events.index')->with('error', 'Invitation Banner not found.');
    }
}

