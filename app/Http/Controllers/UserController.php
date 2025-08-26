<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use Illuminate\Support\Facades\Storage;
use App\Models\Country;
use App\Models\User;
use League\Csv\Writer;
use Symfony\Component\HttpFoundation\StreamedResponse;
class UserController extends Controller
{
    public function show($id)
    {
        $user = User::with('country')->findOrFail($id);
        if (strlen($user->work_phone) === 10) {
            $user->formatted_phone=preg_replace('/^(\d{3})(\d{3})(\d{4})$/', '($1) $2-$3', $user->work_phone);
        }else{
            $user->formatted_phone=$user->work_phone;
        }
        return response()->json($user);
    }

     // Display a listing of users
     public function index(Request $request)
     {
         $query = User::with('country');
 
         if ($request->filled('gender')) {
             $query->where('gender', $request->gender);
         }
 
         if ($request->filled('country_id')) {
             $query->where('country_id', $request->country_id);
         }

         if ($request->filled('email')) {
            $query->where('email', $request->email);
        }

         $users = $query->paginate(50);
         $countries = Country::all();

         return view('users.index', compact('users', 'countries'));
     }

      // Show the form for editing the specified user
    public function edit(User $user)
    {
        $countries = Country::all(); // Fetch all countries for dropdown
        return view('users.edit', compact('user', 'countries'));
    }

    // Update the specified user in storage
    public function update(Request $request, User $user)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            // Add other validation rules as needed
        ]);

        $user->update($request->all());
        return redirect()->route('users.index')->with('success', 'User updated successfully.');
    }

    public function export(Request $request)
    {
        $abstracts = User::filter($request->all()) // Assuming 'filter' is a local scope or method
        ->get();

        $csv = Writer::createFromString('');
        $csv->insertOne(['Name','Gender','Phone','Affiliation','Created Date']);

        foreach ($abstracts as $abstract) {
            $csv->insertOne([
                $abstract->title.''.$abstract->first_name.''.$abstract->last_name,
                $abstract->gender,
                $abstract->country_code.''.$abstract->work_phone,
                $abstract->affiliation,
                $abstract->created_at
            ]);
        }

        $response = new StreamedResponse(function () use ($csv) {
            echo $csv;
        });

        $response->headers->set('Content-Type', 'text/csv');
        $response->headers->set('Content-Disposition', 'attachment; filename="users.csv"');
        return $response;
    }
}

