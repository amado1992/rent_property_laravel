<?php

namespace Modules\Order\Exports;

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
 * Class OrdersExport
 * @package Modules\Order\Exports
 */
class OrdersExport implements FromQuery, WithMapping, WithHeadings, ShouldAutoSize, WithCustomStartCell, WithColumnFormatting, WithDrawings, WithEvents
{
    use Exportable;

    protected $query;
    protected $start;
    protected $row;
    protected $totals;

    public function __construct($query)
    {
        $this->query = $query;
        $this->start = 4;
        $this->row = $this->start;
        $this->totals = [
            'quantity' => 0,
            'sales_price' => 0,
            'revenues' => 0,
        ];
    }

    public function query()
    {
        return $this->query;
    }

    public function map($order): array
    {
        $this->row++;

        $this->totals['quantity'] += $order->quantity;
        $this->totals['sales_price'] += $order->sales_price;
        $this->totals['revenues'] += $order->revenues;

        $patient = !empty($order->customer) ? $order->customer->reason_social : "";
        $branchOffices = !empty($order->branchOffices) ? $order->branchOffices->name : "";
        $product = !empty($order->product) ? $order->product->number.'-'.$order->product->description : "";

        return [
            $order->folio,
            $patient,
            $product,
            $branchOffices,
            $order->date_created,
            $order->quantity,
            $order->sales_price,
            $order->revenues,

        ];
    }

    public function headings(): array
    {
        return [
            'ORDEN',
            'PACIENTE',
            'PRODUCTO',
            'SUCURSAL',
            'FECHA DE CREACIÓN',
            'CANTIDAD',
            'PRECIO DE VENTA',
            'INGRESOS'
        ];
    }

    public function startCell(): string
    {
        return "A$this->start";
    }

    public function columnFormats(): array
    {
        return [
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

                $sheet->setTitle('Ordenes');
                $sheet->mergeCells('D3:D3');
                $sheet->getStyle("D3:D3")
                    ->getFont()
                    ->setSize(16)
                    ->setBold(true)
                    ->getColor()
                    ->setARGB('1577c0');
                $sheet->setCellValue("D3", "ORDENES");
                $sheet->getStyle("D3:D3")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                $sheet->mergeCells('C1:C3');

                $sheet->getStyle("A$this->start:H$this->start")
                    ->getFont()
                    ->setSize(11)
                    ->setBold(true)
                    ->getColor()
                    ->setARGB('1577c0');
                $sheet->getStyle("A$this->start:H$this->start")
                    ->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_CENTER);

                $init = $this->start + 1;
                $sheet->getStyle("A$init:F$this->row")
                    ->getFont()
                    ->setSize(11);
                $sheet->getStyle("A$init:F$this->row");

                $sheet->getStyle("G$init:H$this->row")
                    ->getFont()
                    ->setSize(11);
                $sheet->getStyle("G$init:H$this->row")
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_USD);

                $this->row += 1;
                $sheet->getStyle("F$this->row")->getFont()
                    ->setBold(true)
                    ->setSize(11);
                $sheet->getStyle("F$this->row");
                $sheet->getStyle("F$this->row")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                $sheet->setCellValue("F$this->row", $this->totals['quantity']);

                $sheet->getStyle("G$this->row")->getFont()
                    ->setBold(true)
                    ->setSize(11);
                $sheet->getStyle("G$this->row")
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_USD);
                $sheet->getStyle("G$this->row")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                $sheet->setCellValue("G$this->row", $this->totals['sales_price']);

                $sheet->getStyle("H$this->row")->getFont()
                    ->setBold(true)
                    ->setSize(11);
                $sheet->getStyle("H$this->row")
                    ->getNumberFormat()
                    ->setFormatCode(NumberFormat::FORMAT_CURRENCY_USD);
                $sheet->getStyle("H$this->row")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                $sheet->setCellValue("H$this->row", $this->totals['revenues']);
            },
            BeforeExport::class => function (BeforeExport $event) {
                $eventProperties = $event->writer->getDelegate()->getProperties();

                $eventProperties->setCreator('Alcon');
                $eventProperties->setTitle('Ordenes');
            }
        ];
    }
}
