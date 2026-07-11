<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class StockCeroMail extends Mailable
{
    use Queueable, SerializesModels;

    public $producto;

    public function __construct($producto)
    {
        $this->producto = $producto;
    }

    public function build()
    {
        return $this->subject('Producto Sin Stock – Invenzo')
            ->view('emails.stock-cero');
    }
}