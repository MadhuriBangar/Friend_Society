<?php

namespace App\Mail;

use App\Models\Contribution;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ContributionReceiptMail extends Mailable
{
    use Queueable, SerializesModels;

    public $contribution;

    /**
     * Create a new message instance.
     */
    public function __construct(Contribution $contribution)
    {
        $this->contribution = $contribution;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
         $monthYear = \Carbon\Carbon::createFromDate(
        $this->contribution->year,
        (int) $this->contribution->month,
        1
    )->format('F Y');

        return new Envelope(
            subject: 'Contribution Receipt - ' . $this->contribution->plan->plan_name
               . ' (' . $monthYear . ')',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            markdown: 'emails.contribution.receipt',
            with: [
                'contribution' => $this->contribution,
            ]
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
