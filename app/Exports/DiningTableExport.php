<?php

namespace App\Exports;

use App\Http\Controllers\Table\DiningTableController;
use App\Http\Requests\PaginateRequest;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class DiningTableExport implements FromCollection, WithHeadings
{

    public PaginateRequest $request;
    public DiningTableController $controller;

    public function __construct(DiningTableController $controller, $request)
    {
        $this->controller = $controller;
        $this->request = $request;
    }

    public function collection()
    {
        $diningTableArray = [];
        $this->controller->request = $this->request;
        $diningTablesArray = $this->controller->listLogic();

        foreach ($diningTablesArray as $diningTable) {
            $diningTableArray[] = [
                $diningTable->table_number,
                $diningTable->zone ? $diningTable->zone->name : '',
                $diningTable->maximum_capacity,
                $diningTable->minimum_capacity,
                $this->getWaiters($diningTable),
                trans('all.label.' . ($diningTable->status == 1 ? 'active' : 'inactive')),
                $diningTable->join == 1 ? trans('all.label.yes') : trans('all.label.no'),
            ];
        }
        return collect($diningTableArray);
    }

    protected function getWaiters($diningTable)
    {
        if (!$diningTable->users || count($diningTable->users) == 0) {
            return '';
        }

        return collect($diningTable->users)->pluck('name')->implode(', ');
    }

    public function headings(): array
    {
        return [
            trans('all.label.table_number'),
            trans('all.label.zone'),
            trans('all.label.maximum_capacity'),
            trans('all.label.minimum_capacity'),
            trans('all.label.waiter'),
            trans('all.label.status'),
            trans('all.label.allow_to_join')
        ];
    }
}
