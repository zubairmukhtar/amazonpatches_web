<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OrderConfirmation extends Mailable
{
    use Queueable, SerializesModels;

    public $data;
    public $imagePaths;

    public function __construct($data, $imagePaths)
    {
        $this->data = $data;
        $this->imagePaths = $imagePaths;
    }

    public function build()
    {
        $email = $this->subject('Order Confirmation')
                      ->view('emails.order_confirmation')
                      ->with('data', $this->data);

        // Attach each image
        foreach ($this->imagePaths as $imagePath) {
            $email->attach(storage_path('app/public/' . $imagePath));
        }

        return $email;
    }
}
