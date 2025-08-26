<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log; // Import Log facade

class AbstractSubmissionStatusMail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $subject;
    public $fromEmail;
    public $fromName;
    public $regsiterurl;
    public $emailBannerUrl;
    public $eventname;
    public $paper_title;
    public $registernumber;
    public $footername;
    public $footerlink;
    public $attachmentPath;
    public $bccEmails;

    public $currentStatus;

    public $content;

    /**
     * Create a new message instance.
     */
    public function __construct($user, $subject, $bccEmails, $fromEmail, $fromName, $regsiterurl, $emailBannerUrl, $eventname, $paper_title, $registernumber, $footername, $footerlink, $attachmentPath = null,$content,$currentStatus)
    {
       
        $this->user = $user;
        $this->subject = $subject;
        $this->bccEmails = $bccEmails;
        $this->fromEmail = $fromEmail;
        $this->fromName = $fromName;
        $this->regsiterurl = $regsiterurl;
        $this->emailBannerUrl = $emailBannerUrl;
        $this->eventname = $eventname;
        $this->paper_title = $paper_title;
        $this->registernumber = $registernumber;
        $this->footername = $footername;
        $this->footerlink = $footerlink;
        $this->attachmentPath = $attachmentPath;
        $this->content=$content;
        $this->currentStatus = $currentStatus; // Assign current status
    }

    /**
     * Build the message.
     */
    public function build()
    {
        try {
          
            $mail = $this->from($this->fromEmail, $this->fromName)
                         ->subject($this->subject)
                         ->view('emails.abstract_submission_status')
                         ->bcc($this->bccEmails)
                         ->with([
                             'regsiterurl' => $this->regsiterurl,
                             'emailBannerUrl' => $this->emailBannerUrl,
                             'eventname' => $this->eventname,
                             'paper_title' => $this->paper_title,
                             'registernumber' => $this->registernumber,
                             'user' => $this->user,
                             'footername' => $this->footername,
                             'footerlink' => $this->footerlink,
                             'content' => $this->content,
                             'currentStatus'=>$this->currentStatus
                         ]);

            if ($this->attachmentPath) {
                $mail->attach($this->attachmentPath, [
                    'as' => 'Invitation_Letter.pdf', // Optional: specify a custom name for the attachment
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
