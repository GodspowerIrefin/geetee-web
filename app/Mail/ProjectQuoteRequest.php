<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Collection;

class ProjectQuoteRequest extends Mailable
{
    use Queueable, SerializesModels;

    public array $data;
    public Collection $projects;
    public bool $isAdminCopy;

    /**
     * Create a new message instance.
     */
    public function __construct(array $data, $projects, bool $isAdminCopy = false)
    {
        $this->data = $data;
        $this->projects = collect($projects);
        $this->isAdminCopy = $isAdminCopy;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        $subject = $this->isAdminCopy
            ? 'New Project Quote Request (Admin Copy)'
            : 'Your Project Quote Request';

        return $this->subject($subject)
            ->view('emails.project-quote-request');
    }
}

