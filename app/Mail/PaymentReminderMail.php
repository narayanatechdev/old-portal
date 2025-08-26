<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PaymentReminderMail extends Mailable
{
    use Queueable, SerializesModels;
    public $subject;
    public $user;
    public $registration;
    public $regsiterurl;

    public $eventname;

    public $emailBannerUrl;

    public $footername;
    public $footerlink;

    public $template_content;

    public $bccEmails;

    public $attachmentPath;

    public function __construct($user,$registration,$regsiterurl,$emailBannerUrl,$eventname,$footername,$footerlink,$template_content,$subject,$bccEmails,$attachmentPath = null,)
    {
        $this->user = $user;
        $this->registration = $registration;
        $this->regsiterurl = $regsiterurl;
        $this->emailBannerUrl=$emailBannerUrl;
        $this->eventname =$eventname;
        $this->footername = $footername;
        $this->footerlink = $footerlink;
        $this->template_content = $template_content;
        $this->subject = $subject;
        $this->bccEmails = $bccEmails;
        $this->attachmentPath = $attachmentPath;
    }

    public function build()
    {
      try {
            $mail = $this->view('emails.payment_reminder')
            ->subject($this->subject)
            ->bcc($this->bccEmails)
            ->with([
                'user'=>$this->user,
                'content' => $this->template_content,
                'registration' => $this->registration,
                'regsiterurl' => $this->regsiterurl,
                'emailBannerUrl'=>$this->emailBannerUrl,
                'eventname'=>$this->eventname,
                'footername'=>$this->footername,
                'footerlink'=>$this->footerlink
            ]);

            if ($this->attachmentPath) {
                $mail->attach($this->attachmentPath, [
                    'as' => 'Invoice.pdf', // Optional: specify a custom name for the attachment
                    'mime' => 'application/pdf',     // Specify the MIME type of the attachment
                ]);
            }

            return $mail;
        } catch (\Exception $e) {
            // Log the error
            Log::error('Failed to build email: ' . $e->getMessage(), [
                'user' => $this->user,
                'subject' => $this->subject,
                'attachmentPath' => $this->attachmentPath,
            ]);

            // Optionally rethrow the exception if you want it to bubble up
            throw $e;
        }            
    }
}