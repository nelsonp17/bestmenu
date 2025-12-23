<?php

namespace App\Exports;

use App\Exports\Sheets\ArticleReportSheet;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class ArticlesReportExport implements WithMultipleSheets
{
    use Exportable;
    private $itemReport;
    private $menuReport;

    public function __construct($itemReport, $menuReport)
    {
        $this->itemReport = $itemReport;
        $this->menuReport = $menuReport;
    }

    public function sheets(): array
    {
        $sheets = [];
        $sheets['Carta'] = new ArticleReportSheet($this->itemReport, trans('all.label.item'));
        $sheets['Menu'] = new ArticleReportSheet($this->menuReport, trans('all.label.menu_food'));
        return $sheets;

    }
}
