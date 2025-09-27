<?php

namespace Modules\CompanyAnnex\Exports;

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
 * Class AnnexExport
 * @package Modules\CompanyAnnex\Exports
 */
class AnnexExport implements FromQuery, WithMapping, WithHeadings, ShouldAutoSize, WithCustomStartCell, WithColumnFormatting, WithDrawings, WithEvents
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
        $this->totals = [];
    }

    public function query()
    {
        return $this->query;
    }

    public function map($row): array
    {
        $this->row++;

        $start = (new Carbon($row->lease_start_date))->format('d-m-Y');
        $end = (new Carbon($row->lease_end_date))->format('d-m-Y');
        $folio = $row->use_custom_folio ? $row->custom_folio : " " . strval($row->contract_folio);

        return [
            $row->company_name,
            $folio,
            $row->property_name ?? "",
            $start,
            $end,
            $row->percent.'%',
            $row->client_rental_price,
            $row->company_rental_price,
            $row->client_furniture_rental_price,
            $row->company_furniture_rental_price,
            $row->furniture_companies_name,
            $row->utility,
            $row->payment_comments,
            $row->signed_with_owner ? 'Sí' : 'No',
            $row->signed_seal ? 'Sí' : 'No',
            $row->no_pets ? 'Sí' : 'No',
            $row->status_company_name
        ];
    }

    public function headings(): array
    {
        return [
            'EMPRESA',
            'ANEXO',
            'DEPARTAMENTO',
            "INCIO RENTA",
            "FIN RENTA",
            "FEE",
            "RENTA CLIENTE",
            "RENTA EMPRESA",
            "RENTA MUEBLE CLIENTE",
            "RENTA MUEBLE EMPRESA",
            "EMPRESA PROVEEDORA DE MUEBLE",
            "UTILIDAD",
            "COMENTARIOS",
            "FIRMADO CON PROPIETARIO",
            "SELLO Y FIRMADO",
            "MASCOTA",
            "ESTADO"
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
            'H' => NumberFormat::FORMAT_CURRENCY_USD,
            'I' => NumberFormat::FORMAT_CURRENCY_USD,
            'J' => NumberFormat::FORMAT_CURRENCY_USD,
            'K' => NumberFormat::FORMAT_CURRENCY_USD,
            'L' => NumberFormat::FORMAT_CURRENCY_USD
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

                $sheet->getStyle("A$this->start:Q$this->start")
                    ->getFont()
                    ->setSize(11)
                    ->setBold(true)
                    ->getColor()
                    ->setARGB('FFFFFF'); // Letra blanca

                $sheet->getStyle("A$this->start:Q$this->start")
                    ->getFill()
                    ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                    ->getStartColor()
                    ->setARGB('073763'); // Fondo azul

                $sheet->getStyle("A$this->start:Q$this->start")
                    ->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_LEFT);

                $init = $this->start + 1;
                $sheet->getStyle("A$init:Q$this->row")
                    ->getFont()
                    ->setSize(11);
                $sheet->getStyle("A$init:Q$this->row")
                    ->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_LEFT);
            },
            BeforeExport::class => function (BeforeExport $event) {
                $eventProperties = $event->writer->getDelegate()->getProperties();

                $eventProperties->setCreator('Magno');
                $eventProperties->setTitle('Anexos');
            }
        ];
    }
}
