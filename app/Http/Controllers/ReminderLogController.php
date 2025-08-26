<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Services\ReminderLogService;

class ReminderLogController extends Controller
{
    protected $reminderLogService;

    public function __construct(ReminderLogService $reminderLogService)
    {
        $this->reminderLogService = $reminderLogService;
    }

    public function index()
    {
       // $reminderLogs = $this->reminderLogService->getReminderLogs();
       $reminderLogs=DB::table('reminder_logs')
        ->join('registrations', 'reminder_logs.registration_id', '=', 'registrations.id')
        ->join('users', 'registrations.user_id', '=', 'users.id')
        ->get();
        return view('reminder_logs.index', compact('reminderLogs'));
    }
}

