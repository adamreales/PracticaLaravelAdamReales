<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ConfirmarReservaMail extends Mailable
{
    use Queueable, SerializesModels;

    public $reserva;
    public $ruta;

    public function __construct($reserva, $ruta)
    {
        $this->reserva = $reserva;
        $this->ruta = $ruta;
    }

    public function build()
    {
        return $this->subject('Confirmación de Reserva')
                    ->view('emails.confirmar_reserva');
    }
}
