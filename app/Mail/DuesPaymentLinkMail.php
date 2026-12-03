<?php

namespace App\Mail;

use App\Models\DuesInvoice;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class DuesPaymentLinkMail extends Mailable
{
    public function __construct(public DuesInvoice $invoice) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: "Alumni dues {$this->invoice->period_label}: pay online");
    }

    public function content(): Content
    {
        return new Content(view: 'emails.dues-payment-link', with: ['url' => $this->invoice->payUrl()]);
    }
}
