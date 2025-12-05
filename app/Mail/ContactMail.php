<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ContactMail extends Mailable
{
    use Queueable, SerializesModels;

    public $data; // Variabel penampung data

    // 1. Terima data dari Controller
    public function __construct($isiPesan)
    {
        $this->data = $isiPesan;
    }

    // 2. Atur Subjek Email
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Pesan Baru dari Website Portofolio',
        );
    }

    // 3. Tentukan tampilan (View) isi emailnya
    public function content(): Content
    {
        return new Content(
            view: 'emails.pesan_masuk', // Kita akan buat file ini di langkah selanjutnya
        );
    }
}