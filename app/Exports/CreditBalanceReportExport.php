<?php

namespace App\Exports;

use App\Libraries\AppLibrary;
use App\Services\UserService;
use App\Http\Requests\PaginateRequest;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class CreditBalanceReportExport implements FromCollection, WithHeadings, WithStyles, WithColumnFormatting, ShouldAutoSize
{
    use Exportable;
    public UserService $userService;
    public PaginateRequest $request;
    protected string $typeMoney = "$";
    protected int $totalFila = 1;

    public function __construct(UserService $userService, $request)
    {
        $this->userService = $userService;
        $this->request = $request;
        AppLibrary::init();
        $this->typeMoney = AppLibrary::$CURRENCY_SYMBOL ?? '$';
    }

    public function collection(): \Illuminate\Support\Collection
    {
        $creditBalanceReportArray = [];
        $usersArray = $this->userService->list($this->request);

        foreach ($usersArray as $user) {
            $creditBalanceReportArray[] = [
                $user->name,
                $user->email,
                $user->country_code . '' . $user->phone,
                AppLibrary::flatAmountFormat($user->balance),
            ];
            $this->totalFila++;
        }
        return collect($creditBalanceReportArray);
    }

    public function headings(): array
    {
        return [
            trans('all.label.name'),
            trans('all.label.email'),
            trans('all.label.phone'),
            trans('all.label.balance')
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        $sheet->setTitle("CreditBalance");
        $final = $this->totalFila;
        $styles = [
            1 => [
                'font' => ['size' => 12, 'bold' => true],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]
            ],
//            'A:D' => [
//                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
//                'font' => ['size' => 10, 'bold' => true],
//
//            ]
        ];
        for ($row = 2; $row <= $final; $row++) {
            $styles[$row] = ['alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]];
        }
        return $styles;
    }

    public function columnFormats(): array
    {
        $typeMoney = match ($this->typeMoney) {
            '$' => NumberFormat::FORMAT_CURRENCY_USD_INTEGER,
            default => NumberFormat::FORMAT_CURRENCY_EUR_INTEGER,
        };
        return [
            'A' => 20,
            'D' => $typeMoney,
            'C' => '+00 (000) 000-0000',
        ];
    }
}
