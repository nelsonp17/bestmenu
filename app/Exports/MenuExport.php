<?php

namespace App\Exports;

use App\Exports\Sheets\ArticleReportSheet;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class MenuExport implements WithMultipleSheets
{
    use Exportable;
    private $report;
    private $menuCategories;

    public function __construct($report, $menuCategories = null)
    {
        $this->report = $report;
        $this->menuCategories = $menuCategories;
    }

    public function sheets(): array
    {
        $sheets = [];
        $sheets['Menu'] = new ArticleReportSheet($this->report, trans('all.label.menu_food'), 'menu', $this->menuCategories);
        return $sheets;
    }
}
