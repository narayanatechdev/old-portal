<?php

namespace App\Exports;

use App\Models\AbstractSubmission;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class AbstractSubmissionsExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return AbstractSubmission::all();
    }

    public function headings(): array
    {
        return [
            'Register Number',
            'User ID',
            'Event ID',
            'Topic Congress ID',
            'Theme ID',
            'Mode ID',
            'Abstract Title',
            'Webpage',
            'Status ID',
            'Status Date',
            'Created At',
        ];
    }
}
