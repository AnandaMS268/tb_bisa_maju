<?php

namespace App\Mail;

use App\Models\Barang;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class StockWarningMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Barang $barang) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '[PERINGATAN] Stok Barang Menipis - ' . $this->barang->nama_barang,
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.stock-warning',
            with: ['barang' => $this->barang],
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
