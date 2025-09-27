<?php

namespace Modules\Expense\Exports;

use Carbon\Carbon;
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
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;

/**
 * Class CollectionServiceFeeExport
 * @package Modules\Expense\Exports
 */
class CollectionServiceFeeExport implements FromQuery, WithMapping, WithHeadings, ShouldAutoSize, WithCustomStartCell, WithColumnFormatting, WithDrawings, WithEvents
{
    use Exportable;

    protected $query;
    protected $start;
    protected $row;
    protected $totals;
    public function __construct($query)
    {
        $this->query = $query;
        $this->start = 1;
        $this->row = $this->start;
        $this->totals = [
            'total' => 0.00,
            'total_target' => 0.00
        ];
    }

    public function query()
    {
        return $this->query;
    }

    public function map($row): array
    {
        $this->row++;
        $this->totals['total'] += $row->fee_base_currency;
        $this->totals['total_target'] += $row->fee_target_currency;

        return [
            $row->service_name . ' ' . (int)$row->service_percent.'%',
            $row->fee_base_currency
        ];
    }

    public function headings(): array
    {
        return [
            'CONCEPT',
            'TOTAL MXN'
        ];
    }

    public function startCell(): string
    {
        return "A$this->start";
    }

    public function columnFormats(): array
    {
        return [
            'B' => NumberFormat::FORMAT_CURRENCY_USD,
            'C' => NumberFormat::FORMAT_CURRENCY_USD,
            'D' => NumberFormat::FORMAT_CURRENCY_USD,
            'E' => NumberFormat::FORMAT_CURRENCY_USD,
            'F' => NumberFormat::FORMAT_CURRENCY_USD,
            'G' => NumberFormat::FORMAT_CURRENCY_USD,
            'I' => NumberFormat::FORMAT_CURRENCY_USD
        ];
    }

    public function drawings()
    {
        $configuration = Configuration::find(1);

        if ($configuration->file) {
            $drawing = new Drawing();
            $drawing->setName('Logo');
            $drawing->setDescription('This is my logo');
            $drawing->setPath(Storage::disk('public')->path($configuration->file->url));
            $drawing->setHeight(72);
            $drawing->setCoordinates('C1');
            return $drawing;
        } else
            return [];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                $sheet->getStyle("A$this->start:B$this->start")
                    ->getFont()
                    ->setSize(11)
                    ->setBold(true)
                    ->getColor()
                    ->setARGB('FFFFFF'); // Letra blanca

                $sheet->getStyle("A$this->start:B$this->start")
                    ->getFill()
                    ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                    ->getStartColor()
                    ->setARGB('073763'); // Fondo azul

                $sheet->getStyle("A$this->start:B$this->start")
                    ->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_LEFT);

                $init = $this->start + 1;
                $sheet->getStyle("A$init:B$this->row")
                    ->getFont()
                    ->setSize(11);
                $sheet->getStyle("A$init:B$this->row")
                    ->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_LEFT);

                $sheet->getStyle("DB$this->row")->getFont()
                    ->setBold(true)
                    ->setSize(11);
                $sheet->getStyle("B$this->row")
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_USD);
                $sheet->getStyle("B$this->row")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
                $sheet->setCellValue("B$this->row", $this->totals['total']);
            },
            BeforeExport::class => function (BeforeExport $event) {
                $eventProperties = $event->writer->getDelegate()->getProperties();

                $eventProperties->setCreator('Magno');
                $eventProperties->setTitle('Operation');
            }
        ];
    }
}
