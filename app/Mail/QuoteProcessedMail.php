<?php

namespace App\Mail;

use App\Models\QuoteRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class QuoteProcessedMail extends Mailable
{
    use Queueable, SerializesModels;

    public QuoteRequest $quoteRequest;
    public $projects;
    public ?string $attachmentPath;

    /**
     * Create a new message instance.
     */
    public function __construct(QuoteRequest $quoteRequest, $projects, ?string $attachmentPath = null)
    {
        $this->quoteRequest = $quoteRequest;
        $this->projects = $projects;
        $this->attachmentPath = $attachmentPath;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        $mail = $this->subject('Your Quote Details')
            ->view('emails.quote-processed', [
                'quoteRequest' => $this->quoteRequest,
                'projects' => $this->projects,
            ]);

        if ($this->attachmentPath && file_exists($this->attachmentPath)) {
            $mail->attach($this->attachmentPath, [
                'as' => "quote-{$this->quoteRequest->id}.pdf",
                'mime' => 'application/pdf',
            ]);
        }

        return $mail;
    }
}

