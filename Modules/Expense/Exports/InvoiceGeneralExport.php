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
 * Class InvoiceGeneralExport
 * @package Modules\Expense\Exports
 */
class InvoiceGeneralExport implements FromQuery, WithMapping, WithHeadings, ShouldAutoSize, WithCustomStartCell, WithColumnFormatting, WithDrawings, WithEvents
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
            'subtotal' => 0.00,
            'iva' => 0.00,
            'total' => 0.00,
            'subtotal_target' => 0.00,
            'iva_target' => 0.00,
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

        $this->totals['subtotal'] += $row->amount_money;
        $this->totals['iva'] += $row->iva_base_currency;
        $this->totals['total'] += $row->total_base_currency;

        $this->totals['subtotal_target'] += $row->amount_money_target_currency;
        $this->totals['iva_target'] += $row->iva_target_currency;
        $this->totals['total_target'] += $row->total_target_currency;

        return [
            'Annex ' . $row->contract_folio,
            $row->amount_money,
            $row->iva_base_currency,
            $row->total_base_currency,
            $row->amount_money_target_currency,
            $row->iva_target_currency,
            $row->total_target_currency,
            $row->average_currency_date,
            $row->average_currency_rate
        ];
    }

    public function headings(): array
    {
        return [
            'DESCRIPTION',
            'IMPORTE MXN',
            'IVA MXN',
            'TOTAL MXN',
            'IMPORTE USD',
            'IVA USD',
            'TOTAL USD',
            'FECHA TC',
            'TC'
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

                $sheet->getStyle("A$this->start:I$this->start")
                    ->getFont()
                    ->setSize(11)
                    ->setBold(true)
                    ->getColor()
                    ->setARGB('FFFFFF'); // Letra blanca

                $sheet->getStyle("A$this->start:I$this->start")
                    ->getFill()
                    ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                    ->getStartColor()
                    ->setARGB('073763'); // Fondo azul

                $sheet->getStyle("A$this->start:I$this->start")
                    ->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_LEFT);

                $init = $this->start + 1;
                $sheet->getStyle("A$init:I$this->row")
                    ->getFont()
                    ->setSize(11);
                $sheet->getStyle("A$init:I$this->row")
                    ->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_LEFT);

                $this->row += 1;
                $sheet->getStyle("B$this->row")->getFont()
                    ->setBold(true)
                    ->setSize(11);
                $sheet->getStyle("B$this->row")
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_USD);
                $sheet->getStyle("B$this->row")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
                $sheet->setCellValue("B$this->row", $this->totals['subtotal']);

                $sheet->getStyle("C$this->row")->getFont()
                    ->setBold(true)
                    ->setSize(11);
                $sheet->getStyle("C$this->row")
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_USD);
                $sheet->getStyle("C$this->row")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
                $sheet->setCellValue("C$this->row", $this->totals['iva']);

                $sheet->getStyle("D$this->row")->getFont()
                    ->setBold(true)
                    ->setSize(11);
                $sheet->getStyle("D$this->row")
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_USD);
                $sheet->getStyle("D$this->row")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
                $sheet->setCellValue("D$this->row", $this->totals['total']);

                $sheet->getStyle("E$this->row")->getFont()
                    ->setBold(true)
                    ->setSize(11);
                $sheet->getStyle("E$this->row")
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_USD);
                $sheet->getStyle("E$this->row")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
                $sheet->setCellValue("E$this->row", $this->totals['subtotal_target']);

                $sheet->getStyle("F$this->row")->getFont()
                    ->setBold(true)
                    ->setSize(11);
                $sheet->getStyle("F$this->row")
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_USD);
                $sheet->getStyle("F$this->row")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
                $sheet->setCellValue("F$this->row", $this->totals['iva_target']);

                $sheet->getStyle("G$this->row")->getFont()
                    ->setBold(true)
                    ->setSize(11);
                $sheet->getStyle("G$this->row")
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_USD);
                $sheet->getStyle("G$this->row")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
                $sheet->setCellValue("G$this->row", $this->totals['total_target']);
            },
            BeforeExport::class => function (BeforeExport $event) {
                $eventProperties = $event->writer->getDelegate()->getProperties();

                $eventProperties->setCreator('Magno');
                $eventProperties->setTitle('Operation');
            }
        ];
    }
}
