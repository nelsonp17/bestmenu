<?php

namespace App\Http\Controllers\Universal;

use App\Enums\Ask;
use App\Enums\Status;
use App\Enums\StatusIn;
use App\Http\Controllers\Controller;

class EnumListController extends Controller
{

    public function __construct()
    {
        parent::__construct();
    }

    public function index(): \Illuminate\Http\JsonResponse
    {
        return response()->json(['data' => $this->getEnums()]);
    }

    public function show($id): \Illuminate\Http\JsonResponse
    {
        return response()->json(['data' => $this->getEnum($id)]);
    }

    private function getEnums(): array
    {
        return [
            'statusIn' => [
                StatusIn::MARKED_FOR_DELETION,
                StatusIn::ACTIVE,
                StatusIn::ELIMINATION_PROCESS,
                StatusIn::DELETED,
                StatusIn::SUSPENDED,
                StatusIn::EXPIRED,
            ],
            'status' => [
                'Activo' => Status::ACTIVE,
                'Inactivo' => Status::INACTIVE,
            ],
            'ask' => [
                'Si' => Ask::YES,
                'No' => Ask::NO,
            ],
        ];
    }
    private function getEnum(string $id): ?array
    {
        $enums = $this->getEnums();
        if (array_key_exists($id, $enums)) {
            return $enums[$id];
        } else {
            return null;
        }
    }
}
