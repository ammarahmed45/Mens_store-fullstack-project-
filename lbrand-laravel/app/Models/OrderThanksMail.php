<?php

namespace App\Models;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Database\Eloquent\Model;

class OrderThanksMail extends Model
{
    use Queueable, SerializesModels;

    public $order;

    public function __construct($order)
    {
        $this->order = $order;
    }

    public function build()
    {
        $body = "
    Hello {$this->order->omail},<br><br>
    Thank you for your order 🎉 Here are your order details:<br>
    <ul>
        <li><strong>Price:</strong> {$this->order->oprice} EGP</li>
        <li><strong>Size:</strong> {$this->order->osize}</li>
        <li><strong>Color:</strong> {$this->order->ocolor}</li>
        <li><strong>Quantity:</strong> {$this->order->oquant}</li>
        <li><strong>Your location:</strong> {$this->order->message}</li>
    </ul>
    Your order is being processed and will be delivered to you soon 🚚✨<br><br>
    Best regards,<br>
    The " . config('app.name') . " Team
";

        return $this->subject('Thank you for your order 🎉')
            ->html($body);
    }
}
