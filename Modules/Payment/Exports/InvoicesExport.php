<?php

namespace Modules\Payment\Exports;

use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithDrawings;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Events\AfterSheet;
use Maatwebsite\Excel\Events\BeforeExport;
use Modules\Configuration\Models\Configuration;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class InvoicesExport implements FromCollection, WithHeadings, ShouldAutoSize, WithCustomStartCell, WithColumnFormatting, WithDrawings, WithEvents
{
    use Exportable;

    protected $organizedInvoices;
    protected $start;
    protected $row;

    public function __construct($organizedInvoices)
    {
        $this->organizedInvoices = $organizedInvoices;
        $this->start = 1;
        $this->row = $this->start;
    }

    public function collection()
    {
        $rows = collect();

        foreach ($this->organizedInvoices as $invoice) {
            // Encabezado Factura MXN
            $rows->push([
                'FACTURA ' . $invoice['contract'] . ' ' . strtoupper($invoice['property']),
                '', ''
            ]);

            // Encabezados de columna
            $rows->push([
                'CONCEPTO', 'Price (MX)', 'Factura'
            ]);

            // Detalles de meses
            foreach ($invoice['months'] as $monthPayments) {
                $payment = $monthPayments->first();
                $monthName = Carbon::parse($payment->payment_paid_date)->format('F Y');

                $rows->push([
                    'Annex ' . $invoice['contract'] . ' 1 Month of rent ' . $monthName,
                    '$ ' . number_format($payment->payment_amount_money, 2),
                    $payment->payment_folio
                ]);
            }

            // Comisión
            if ($invoice['totals']['mxn']['fee'] > 0) {
                $rows->push([
                    'Annex ' . $invoice['contract'] . ' FEE COLOWELL BANKER MAGNO ' . ((int)$payment->expense_percent) . '%',
                    '$ ' . number_format($invoice['totals']['mxn']['fee'], 2),
                    ''
                ]);
            }

            // IVA
            $rows->push([
                'IVA 0%', '-', '-'
            ]);

            // Total
            $rows->push([
                'TOTAL',
                '$ ' . number_format($invoice['totals']['mxn']['total'], 2),
                ''
            ]);

            // Separador
            $rows->push(['---', '', '']);

            // Sección USD
            $rows->push(['USD', '', '']);
            $rows->push([
                'FACTURA ' . $invoice['contract'] . ' ' . strtoupper($invoice['property']),
                '', ''
            ]);
            $rows->push([
                'CONCEPTO', 'Price (USD)', 'TC'
            ]);

            foreach ($invoice['months'] as $monthPayments) {
                $payment = $monthPayments->first();
                $monthName = Carbon::parse($payment->payment_paid_date)->format('F Y');

                $rows->push([
                    'Annex ' . $invoice['contract'] . ' 1 Month of rent ' . $monthName,
                    '$ ' . number_format($payment->amount_money_target_currency, 2),
                    $payment->payment_currency_rate
                ]);
            }

            if ($invoice['totals']['usd']['fee'] > 0) {
                $rows->push([
                    'Annex ' . $invoice['contract'] . ' FEE COLOWELL BANKER MAGNO ' . ((int)$payment->expense_percent) . '%',
                    '$ ' . number_format($invoice['totals']['usd']['fee'], 2),
                    ''
                ]);
            }

            $rows->push([
                'IVA 0%', '-', '-'
            ]);

            $rows->push([
                'TOTAL',
                '$ ' . number_format($invoice['totals']['usd']['total'], 2),
                ''
            ]);

            // Separador entre facturas
            $rows->push(['---', '', '']);
            $rows->push(['', '', '']);
        }

        return $rows;
    }

    public function headings(): array
    {
        return [];
    }

    public function startCell(): string
    {
        return "A{$this->start}";
    }

    public function columnFormats(): array
    {
        return [
            'B' => NumberFormat::FORMAT_CURRENCY_USD,
            'C' => NumberFormat::FORMAT_CURRENCY_USD,
            'D' => NumberFormat::FORMAT_CURRENCY_USD,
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
        } else {
            return [];
        }
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                // Estilo para títulos de factura
                $sheet->getStyle("A1:C{$sheet->getHighestRow()}")
                    ->getFont()
                    ->setSize(11);

                // Estilo para encabezados de sección
                $sheet->getStyle("A1:C{$sheet->getHighestRow()}")
                    ->applyFromArray([
                        'font' => [
                            'bold' => false,
                            'color' => ['argb' => '000000'],
                        ],
                        'fill' => [
                            'fillType' => Fill::FILL_NONE,
                        ],
                    ]);

                // Bordes para las celdas con datos
                $sheet->getStyle("A1:C{$sheet->getHighestRow()}")
                    ->applyFromArray([
                        'borders' => [
                            'allBorders' => [
                                'borderStyle' => Border::BORDER_THIN,
                                'color' => ['argb' => '000000'],
                            ],
                        ],
                    ]);

                // Alineación
                $sheet->getStyle("A1:C{$sheet->getHighestRow()}")
                    ->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_LEFT)
                    ->setVertical(Alignment::VERTICAL_CENTER);

                // Autoajustar columnas
                foreach (range('A', 'C') as $column) {
                    $sheet->getColumnDimension($column)->setAutoSize(true);
                }

                // Estilo para filas de total
                $highestRow = $sheet->getHighestRow();
                for ($row = 1; $row <= $highestRow; $row++) {
                    $cellValue = $sheet->getCell("A{$row}")->getValue();
                    if ($cellValue === 'TOTAL') {
                        $sheet->getStyle("A{$row}:C{$row}")
                            ->getFont()
                            ->setBold(true);
                    }
                }
            },
            BeforeExport::class => function (BeforeExport $event) {
                $eventProperties = $event->writer->getDelegate()->getProperties();
                $eventProperties->setCreator('Magno');
                $eventProperties->setTitle('Facturas');
            }
        ];
    }
}
