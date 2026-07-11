<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class MovimientoNotification extends Notification
{
    use Queueable;

    public $movimiento;

    public function __construct($movimiento)
    {
        $this->movimiento = $movimiento;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toArray($notifiable)
    {
        return [
            'tipo' => 'movimiento',
            'producto_id' => $this->movimiento->producto_id,
            'producto' => $this->movimiento->producto->nombre,
            'movimiento' => $this->movimiento->tipo,
            'cantidad' => $this->movimiento->cantidad,
        ];
    }
}