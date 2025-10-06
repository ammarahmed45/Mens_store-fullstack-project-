<?php

namespace App\Mail; // خليه في Mail مش Models

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\Order;

class OrderThanksMail extends Mailable
{
    use Queueable, SerializesModels;

    public $order;

    public function __construct(Order $order)
    {
        $this->order = $order;
    }

    public function build()
    {
        $body = "
            Dear {$this->order->omail},<br><br>
            Thank you for your order 🎉 Here are your order details:<br>
            <ul>
                <li><strong>Price:</strong> {$this->order->oprice} EGP</li>
                <li><strong>Size:</strong> {$this->order->osize}</li>
                <li><strong>Color:</strong> {$this->order->ocolor}</li>
                <li><strong>Quantity:</strong> {$this->order->oquant}</li>
                <li><strong>Your location:</strong> {$this->order->message}</li>
            </ul>
            Your order is being under review and will be delivered to you soon when it be ready 🚚✨<br><br>
            Best regards,<br>
            The CLASSEND Team
        ";

        return $this->subject('CLASSEND Mens Brand')
            ->html($body);
    }
}
