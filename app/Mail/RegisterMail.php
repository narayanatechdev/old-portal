<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class RegisterMail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $subject;
    public $fromEmail;
    public $fromName;
    public $regsiterurl;
    public $emailBannerUrl;

    public $username;
    /**
     * Create a new message instance.
     */
    public function __construct($user,$subject,$bccEmails,$fromEmail, $fromName,$emailBannerUrl,$eventname,$footername,$footerlink)
    {
        //
        $this->user = $user;
        $this->subject=$subject;
        $this->bccEmails = $bccEmails;
        $this->fromEmail=$fromEmail; 
        $this->fromName=$fromName;
        $this->regsiterurl=route('register');
        $this->emailBannerUrl=$emailBannerUrl;
        $this->eventname=$eventname;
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
    $username=$this->user->first_name.' '.$this->user->last_name;
    return $this->from($this->fromEmail, $this->fromName)->view('emails.register')->bcc($this->bccEmails)
                ->with(['url' => route('abstract.submit', ['username'=>$username,'token' => $this->user->email_verification_token]),'regsiterurl'=>$this->regsiterurl,'emailBannerUrl'=>$this->emailBannerUrl,'eventname'=>$this->eventname,'footername'=>$this->footername,'footerlink'=>$this->footerlink,'user'=>$this->user,'token' => $this->user->email_verification_token,'email'=>$this->user->email]);
    }
}
