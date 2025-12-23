<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\OpeningHourArrayRequest;
use App\Http\Requests\OpeningHourRequest;
use App\Models\Branch;
use Exception;
use App\Models\OpeningHour;
use App\Http\Requests\PaginateRequest;
use App\Http\Resources\OpeningHourResource;
use App\Services\OpeningHourService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class OpeningHourController extends AdminController
{

    public OpeningHourService $service;
    public $openingHours;

    public function __construct(OpeningHourService $service)
    {
        parent::__construct();
        $this->service = $service;
    }

    public function index(PaginateRequest $request, Branch $branch)
    {
        try {
            return OpeningHourResource::collection($this->list($request, $branch));
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }

    public function list(PaginateRequest $request, Branch $branch)
    {
        try {
            $this->openingHours = $this->service->list($branch);
            if($this->openingHours->count() === 0){
                return $this->week($branch);
            }
            return $this->openingHours;
        } catch (Exception $exception) {
            Log::error($exception->getMessage());
            return null;
        }
    }


    public function store_array(OpeningHourArrayRequest $request): \Illuminate\Http\Response|\Illuminate\Http\Resources\Json\AnonymousResourceCollection|\Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\Routing\ResponseFactory
    {
        try {
            $this->openingHours = $this->service->storeArray($request);
            return OpeningHourResource::collection($this->openingHours);
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }

    public function week(Branch $branch)
    {
        try {
            $week = [
                [
                    'day_of_week' => "monday",
                    "is_active" => false,
                    "hours" => [],
                    "branch_id" => $branch->id,
                ],
                [
                    'day_of_week' => "tuesday",
                    "is_active" => false,
                    "hours" => [],
                    "branch_id" => $branch->id,
                ],
                [
                    'day_of_week' => "wednesday",
                    "is_active" => false,
                    "hours" => [],
                    "branch_id" => $branch->id,
                ],
                [
                    'day_of_week' => "thursday",
                    "is_active" => false,
                    "hours" => [],
                    "branch_id" => $branch->id,
                ],
                [
                    'day_of_week' => "friday",
                    "is_active" => false,
                    "hours" => [],
                    "branch_id" => $branch->id,
                ],
                [
                    'day_of_week' => "saturday",
                    "is_active" => false,
                    "hours" => [],
                    "branch_id" => $branch->id,
                ],
                [
                    'day_of_week' => "sunday",
                    "is_active" => false,
                    "hours" => [],
                    "branch_id" => $branch->id,
                ],
            ];
            $request = new OpeningHourArrayRequest($week);

            return $this->store_array($request);
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }

    public function store(OpeningHourRequest $request): OpeningHourResource|\Illuminate\Http\Response|\Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\Routing\ResponseFactory
    {
        try {
            return new OpeningHourResource($this->service->store($request));
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }

    public function update(OpeningHourRequest $request, OpeningHour $openingHour): OpeningHourResource|\Illuminate\Http\Response|\Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\Routing\ResponseFactory
    {
        try {
            return new OpeningHourResource($this->service->update($request, $openingHour));
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }

    public function show(OpeningHour $openingHour): OpeningHourResource|\Illuminate\Http\Response|\Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\Routing\ResponseFactory
    {
        try {
            return new OpeningHourResource($openingHour);
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }

    public function destroy(  OpeningHour $openingHour ): \Illuminate\Http\Response|\Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\Routing\ResponseFactory
    {
        try {
            $openingHour->delete();
            return response('', 202);
        } catch (Exception $exception) {
            return response(['status' => false, 'message' => $exception->getMessage()], 422);
        }
    }
}
