<?php

namespace App\Notifications;

use App\Models\Producto;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Mail\StockBajoMail;
use Illuminate\Support\Facades\Mail;

class StockBajoNotification extends Notification
{
    use Queueable;

    protected $producto;

    public function __construct(Producto $producto)
    {
        $this->producto = $producto;
    }

    // Solo guardamos en base de datos (database).
    // El correo se envía manualmente en los controllers para tener
    // Control sobre a quién llega (solo admin_principal y admin).
    
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'tipo'         => 'stock_bajo',
            'producto_id'  => $this->producto->id,
            'producto'     => $this->producto->nombre,
            'cantidad'     => $this->producto->cantidad,
            'stock_minimo' => $this->producto->stock_minimo,
            'mensaje'      => 'Producto con stock bajo',
        ];
    }
}