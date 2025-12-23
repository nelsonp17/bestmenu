<?php

namespace App\Exports;


use App\Http\Controllers\Admin\CustomerController;
use App\Http\Requests\PaginateRequest;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\FromCollection;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

class CustomerExport implements FromCollection, WithHeadings
{

    public CustomerController $controller;
    public PaginateRequest $request;

    public function __construct(CustomerController $customerService, $request)
    {
        $this->controller = $customerService;
        $this->request         = $request;
        $this->controller->request = $request;
    }

    /**
     * @throws HttpExceptionInterface
     */
    public function collection() : \Illuminate\Support\Collection
    {
        $customerArray = [];
        $customers     = $this->controller->listLogic();

        foreach ($customers as $customer) {
            $customerArray[] = [
                $customer->name,
                $customer->email,
                $customer->country_code . '' . $customer->phone,
                trans('statuse.' . $customer->status),
            ];
        }
        return collect($customerArray);
    }

    public function headings() : array
    {
        return [
            trans('all.label.name'),
            trans('all.label.email'),
            trans('all.label.phone'),
            trans('all.label.status')
        ];
    }
}
