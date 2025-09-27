<?php

namespace Modules\Quotation\Exports;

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
use Modules\Quotation\Dtos\QuotationDto;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;

class QuotationsExport implements FromQuery, WithMapping, WithHeadings, WithColumnFormatting,WithCustomStartCell, WithEvents, WithDrawings, ShouldAutoSize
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
        $quotation = new QuotationDto($row);

        return [
            $this->count++,
            $quotation->number,
            $quotation->creation_date,
            $quotation->expiration_date,
            $quotation->customer->reason_social,
            $quotation->contact ? $quotation->contact->name : '',
            $quotation->branch_office->name,
            $quotation->status,
            $quotation->total,
            $quotation->seller,
            $quotation->observations
        ];
    }

    public function headings(): array
    {
        return [
            'Cons.',
            'Número',
            'Fecha de Creación',
            'Fecha de Vencimiento',
            'Cliente',
            'Contacto',
            'Sucursal',
            'Estado',
            'Total',
            'Vendedor',
            'Observaciones'
        ];
    }

    public function columnFormats(): array
    {
        return [
            'J' => NumberFormat::FORMAT_CURRENCY_USD_SIMPLE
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

                $sheet->setTitle('Cotizaciones');
                $sheet->getStyle('D4')->getFont()->setBold(true)->setSize(14);
                $sheet->getStyle('A7:L7')->getFont()->setBold(true)->setSize(12);

                $sheet->mergeCells('D4:L4');
                $sheet->setCellValue('D4', "Cotizaciones");
            },
            BeforeExport::class => function (BeforeExport $event) {
                $eventProperties = $event->writer->getDelegate()->getProperties();

                $eventProperties->setCreator('CRM Aceros W');
                $eventProperties->setTitle('Cotizaciones');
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
