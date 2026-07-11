<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class StockBajoMail extends Mailable
{
    use Queueable, SerializesModels;

    public $producto;

    public function __construct($producto)
    {
        $this->producto = $producto;
    }

    public function build()
    {
        return $this->subject('Alerta de Stock Bajo – Invenzo')
            ->view('emails.stock-bajo');
    }
}