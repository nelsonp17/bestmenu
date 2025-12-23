<?php

namespace App\Exports;

use App\Http\Controllers\Table\StoolsController;
use App\Http\Requests\PaginateRequest;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class StoolExport implements FromCollection, WithHeadings
{
    public PaginateRequest $request;
    public StoolsController $controller;

    public function __construct(StoolsController $controller, $request)
    {
        $this->controller = $controller;
        $this->request = $request;
    }

    public function collection()
    {
        $stoolArray = [];
        $this->controller->request = $this->request;
        $stoolsArray = $this->controller->listLogic();

        foreach ($stoolsArray as $stool) {
            $stoolArray[] = [
                $stool->table_number,
                $stool->zone ? $stool->zone->name : '',
                $stool->maximum_capacity,
                $stool->minimum_capacity,
                trans('all.label.' . ($stool->status == 1 ? 'active' : 'inactive')),
                $stool->join == 1 ? trans('all.label.yes') : trans('all.label.no'),
                $stool->description,
            ];
        }
        return collect($stoolArray);
    }

    public function headings(): array
    {
        return [
            trans('all.label.stool_number'),
            trans('all.label.zone'),
            trans('all.label.maximum_capacity'),
            trans('all.label.minimum_capacity'),
            trans('all.label.status'),
            trans('all.label.allow_to_join'),
            trans('all.label.description')
        ];
    }
}
