<?php

namespace App\Console\Commands;

use App\Jobs\SendBulkEmailJob;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Modules\Contract\Models\Contract;
use Modules\Payment\Dtos\PaymentDto;
use Modules\Payment\Models\Payment;

class GeneratePaymentReceipts extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'command:name';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return void
     */
    public function handle(): void
    {
        Contract::query()->chunk(50, function ($contracts) {
            foreach ($contracts as $contract) {
                $lastPayment = Payment::query()->where('contracts_id', $contract->id)
                    ->latest('expiration_end_date')
                    ->first();

                if ($lastPayment) {
                    $days = $lastPayment->payment_term != 0 ? $lastPayment->payment_term : $contract->payment_term;

                    $start = Carbon::parse($lastPayment->expiration_end_date);
                    $dateCurrent = Carbon::now();

                    $diffInDays = $start->diffInDays($dateCurrent);

                    // Is date is in the future
                    if (!Carbon::parse($lastPayment->expiration_end_date)->addDays($days)->isPast() && $diffInDays == ($days - 3)) {

                        // Calcular el período del recibo
                        $paymentPeriodStart = !empty($lastPayment->expiration_end_date) ? Carbon::parse($lastPayment->expiration_end_date)->addDays(1)->toDateString() : Carbon::now()->startOfMonth()->toDateString();
                        $paymentPeriodEnd = Carbon::parse($paymentPeriodStart)->addDays($days - 1)->toDateString();

                        // Crear el recibo de pago en la base de datos
                        $payment = Payment::query()->create([
                            'date_created' => $dateCurrent->toDateTimeString(),
                            'payment_term' => $days,
                            'payment_formats_id' => $contract->payment_formats_id,
                            'status' => 'PENDIENTE',
                            'amount_money' => $contract->total_final_expense,
                            'contracts_id' => $contract->id,
                            'expiration_start_date' => $paymentPeriodStart,
                            'expiration_end_date' => $paymentPeriodEnd
                        ]);

                        $paymentDto = new PaymentDto($payment);
                        $customer = $paymentDto->contract->customer;

                        try {
                            $this->sendToUser($customer, $paymentDto);
                        } catch (\Exception $exception) {
                            Log::error("Error in send email: {$exception->getMessage()}");
                            $this->info("Error in send email: {$exception->getMessage()}");
                        }

                        $this->info("Recibo de pago creado, ID: {$payment->id} ");
                    }
                }
            }
        });
    }

    public function sendToUser($user, PaymentDto $dto)
    {
        $start = !empty($dto->expiration_start_date) ? ucfirst(Carbon::parse($dto->expiration_start_date)
            ->locale('es')
            ->translatedFormat('F j, Y')) : '';

        $end = !empty($dto->expiration_end_date) ? ucfirst(Carbon::parse($dto->expiration_end_date)
            ->locale('es')
            ->translatedFormat('F j, Y')) : '';

        $_data = [
            'subject' => 'Recibo de Pago de Alquiler',
            'receipt_number' => $dto->folio,
            'expiration_start_date' => $start,
            'expiration_end_date' => $end,
            'property_address' => $dto->contract->property->inline_address,
            'payment_method' => $dto->paymentFormat->description,
            'payment_concept' => 'Pago de alquiler correspondiente a ' . $dto->payment_term,
            'payment_period' => $dto->payment_term,
            'total_amount' => $dto->amount_money,
            'property_identifier' => $dto->contract->property->name,
            'tenant_name' => $dto->contract->customer->reason_social,
            'contract' => $dto->contract->folio,
            'company_name' => config('app.name'),
            'thank_you_message' => 'Gracias por su pronto pago.',
            'contact_email' => 'info@magno.com',
            'website' => 'https://magno.com',
        ];

        $data = [
            'subject' => 'Recibo de pago',
            'view' => 'contract::emails.bulk_email',
            'data' => $_data
        ];

        SendBulkEmailJob::dispatch($user, $data)->onQueue('notifications');
    }
}
