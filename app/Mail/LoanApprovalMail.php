<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Attachment;

class LoanApprovalMail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $application;
    public $notes;
    public $attachmentsList;

    /**
     * Create a new message instance.
     */
    public function __construct($user, $application, $notes, $attachmentsList = [])
    {
        $this->user = $user;
        $this->application = $application;
        $this->notes = $notes;
        $this->attachmentsList = $attachmentsList;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Congratulations! Your Loan Application Has Been Approved',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            markdown: 'emails.loan.approval',
            with: [
                'user' => $this->user,
                'application' => $this->application,
                'notes' => $this->notes,
            ],
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        $attachments = [];
        foreach ($this->attachmentsList as $filePath) {
            if (file_exists($filePath)) {
                $attachments[] = Attachment::fromPath($filePath);
            }
        }
        return $attachments;
    }
}
