<?php

namespace Modules\Payment\Exports;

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
 * Class PaidExport
 * @package Modules\Expense\Exports
 */
class PaidExport implements FromQuery, WithMapping, WithHeadings, ShouldAutoSize, WithCustomStartCell, WithColumnFormatting, WithDrawings, WithEvents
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
            'expense_amount' => 0.00,
            'iva' => 0.00,
            'price_with_vat' => 0.00,
            'fee' => 0.00,
            'price_with_vat_and_fee' => 0.00,
            'transfer' => 0.00,
        ];
    }

    public function query()
    {
        return $this->query;
    }

    public function map($row): array
    {
        $this->row++;

        $this->totals['expense_amount'] += $row->expense_amount;
        $this->totals['iva'] += $row->iva_base_currency;
        $this->totals['price_with_vat'] += $row->price_with_vat;
        $this->totals['fee'] += $row->fee_base_currency;
        $this->totals['price_with_vat_and_fee'] += $row->price_with_vat_and_fee;
        $this->totals['transfer'] += $row->payment_amount_money;

        $payment_paid_date = (new Carbon($row->payment_paid_date))->format('d-m-Y');

        $lease_start_date = (new Carbon($row->lease_start_date))->format('d-m-Y');
        $lease_end_date = (new Carbon($row->lease_end_date))->format('d-m-Y');

        return [
           !empty($row->contract_folio) ? "Annex " . $row->contract_folio . ' ' . (int)$row->contract_percent . '% From: ' . $lease_start_date . ' To: ' . $lease_end_date : '',
            $row->property_name,
            $row->expense_amount,
            $row->iva_base_currency,
            $row->price_with_vat,
            '$' . $row->fee_base_currency . ' ' . (int)$row->expense_percent . '%',
            $row->price_with_vat_and_fee,
            $row->payment_amount_money,
            $payment_paid_date,
            $row->mi_x
        ];
    }

    public function headings(): array
    {
        return [
            'ANEXOS',
            'DEPTOS',
            'PRECIO MX SIN IVA',
            'IVA ' . 16 . '%',
            'PRECIO MX CON IVA',
            'FEE CB',
            'PRECIO MX CON IVA + FEE CB',
            'TRANSFERENCIA',
            'FECHA',
            'MI'
        ];
    }

    public function startCell(): string
    {
        return "A$this->start";
    }

    public function columnFormats(): array
    {
        return [
            'C' => NumberFormat::FORMAT_CURRENCY_USD,
            'D' => NumberFormat::FORMAT_CURRENCY_USD,
            'E' => NumberFormat::FORMAT_CURRENCY_USD,
            'F' => NumberFormat::FORMAT_CURRENCY_USD,
            'G' => NumberFormat::FORMAT_CURRENCY_USD,
            'H' => NumberFormat::FORMAT_CURRENCY_USD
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

                $sheet->getStyle("A$this->start:J$this->start")
                    ->getFont()
                    ->setSize(11)
                    ->setBold(true)
                    ->getColor()
                    ->setARGB('FFFFFF'); // Letra blanca

                $sheet->getStyle("A$this->start:J$this->start")
                    ->getFill()
                    ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                    ->getStartColor()
                    ->setARGB('073763'); // Fondo azul

                $sheet->getStyle("A$this->start:J$this->start")
                    ->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_LEFT);

                $init = $this->start + 1;
                $sheet->getStyle("A$init:J$this->row")
                    ->getFont()
                    ->setSize(11);
                $sheet->getStyle("A$init:J$this->row")
                    ->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_LEFT);

                $this->row += 1;
                $sheet->getStyle("C$this->row")->getFont()
                    ->setBold(true)
                    ->setSize(11);
                $sheet->getStyle("C$this->row")
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_USD);
                $sheet->getStyle("C$this->row")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
                $sheet->setCellValue("C$this->row", $this->totals['expense_amount']);

                $sheet->getStyle("D$this->row")->getFont()
                    ->setBold(true)
                    ->setSize(11);
                $sheet->getStyle("D$this->row")
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_USD);
                $sheet->getStyle("D$this->row")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
                $sheet->setCellValue("D$this->row", $this->totals['iva']);

                $sheet->getStyle("E$this->row")->getFont()
                    ->setBold(true)
                    ->setSize(11);
                $sheet->getStyle("E$this->row")
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_USD);
                $sheet->getStyle("E$this->row")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
                $sheet->setCellValue("E$this->row", $this->totals['price_with_vat']);

                $sheet->getStyle("F$this->row")->getFont()
                    ->setBold(true)
                    ->setSize(11);
                $sheet->getStyle("F$this->row")
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_USD);
                $sheet->getStyle("F$this->row")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
                $sheet->setCellValue("F$this->row", $this->totals['fee']);

                $sheet->getStyle("G$this->row")->getFont()
                    ->setBold(true)
                    ->setSize(11);
                $sheet->getStyle("G$this->row")
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_USD);
                $sheet->getStyle("G$this->row")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
                $sheet->setCellValue("G$this->row", $this->totals['price_with_vat_and_fee']);

                $sheet->getStyle("H$this->row")->getFont()
                    ->setBold(true)
                    ->setSize(11);
                $sheet->getStyle("H$this->row")
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_USD);
                $sheet->getStyle("H$this->row")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
                $sheet->setCellValue("H$this->row", $this->totals['transfer']);

            },
            BeforeExport::class => function (BeforeExport $event) {
                $eventProperties = $event->writer->getDelegate()->getProperties();

                $eventProperties->setCreator('Magno');
                $eventProperties->setTitle('Operation');
            }
        ];
    }
}
