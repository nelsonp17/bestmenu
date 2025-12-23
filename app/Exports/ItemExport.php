<?php

namespace App\Exports;

use App\Exports\Sheets\ArticleReportSheet;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class ItemExport implements WithMultipleSheets
{
    use Exportable;
    private $report;

    public function __construct($itemReport)
    {
        $this->report = $itemReport;
    }

    public function sheets(): array
    {
        $sheets = [];
        $sheets['Carta'] = new ArticleReportSheet($this->report, trans('all.label.item'), 'items');
        return $sheets;

    }
}
