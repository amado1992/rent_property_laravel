<?php

namespace App\Mail;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class BulkEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $data; // Propiedad pública para acceder a los datos en la vista

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(array $data)
    {
        $this->data = $data;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject($this->data['subject'] ?? 'Información Importante') // Asunto del correo
        ->view($this->data['view']) // Vista Blade para el cuerpo del correo
        ->with('data', $this->data['data']); // Pasar los datos a la vista (opcional, ya es accesible por $this->data)
    }
}
