<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class ReminderLogService
{
    public function getReminderLogs()
    {
        return DB::table('reminder_logs')
            ->join('registrations', 'reminder_logs.registration_id', '=', 'registrations.id')
            ->select('registrations.id as registration_id', 'registrations.registernumber as registernumber','registrations.reg_name', 'reminder_logs.reminder_sent_at', 'reminder_logs.days_before_or_after')
            ->orderBy('reminder_logs.reminder_sent_at', 'desc')
            ->get();
    }
}
