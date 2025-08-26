<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Http\Controllers\ReminderLogController;

class FetchReminderLogs extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
   // protected $signature = 'app:fetch-reminder-logs';

    /**
     * The console command description.
     *
     * @var string
     */
    //protected $description = 'Command description';

    protected $signature = 'reminders:fetch-logs';
    protected $description = 'Fetch and display reminder logs';

    public function handle()
    {
        $controller = new ReminderLogController();
        $reminderLogs = $controller->getReminderLogs();

        if ($reminderLogs->isEmpty()) {
            $this->info('No reminder logs found.');
            return;
        }

        $this->info('Reminder Logs:');
        foreach ($reminderLogs as $log) {
            $this->line("Registration ID: {$log->registration_id},Register Number:{$log->registration_registernumber},Name: {$log->reg_name}, Sent At: {$log->reminder_sent_at}, Days: {$log->days_before_or_after}");
        }
    }
}