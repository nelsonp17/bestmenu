<?php

namespace App\Http\Controllers\ExportTable;

use App\Http\Controllers\Controller;
use App\Libraries\AppLibrary;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class TypeArticleController extends Controller
{
    // protected string $sql;
    protected $report;
    protected string $typeMoney = "$";
    public int $totalFila = 0;
    public function __construct($report)
    {
        // $this->sql = $sql;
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
                'is_featured' => trans('ask.' . $row->is_featured),
                'impuesto' => number_format($impuesto, 2, ',', '') . '%',
                'status' => trans('statuse.' . $row->status),
                'price' => $row->price,
                'cantidad' => $cantidad,
            ];
            $total_order += $cantidad;
            $total_price += $cantidad * $row->price;
            $i++;
        }
        $row_array[] = [
            'id' => '',
            'name' => '',
            'is_featured' => '',
            'impuesto' => '',
            'status' => 'Total',
            'price' => $total_price,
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
            trans('all.label.is_featured'),
            trans('all.label.tax_id'),
            trans('all.label.status'),
            trans('all.label.price'),
            trans('all.label.quantity'),
        ];
    }

    public function map($row): array
    {
        return [
            $row['id'],
            $row['name'],
            $row['is_featured'],
            $row['impuesto'],
            $row['status'],
            ($row['price'] == 0) ? '0' : $row['price'],
            ($row['cantidad'] == 0) ? '0' : $row['cantidad'],
        ];
    }

    public function columnFormats(): array
    {
        $typeMoney = match ($this->typeMoney) {
            '$' => NumberFormat::FORMAT_CURRENCY_USD_INTEGER,
            //'usd' => NumberFormat::FORMAT_CURRENCY_USD_INTEGER,
            default => NumberFormat::FORMAT_CURRENCY_EUR_INTEGER,
        };
        // TODO: Implement columnFormats() method.
        return [
            'A' => '#,##0',
            'D' => NumberFormat::FORMAT_PERCENTAGE_0,
            'F' => $typeMoney,
            'G' => '#,##0',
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
//                    'fill' => [
//                        'fillType'   => Fill::FILL_SOLID,
//                        'startColor' => ['argb' => 'bbdefb'],
//                    ],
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
