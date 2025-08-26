<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Artisan; // Import Artisan facade to call commands

class PaymentReminderController extends Controller
{
    public function sendReminder()
    {
        try {
            Artisan::call('reminder:sendpayment');

            return response()->json([
                'message' => 'Payment reminders have been sent successfully.',
                'status' => 'success',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'An error occurred while sending reminders.',
                'error' => $e->getMessage(),
                'status' => 'error',
            ], 500);
        }
    }

}
