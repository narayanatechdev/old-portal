<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AuthorSubmissionMail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $subject;
    public $fromEmail;
    public $fromName;
    public $regsiterurl;
    public $emailBannerUrl;
    public $author;
    public $footername;
    public $footerlink;


    /**
     * Create a new message instance.
     */
    public function __construct($user,$author,$subject,$bccEmails,$fromEmail, $fromName,$regsiterurl,$emailBannerUrl,$eventname,$paper_title,$registernumber,$footername,$footerlink)
    {
        //
        $this->user = $user;
        $this->author = $author;
        $this->subject=$subject;
        $this->bccEmails = $bccEmails;
        $this->fromEmail=$fromEmail; 
        $this->fromName=$fromName;
        $this->regsiterurl=$regsiterurl;
        $this->emailBannerUrl=$emailBannerUrl;
        $this->eventname=$eventname;
        $this->paper_title=$paper_title;
        $this->registernumber=$registernumber;
        $this->footername=$footername;
        $this->footerlink=$footerlink;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(subject:$this->subject);
    }

    /**
     * Get the message content definition.
     */
    // public function content(): Content
    // {
    //     return new Content(
    //         view: 'view.name',
    //     );
    // }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }

    public function build()
    {
        return $this->from($this->fromEmail, $this->fromName)->view('emails.author_submission')->bcc($this->bccEmails)->with(['author'=>$this->author,'regsiterurl'=>$this->regsiterurl,'emailBannerUrl'=>$this->emailBannerUrl,'eventname'=>$this->eventname,'paper_title'=>$this->paper_title,'registernumber'=>$this->registernumber,'user'=>$this->user,'footername'=>$this->footername,'footerlink'=>$this->footerlink]);           
    }
}
