<?php

namespace Modules\Quotation\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\App;
use Modules\Quotation\Models\Quotation;
use Modules\Quotation\Repositories\QuotationRepository;
use Ozorrilla\IReportParser\IReportParser;

class EmailQuotationNotification extends Notification
{
    use Queueable;

    public $quotation;

    /**
     * Create a new notification instance.
     *
     * @param Quotation $quotation
     */
    public function __construct(Quotation $quotation)
    {
        $this->quotation = $quotation;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param mixed $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param mixed $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {
        $name = $this->quotation->customer->reason_social;
        if ($this->quotation->customerContact) {
            $name = $this->quotation->customerContact->name;
        }

        $products = array();
        foreach ($this->quotation->products as $quotationProduct) {
            $products[] = [
                'number' => $quotationProduct->product->number,
                'description' => $quotationProduct->description,
                'amount_piece' => $quotationProduct->amount_piece,
                'amount_kilograms' => $quotationProduct->amount_kilograms,
                'price' => $quotationProduct->price,
                'unit_measurement' => $quotationProduct->product->unitMeasurement->description,
                'vat_applied' => $quotationProduct->vat_applied,
                'discount_applied' => $quotationProduct->discount_applied,
                'total' => $quotationProduct->total,
                'observations' => $quotationProduct->observations
            ];
        }

        $quotationRepository = App::make(QuotationRepository::class);
        $parameters = $quotationRepository->getParametersToPrint($this->quotation->id);

        $path = base_path('Modules/Quotation/Reports/');
        $xml_string = file_get_contents($path . "/quotation.jrxml");
        $report = new IReportParser();
        $report->loadFromXml($xml_string, $products, $parameters);
        $pdf = $report->show('emails/quotations/Cotizacion ' . $this->quotation->number . '.pdf', 'F');

        return (new MailMessage)
            ->greeting('Hola ' . $name)
            ->subject('Envio de Cotización.')
            ->salutation('Saludos')
            ->line('Estimado(a) cliente: Por este medio le estamos enviando su cotización.')
            ->attach($pdf);
    }

    /**
     * Get the array representation of the notification.
     *
     * @param mixed $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {
        return [
            //
        ];
    }
}
