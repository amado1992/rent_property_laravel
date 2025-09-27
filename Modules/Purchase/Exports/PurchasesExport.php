<?php

namespace Modules\Purchase\Exports;

use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithDrawings;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Events\AfterSheet;
use Maatwebsite\Excel\Events\BeforeExport;
use Modules\Configuration\Models\Configuration;
use Modules\Purchase\Dtos\PurchaseDto;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;

class PurchasesExport implements FromQuery, WithMapping, WithHeadings, WithColumnFormatting,WithCustomStartCell, WithEvents, WithDrawings, ShouldAutoSize
{
    use Exportable;

    protected $query, $count = 1;

    public function __construct($query)
    {
        $this->query = $query;
    }

    public function query()
    {
        return $this->query;
    }

    public function map($row): array
    {
        $purchase = new PurchaseDto($row);

        return [
            $this->count++,
            $purchase->number,
            $purchase->date,
            $purchase->provider ? $purchase->provider->reason_social : '',
            $purchase->branch_office->name,
            $purchase->user_employee->name . ' ' . $purchase->user_employee->last_name,
            getPaymentWayName($purchase->payment_way),
            $purchase->payment_date,
            $purchase->payment_format ? $purchase->payment_format->description : '',
            $purchase->total,
            $purchase->payment_status == 'PAGADA' ? 'Pagada' : ($purchase->payment_status == 'CANCELADA' ? 'Cancelada' : 'No Pagada'),
            $purchase->total_paid,
            $purchase->observations
        ];
    }

    public function headings(): array
    {
        return [
            'Cons.',
            'Número',
            'Fecha',
            'Proveedor',
            'Sucursal',
            'Trabajador',
            'Forma de Pago',
            'Fecha de Pago',
            'Formato de Pago',
            'Total',
            'Estado de Pago',
            'Total Pagado',
            'Observaciones'
        ];
    }

    public function columnFormats(): array
    {
        return [
            'K' => NumberFormat::FORMAT_CURRENCY_USD_SIMPLE,
            'M' => NumberFormat::FORMAT_CURRENCY_USD_SIMPLE
        ];
    }

    public function startCell(): string
    {
        return 'B7';
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                $sheet->setTitle('Facturas');
                $sheet->getStyle('D4')->getFont()->setBold(true)->setSize(14);
                $sheet->getStyle('A7:N7')->getFont()->setBold(true)->setSize(12);

                $sheet->mergeCells('D4:N4');
                $sheet->setCellValue('D4', "Facturas");
            },
            BeforeExport::class => function (BeforeExport $event) {
                $eventProperties = $event->writer->getDelegate()->getProperties();

                $eventProperties->setCreator('CRM Aceros W');
                $eventProperties->setTitle('Facturas');
            }
        ];
    }

    public function drawings()
    {
        $configuration = Configuration::find(1);

        $drawing = new Drawing();
        $drawing->setName('Logo');
        $drawing->setDescription('This is my logo');
        $drawing->setPath($configuration->file ? Storage::disk('public')->path($configuration->file->url) : null);
        $drawing->setHeight(90);
        $drawing->setCoordinates('B2');

        return $drawing;
    }
}
