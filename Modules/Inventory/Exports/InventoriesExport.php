<?php

namespace Modules\Inventory\Exports;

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
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;

/**
 * Class InventoriesExport
 * @package Modules\Inventory\Exports
 */
class InventoriesExport implements FromQuery, WithMapping, WithHeadings, ShouldAutoSize, WithCustomStartCell, WithColumnFormatting, WithDrawings, WithEvents
{
    use Exportable;

    protected $query;
    protected $start;
    protected $row;
    protected $totals;
    protected $title;

    public function __construct($query, $title = '')
    {
        $this->query = $query;
        $this->start = 1;
        $this->row = $this->start;
        $this->totals = [];
        $this->title = $title;
    }

    public function query()
    {
        return $this->query;
    }

    public function map($inventory): array
    {
        $this->row++;

        $branchOffices = !empty($inventory->branchOffices) ? $inventory->branchOffices->name : "";
        $product_name = $inventory->product_description ?? "";
        $product_number = $inventory->product_number ?? "";
        $category_name = $inventory->category_name ?? "";

        $date = (new Carbon($inventory->date_created))->format('d-m-Y');

        return [
            $inventory->folio,
            $product_number . '-'. $product_name,
            $category_name,
            $date,
            $inventory->quantity,
            $branchOffices,
            $inventory->provider_reason_social
        ];
    }

    public function headings(): array
    {
        return [
            'INVENTARIO',
            'NOMBRE',
            'CATEGORÍA',
            'FECHA',
            'CANTIDAD',
            'SUCURSAL',
            'PROVEEDOR',
        ];
    }

    public function startCell(): string
    {
        return "A$this->start";
    }

    public function columnFormats(): array
    {
        return [];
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
            $drawing->setWidth(72);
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

                $sheet->getStyle("A$this->start:G$this->start")
                    ->getFont()
                    ->setSize(11)
                    ->setBold(true)
                    ->getColor()
                    ->setARGB('FFFFFF'); // Letra blanca

                $sheet->getStyle("A$this->start:G$this->start")
                    ->getFill()
                    ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                    ->getStartColor()
                    ->setARGB('073763'); // Fondo azul

                $sheet->getStyle("A$this->start:G$this->start")
                    ->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_LEFT);

                $init = $this->start + 1;
                $sheet->getStyle("A$init:G$this->row")
                    ->getFont()
                    ->setSize(11);
                $sheet->getStyle("A$init:G$this->row")
                    ->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_LEFT);
            },
            BeforeExport::class => function (BeforeExport $event) {
                $eventProperties = $event->writer->getDelegate()->getProperties();

                $eventProperties->setCreator('Magno');
                $eventProperties->setTitle('Inventarios');
            }
        ];
    }
}
