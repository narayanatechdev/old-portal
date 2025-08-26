<?php

namespace App\Http\Controllers;

use App\Models\InternalData;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use League\Csv\Writer;
use Symfony\Component\HttpFoundation\StreamedResponse;

class InternalDataController extends Controller
{
    public function index()
    {
        $internalData = InternalData::paginate(3);
        return view('internal-data.index', compact('internalData'));
    }

    public function edit($Email)
    {
        $internalData = InternalData::where('Email', $Email)->first();
        return view('internal-data.edit', compact('internalData'));
    }

    public function update(Request $request, $Email)
    {
        try {
            $validated = $request->validate([
                'Email' => 'required|email',
                'email_domain' => 'nullable|string',
                'title' => 'nullable|string|max:20',
                'full_name_final' => 'required|string|max:255',
                'firstname' => 'required|string|max:100',
                'lastname' => 'required|string|max:100',
                'country' => 'nullable|string|max:100',
                'affiliation' => 'nullable|string',
                'in_scopus' => 'nullable|integer',
                'in_wos' => 'nullable|integer',
                'in_corrsponding_author' => 'nullable|integer',
                'in_abstract_number_all' => 'nullable|string',
                'events_attended' => 'nullable|string',
                'events_Online' => 'nullable|integer',
                'session' => 'nullable|string',
                'paper_title' => 'nullable|string',
                
                // Year statistics
                'y2015' => 'nullable|integer',
                'y2016' => 'nullable|integer',
                'y2017' => 'nullable|integer',
                'y2018' => 'nullable|integer',
                'y2019' => 'nullable|integer',
                'y2020' => 'nullable|integer',
                'y2021' => 'nullable|integer',
                'y2022' => 'nullable|integer',
                'y2023' => 'nullable|integer',
                'y2024' => 'nullable|integer',
                'y2025' => 'nullable|integer',
                
                // IAAM Details
                'IAAM_Title' => 'nullable|string',
                'IAAM_Citations' => 'nullable|string',
                'IAAM_Fellow' => 'nullable|integer',
                'IAAM_Medal' => 'nullable|integer',
                'IAAM_Award' => 'nullable|integer',
                'IAAM_Citation1' => 'nullable|string',
                'IAAM_Citation2' => 'nullable|string',
                
                // Certificates
                'Certificate_Type24' => 'nullable|string',
                'Cittaions_number24' => 'nullable|string',
                'Citation1' => 'nullable|string',
                'Citation2' => 'nullable|string',
                'Certificate_Number1' => 'nullable|string',
                'Certificate_Number2' => 'nullable|string',
                'Certificate_Number3' => 'nullable|string',
            ]);

            DB::beginTransaction();

            $internalData = InternalData::where('Email', $Email)->firstOrFail();
            if ($request->has('events_attended')) {
                $eventsAttended = $request->events_attended;
                $eventsCount = !empty($eventsAttended) ? count(explode(',', $eventsAttended)) : 0;
                $validated['events_attended_count'] = $eventsCount;
            }
            $internalData->update($validated);

            DB::commit();

            return redirect()
                ->route('internal.index')
                ->with('success', 'Internal data updated successfully');

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            DB::rollBack();
            Log::error('Record not found: ' . $e->getMessage());
            return redirect()
                ->route('internal.index')
                ->with('error', 'Record not found.');

        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            Log::error('Validation error: ' . $e->getMessage());
            return redirect()
                ->back()
                ->withErrors($e->validator)
                ->withInput();

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error updating internal data: ' . $e->getMessage());
            return redirect()
                ->back()
                ->with('error', 'An error occurred while updating the record.')
                ->withInput();
        }
    }

    public function search(Request $request)
    {
        $query = InternalData::query();
    
        if ($request->filled('email')) {
            $query->where('email', $request->email);
        }
        
        $internalData = $query->paginate(3);
        
        return view('internal-data.index', compact('internalData'));
    }

    public function export()
    {
        $internalData = InternalData::orderBy('Email', 'ASC')->get();
        
        $csv = Writer::createFromString('');
        $csv->insertOne([
            'Email',
            'Email Domain',
            'Title',
            'Full Name',
            'First Name',
            'Last Name',
            'Country',
            'Affiliation',
            'In Scopus',
            'In WoS',
            'Corresponding Author',
            'Abstract Number',
            'Events Attended Count',
            'Events Attended',
            'Events Online',
            'Session',
            'Paper Title',
            'Year 2015',
            'Year 2016',
            'Year 2017',
            'Year 2018',
            'Year 2019',
            'Year 2020',
            'Year 2021',
            'Year 2022',
            'Year 2023',
            'Year 2024',
            'Year 2025',
            'IAAM Title',
            'IAAM Citations',
            'IAAM Fellow',
            'IAAM Medal',
            'IAAM Award',
            'IAAM Citation1',
            'IAAM Citation2',
            'Certificate Type24',
            'Citations Number24',
            'Citation1',
            'Citation2',
            'Certificate Number1',
            'Certificate Number2',
            'Certificate Number3'
        ]);

        foreach ($internalData as $data) {
            $csv->insertOne([
                $data->Email,
                $data->email_domain,
                $data->title,
                $data->full_name_final,
                $data->firstname,
                $data->lastname,
                $data->country,
                $data->affiliation,
                $data->in_scopus,
                $data->in_wos,
                $data->in_corresponding_author,
                $data->in_abstract_number_all,
                $data->events_attended_count,
                $data->events_attended,
                $data->events_Online,
                $data->session,
                $data->paper_title,
                $data->y2015,
                $data->y2016,
                $data->y2017,
                $data->y2018,
                $data->y2019,
                $data->y2020,
                $data->y2021,
                $data->y2022,
                $data->y2023,
                $data->y2024,
                $data->y2025,
                $data->IAAM_Title,
                $data->IAAM_Citations,
                $data->IAAM_Fellow,
                $data->IAAM_Medal,
                $data->IAAM_Award,
                $data->IAAM_Citation1,
                $data->IAAM_Citation2,
                $data->Certificate_Type24,
                $data->Cittaions_number24,
                $data->Citation1,
                $data->Citation2,
                $data->Certificate_Number1,
                $data->Certificate_Number2,
                $data->Certificate_Number3
            ]);
        }

        $response = new StreamedResponse(function () use ($csv) {
            echo $csv;
        });

        $response->headers->set('Content-Type', 'text/csv');
        $response->headers->set('Content-Disposition', 'attachment; filename="internal_data.csv"');

        return $response;
    }
}
