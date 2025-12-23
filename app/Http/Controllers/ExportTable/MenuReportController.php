<?php

namespace App\Http\Controllers\ExportTable;

use App\Libraries\AppLibrary;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class MenuReportController
{
    public int $totalFila = 0;
    protected string $typeMoney = "$";
    protected $report;
    protected $menuCategories;

    public function __construct($report, $menuCategories = null)
    {
        AppLibrary::init();
        $this->report = $report;
        $this->typeMoney = AppLibrary::$CURRENCY_SYMBOL ?? '$';

        // Si no se proporcionan categorías personalizadas, usar las traducciones por defecto
        if ($menuCategories === null) {
            $this->menuCategories = [
                'salads' => trans('all.label.salads'),
                'starters' => trans('all.label.starters'),
                'main_dish' => trans('all.label.main'),
                'desserts' => trans('all.label.desserts'),
                'drinks' => trans('all.label.drinks')
            ];
        } else {
            // Si se proporcionan categorías, verificar si son valores originales o personalizados
            $this->menuCategories = [
                'salads' => ($menuCategories['salads'] === 'salads')
                    ? trans('all.label.salads')
                    : $menuCategories['salads'],
                'starters' => ($menuCategories['starters'] === 'entrees' || $menuCategories['starters'] === 'starters')
                    ? trans('all.label.starters')
                    : $menuCategories['starters'],
                'main_dish' => ($menuCategories['main_dish'] === 'main_dish')
                    ? trans('all.label.main')
                    : $menuCategories['main_dish'],
                'desserts' => ($menuCategories['desserts'] === 'desserts')
                    ? trans('all.label.desserts')
                    : $menuCategories['desserts'],
                'drinks' => ($menuCategories['drinks'] === 'drinks')
                    ? trans('all.label.drinks')
                    : $menuCategories['drinks']
            ];
        }
    }

    public function array(): array
    {
        $rows = $this->report;

        $row_array = [];
        $total_price = 0;

        $i = 1;
        foreach ($rows as $row) {
            $impuesto = $row->tax->tax_rate ?? 0.00;

            $row_array[] = [
                "id" => $i,
                'name' => $row->name,
                'salads' => $row->salads->count() ?? 0,
                'starters' => $row->starters->count() ?? 0,
                'desserts' => $row->desserts->count() ?? 0,
                'drinks' => $row->drinks->count() ?? 0,
                'main' => $row->mains->count() ?? 0,
                'status' => trans('status.' . $row->status),
                'price' => $row->price,
                'impuesto' => number_format($impuesto, 2, ',', '') . '%',
            ];
            $total_price += $row->price;
            $i++;
        }
        $row_array[] = [
            'id' => '',
            'name' => 'Total',
            'salads' => '',
            'starters' => '',
            'desserts' => '',
            'drinks' => '',
            'main' => '',
            'status' => '',
            'price' => $total_price,
            'impuesto' => '',
        ];

        $this->totalFila = $i;

        return $row_array;
    }

    public function headings(): array
    {
        return [
            "#",
            trans('all.label.name'),
            $this->menuCategories['salads'] ?? trans('all.label.salads'),
            $this->menuCategories['starters'] ?? trans('all.label.starters'),
            $this->menuCategories['desserts'] ?? trans('all.label.desserts'),
            $this->menuCategories['drinks'] ?? trans('all.label.drinks'),
            $this->menuCategories['main_dish'] ?? trans('all.label.main'),
            trans('all.label.status'),
            trans('all.label.price'),
            trans('all.label.tax_id'),
        ];
    }

    public function map($row): array
    {
        return [
            $row['id'],
            $row['name'],

            ($row['salads'] == 0) ? '0' : $row['salads'],
            ($row['starters'] == 0) ? '0' : $row['starters'],
            ($row['desserts'] == 0) ? '0' : $row['desserts'],
            ($row['drinks'] == 0) ? '0' : $row['drinks'],
            ($row['main'] == 0) ? '0' : $row['main'],

            $row['status'],
            ($row['price'] == 0) ? '0' : $row['price'],
            $row['impuesto'],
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
            'C' => '#,##0',
            'D' => '#,##0',
            'E' => '#,##0',
            'F' => '#,##0',
            'G' => '#,##0',
            'I' => $typeMoney,
            'J' => NumberFormat::FORMAT_PERCENTAGE_0,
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
