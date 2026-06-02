<?php

namespace App\Mail;

use App\Models\RequestBarang;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class RequestBarangMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public RequestBarang $request) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '[REQUEST] Permintaan Barang - ' . $this->request->nama_barang,
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.request-barang',
            with: ['request' => $this->request],
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
