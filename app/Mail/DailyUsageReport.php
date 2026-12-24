<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class DailyUsageReport extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $reportDate,
        public int $articleViews,
        public int $newComments,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Ежедневная статистика сайта за '.$this->reportDate,
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.daily-usage-report');
    }
}
