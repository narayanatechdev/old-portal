<?php
namespace App\Http\Controllers;

use App\Exports\AbstractSubmissionsExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;

class ExportController extends Controller
{
    public function export(Request $request, $format)
    {
        $fileName = 'abstract_submissions.' . $format;

        if ($format === 'csv') {
            return Excel::download(new AbstractSubmissionsExport, $fileName, \Maatwebsite\Excel\Excel::CSV);
        } elseif ($format === 'xlsx') {
            return Excel::download(new AbstractSubmissionsExport, $fileName, \Maatwebsite\Excel\Excel::XLSX);
        } else {
            return response()->json(['error' => 'Invalid format'], 400);
        }
    }
}

