<?php

namespace App\Http\Controllers\ExportTable;

use App\Libraries\AppLibrary;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class ItemReportController
{
    public int $totalFila = 0;
    protected string $typeMoney = "$";
    protected $report;

    public function __construct($report)
    {
        AppLibrary::init();
        $this->report = $report;
        $this->typeMoney = AppLibrary::$CURRENCY_SYMBOL ?? '$';
    }

    public function array(): array
    {
        $rows = $this->report;

        $row_array = [];
        $total_order = 0;
        $total_price = 0;

        $i = 1;
        foreach ($rows as $row) {
            $impuesto = $row->tax->tax_rate ?? 0.00;
            $cantidad  = $row->orders->count();

            $row_array[] = [
                "id" => $i,
                'name' => $row->name,
                'section' => $row->letter->section->name,
                'prepared_by' => $row->prepared_by,
                'food_prep' => $row->food_prep,
                'is_featured' => trans('ask.' . $row->is_featured),
                'status' => trans('statuse.' . $row->status),
                'price' => $row->price,
                'impuesto' => number_format($impuesto, 2, ',', '') . '%',
                'cantidad' => $cantidad,
            ];
            $total_order += $cantidad;
            $total_price += $cantidad * $row->price;
            $i++;
        }
        $row_array[] = [
            'id' => '',
            'name' => 'Total',
            'section' => '',
            'prepared_by' => '',
            'food_prep' => '',
            'is_featured' => '',
            'status' => '',
            'price' => $total_price,
            'impuesto' => '',
            'cantidad' => $total_order,
        ];

        $this->totalFila = $i;

        return $row_array;
    }

    public function headings(): array
    {
        return [
            "#",
            trans('all.label.name'),
            trans('all.label.section'),
            trans('all.label.prepared_by'),
            trans('all.label.food_prep'),
            trans('all.label.is_featured'),
            trans('all.label.status'),
            trans('all.label.price'),
            trans('all.label.tax_id'),
            trans('all.label.quantity'),
        ];
    }

    public function map($row): array
    {
        return [
            $row['id'],
            $row['name'],
            $row['section'],
            empty($row['prepared_by']) ? '' : trans('prepared_by.' . $row['prepared_by']),
            $row['food_prep'],
            $row['is_featured'],
            $row['status'],
            ($row['price'] == 0) ? '0' : $row['price'],
            $row['impuesto'],
            ($row['cantidad'] == 0) ? '0' : $row['cantidad'],
        ];
    }

    public function columnFormats(): array
    {
        $typeMoney = match ($this->typeMoney) {
            '$' => NumberFormat::FORMAT_CURRENCY_USD_INTEGER,
            default => NumberFormat::FORMAT_CURRENCY_EUR_INTEGER,
        };
        // TODO: Implement columnFormats() method.
        return [
            'A' => '#,##0',
            'I' => NumberFormat::FORMAT_PERCENTAGE_0,
            'H' => $typeMoney,
            'J' => '#,##0',
        ];
    }

    public function styles(): array
    {
        $final = $this->totalFila+1;
        $styles = [];
        for ($row = 1; $row <= $final; $row++) {
            if($row == 1){
                $styles[$row] = [
                    'font' => ['size' => 12, 'bold' => true],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]
                ];
            }
            else if($row == $final){
                $styles[$row] = [
                    'font' => ['bold' => true],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]
                ];
            }else{
                $styles[$row] = ['alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]];
            }
        }
        return $styles;
    }
}
