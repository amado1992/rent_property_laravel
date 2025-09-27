<?php

namespace Modules\Payment\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Modules\Common\Http\Controllers\Api\CommonController;
use Modules\Payment\Dtos\PaymentDto;
use Modules\Payment\Models\Payment;
use Modules\Payment\Repositories\PaymentRepository;

class PdfPaymentReceiptController extends CommonController
{
    /**
     * @var PaymentRepository
     */
    private $repository;

    public function __construct(PaymentRepository $repository)
    {
        $this->repository = $repository;
    }

    public function generatePdfPaymentReceipt(Request $request)
    {
        try {
            $paymentId = $request->query('paymentId');
            $name = $request->query('name');
            $payment = Payment::query()->find($paymentId);

            if (empty($payment)) {
                return $this->sendError('Not Found', ['errors' => [
                    'not_found' => __('common::msgs.el_model_not_found', [
                        'model' => trans_choice('contract::msgs.label_contract', 1)
                    ])
                ]]);
            }

            $dto = new PaymentDto($payment);

            $start = !empty($dto->expiration_start_date) ? ucfirst(Carbon::parse($dto->expiration_start_date)
                ->locale('es')
                ->translatedFormat('F j, Y')) : '';

            $end = !empty($dto->expiration_end_date) ? ucfirst(Carbon::parse($dto->expiration_end_date)
                ->locale('es')
                ->translatedFormat('F j, Y')) : '';

            $data = [
                'subject' => 'Comprobante de pago de renta',
                'logo_url' => asset('images/homie_logo.png'),
                'property_address' => $dto->contract->property->inline_address,
                'owner_name' =>  $dto->contract->property->proprietors[0]->reason_social,
                'tenant_name' => $dto->contract->customer->reason_social,
                'payment_concept_period' => 'Periodo de pago',
                'payment_period_start' => $start,
                'payment_period_end' => $end,
                'rent_amount_formatted' => '$'.$dto->amount_money,
                'payment_date_formatted' => now()->format('d/m/Y, H:i:sA'),
            ];

            $pdf = PDF::loadView('payment::pdf.payment', $data);

            return $pdf->download($name);

        } catch (Exception $exception) {
            return $this->sendError('Internal Server Error', ['errors' => [
                'unknown' => __('common::msgs.msg_error_contact_the_administrator')
            ]], 500);
        }
    }
}
