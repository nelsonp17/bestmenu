<?php

namespace App\Exports\Sheets;

use App\Http\Controllers\ExportTable\ItemReportController;
use App\Http\Controllers\ExportTable\MenuReportController;
use App\Http\Controllers\ExportTable\TypeArticleController;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Color;

class ArticleReportSheet implements FromArray, WithHeadings, WithTitle, ShouldAutoSize, WithMapping, WithColumnFormatting, WithStyles

{
    // protected $sql = "SELECT items.name, items.price, item_type, is_featured, items.status, taxes.tax_rate as impuesto, ( select COUNT(*) from order_items where order_items.id = items.id ) as cantidad FROM items left join taxes on items.tax_id = taxes.id ;";
    protected $typeArticleController;
    protected $report;
    protected string $title;
    protected $menuCategories;

    public function __construct($report, $title, $format="article", $menuCategories = null)
    {
        $this->report = $report;
        $this->title = $title;
        $this->menuCategories = $menuCategories;
        $this->typeArticleController = match ($format){
            'items' => new ItemReportController($report),
            'menu' => new MenuReportController($report, $menuCategories),
            default => new TypeArticleController($report),
        };
    }

    public function array(): array
    {
        return $this->typeArticleController->array();
    }

    public function headings(): array
    {
        return $this->typeArticleController->headings();
    }

    public function title(): string
    {
        return $this->title;
    }

    public function map($row): array
    {
        return $this->typeArticleController->map($row);
    }

    public function columnFormats(): array
    {
        return $this->typeArticleController->columnFormats();
    }

    public function styles(Worksheet $sheet): array
    {
        return $this->typeArticleController->styles();
    }
}
