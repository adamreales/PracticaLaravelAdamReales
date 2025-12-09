<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class EliminarRutaMail extends Mailable
{
    use Queueable, SerializesModels;

    public $ruta;

    public function __construct($ruta)
    {
        $this->ruta = $ruta;
    }

    public function build()
    {  
        return $this->subject('Ruta Cancelada')
                    ->view('emails.EliminarRutaCorreo')  ;
    }
}
