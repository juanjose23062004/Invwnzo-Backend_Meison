<?php

namespace App\Notifications;

use App\Models\Producto;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class StockCeroNotification extends Notification
{
    use Queueable;

    protected $producto;

    public function __construct(Producto $producto)
    {
        $this->producto = $producto;
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'tipo'        => 'sin_stock',
            'producto_id' => $this->producto->id,
            'producto'    => $this->producto->nombre,
            'cantidad'    => $this->producto->cantidad,
            'mensaje'     => 'Producto sin stock',
        ];
    }
}