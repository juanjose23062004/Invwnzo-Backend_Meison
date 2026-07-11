<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ProductoNuevoNotification extends Notification
{
    use Queueable;

    public $producto;

    public function __construct($producto)
    {
        $this->producto = $producto;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toArray($notifiable)
    {
        return [
            'tipo' => 'producto_nuevo',
            'producto_id' => $this->producto->id,
            'producto' => $this->producto->nombre,
        ];
    }
}