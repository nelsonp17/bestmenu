<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\PaginateRequest;
use App\Models\Branch;
use App\Models\ClosingDays;
use App\Models\DiningTable;
use App\Models\Mobile\Reserve;
use App\Models\Mobile\ReserveGroup;
use App\Models\Mobile\TableCombination;
use App\Models\Mobile\TableStatuses;
use App\Models\OpeningHour;
use App\Models\ReservationHour;
use App\Models\SiteAdmin;
use App\Models\Stool;
use App\Models\Tenant;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Str;
use Mockery\Exception;

class ReserveController extends Controller
{
    public static function redisPushed(string $event, array $row, $json=null, array $arguments = []): void
    {
        $res = [
            "event" => $event,
            "data" => json_encode($row),
            ...$arguments,
        ];
        if(isset($json['scope_global'])){
            $res['scope_global'] = $json['scope_global'];
        }

        Redis::publish('mobile_notification', json_encode($res));
    }

    /**
     * Establece la zona horaria para la aplicación basada en la sucursal.
     *
     * @param String $branch_id El ID de la sucursal.
     * @return void
     */
    public function setTimezone(String $branch_id){
        $site = SiteAdmin::where(['branch_id' => $branch_id])->first();
        $timezone = $site->config['timezone'];
        config(['app.timezone' => $timezone]);
        date_default_timezone_set($timezone);
        Log::info("Timezone set to: " . $timezone);
    }

    /**
     * Publica un evento de Redis para notificar una nueva reserva.
     *
     * @return JsonResponse
     */
    public function eventPush()
    {
        $this->redisPushed("new_reservation", [], [
            "scope_global"  => [
                "restaurants"
            ]
        ]);

        return response()->json([]);
    }

    /**
     * Muestra una lista paginada de reservas.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request)
    {
        $reserves = $this->list(true, $request->order_column, $request->order_type, null, $request->date, $request->user_id, $request->phone, $request->name, $request->state, $request->branch_id, $request->table_number, $request->per_page, $request->page);

        return response()->json($reserves);
    }

    /**
     * Lists reservations for different categories without pagination.
     *
     * @param String $branch_id
     * @return array
     */
    public function listNonPaginated(String $branch_id)
    {
//        $this->setTimezone($branch_id);

        $now = Carbon::now();
        $twoMonthsAgo = $now->copy()->subMonths(2);
        $twoMonthsHence = $now->copy()->addMonths(2);
        $yesterday = $now->copy()->subDay()->startOfDay();
        $todayEnd = $now->copy()->endOfDay();

        $selectColumns = [
            'app.reserves.id',
            'app.reserves.reservation_datetime as date',
            DB::raw("to_char(app.reserves.reservation_datetime, 'HH24:MI') as time"),
            'app.reserves.customer_name as user_name',
            'app.reserves.customer_phone as phone',
            'app.reserves.customer_country_code as country_code',
            'app.reserves.number_of_guests as number_diners',
            'app.reserves.staff_notes as client_observation',
            'app.reserves.status as state',
            'app.reserves.customer_id as user_id',
            'app.reserves.assigned_group_uuid',
            'app.reserves.duration_minutes'
        ];

        $relations = ['group.diningTable', 'group.stool'];

        // 1. Reservas que faltan por asignar mesa (rango de 2 meses)
        $to_assign = Reserve::query()
//            ->select($selectColumns)
            ->with($relations)
            ->where('branch_id', $branch_id)
            ->whereIn('status', ['to_assign'])
            ->whereNull('assigned_group_uuid')
            ->whereBetween('reservation_datetime', [$twoMonthsAgo, $twoMonthsHence])
            ->get();

        // 2. Reservas en estado Pendiente (rango de 2 meses, ordenado por fecha de hoy en adelante)
        $pending = Reserve::query()
//            ->select($selectColumns)
            ->with($relations)
            ->where('branch_id', $branch_id)
            ->where('status', 'pending')
            ->whereBetween('reservation_datetime', [$twoMonthsAgo, $twoMonthsHence])
            ->orderByRaw("CASE WHEN reservation_datetime::date >= ? THEN 0 ELSE 1 END, reservation_datetime ASC", [Carbon::today()->toDateString()])
            ->get();

        // 3. Reserva en Historial, estado completed o cancel (rango de 1 día, de hoy a ayer)
        $history = Reserve::query()
//            ->select($selectColumns)
            ->with($relations)
            ->where('branch_id', $branch_id)
            ->whereIn('status', ['completed', 'cancelled'])
            ->whereBetween('reservation_datetime', [$yesterday, $todayEnd])
            ->get();

        return [
            'to_assign' => $to_assign,
            'pending' => $pending,
            'history' => $history,
        ];
    }

    /**
     * Obtiene una lista de reservas con filtros y paginación.
     *
     * @param boolean $s
     * @param string|null $order_column
     * @param string|null $order_type
     * @param int|null $id
     * @param string|null $date
     * @param int|null $user_id
     * @param string|null $phone
     * @param string|null $name
     * @param string|null $state
     * @param int|null $branch_id
     * @param int|null $perPage
     * @param int|null $page
     * @return LengthAwarePaginator|null
     */
    public function list($s, $order_column = null, $order_type = null, $id = null, $date = null, $user_id = null, $phone = null, $name = null, $state = null, $branch_id = null, $table_number = null, $perPage = null, $page = null)
    {
        if($s){
            $query = Reserve::query()->select(
                'app.reserves.id',
                'app.reserves.reservation_datetime as date',
                DB::raw("to_char(app.reserves.reservation_datetime, 'HH24:MI') as time"),
                'app.reserves.customer_name as user_name',
                'app.reserves.customer_phone as phone',
                'app.reserves.customer_country_code as country_code',
                'app.reserves.number_of_guests as number_diners',
                'app.reserves.staff_notes as client_observation',
                'app.reserves.status as state',
                'app.reserves.customer_id as user_id',
                'app.reserves.assigned_group_uuid',
                'app.reserves.duration_minutes'
            )->with(['group.diningTable', 'group.stool']);
        }else{
            $query = Reserve::query()->with(['group.diningTable.zone', 'group.stool.zone'])->orderBy($order_column ?? 'id', $order_type ?? 'desc');
        }

        if (!empty($id)){
            $query->where('id', $id);
        }

        if (!empty($date)) {
            $query->whereDate('reservation_datetime', $date);
        }

        if (!empty($user_id)) {
            $query->where('customer_id', $user_id);
        }

        if (!empty($phone)) {
            $query->where('customer_phone', 'like', "%{$phone}%");
        }

        if (!empty($name)) {
            $query->where('customer_name', 'ilike', "%{$name}%");
        }
        if (!empty($branch_id)) {
            $query->where('branch_id', $branch_id);
        }

        if (!empty($state)) {
            if (is_array($state)) {
                $query->whereIn('status', $state);
            } else {
                $query->where('status', $state);
            }
        }

        if (!empty($table_number)) {
            $query->where(function ($query) use ($table_number) {
                $query->whereHas('group.diningTable', function ($subQuery) use ($table_number) {
                    $subQuery->where('table_number', $table_number);
                })->orWhereHas('group.stool', function ($subQuery) use ($table_number) {
                    $subQuery->where('table_number', $table_number);
                });
            });
        }

        $reserves = $query->paginate($perPage ?? 15, ['*'], 'page', $page);

        return $reserves ?? null;
    }

    /**
     * Almacena una nueva reserva en la base de datos.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function store(Request $request)
    {
        // 1. Validación mejorada
        $validated = $request->validate([
//            'date' => 'required|date_format:m/d/Y',
            'date' => 'required',
            'time' => 'required|array',
            'time.hours' => 'required|integer|min:0|max:23',
            'time.minutes' => 'required|integer|min:0|max:59',
            'duration_minutes' => 'required|integer|min:1',
            // El campo 'time.seconds' no es necesario si no lo usas en el front-end

            'number_diners' => 'required|integer|min:1',
            'customer_id' => 'nullable|uuid',
            'customer_name' => 'required|string',
            'customer_phone' => 'required|string',
//            'customer_country_code' => 'required|string',
            'customer_country_code' => 'nullable|string',

            // Se valida como array de UUIDs si se van a procesar múltiples mesas/taburetes
            'dining_table_id' => 'required|array',
            'dining_table_id.*' => 'required|uuid',

            'client_observation' => 'nullable|string',
            'branch_id' => 'required|uuid',
        ]);

        $validated['scope_global'] = ["restaurants"];

        $reserve = $this->storeLogic($validated);

        if(isset($reserve['error'])){
            return response()->json($reserve, 400);
        }

        // 8. Respuesta
        return response()->json($reserve, 201);
    }

    public function storeLogic($validated)
    {
        // 2. Construcción segura de la fecha/hora
        $this->setTimezone($validated['branch_id']);
        try {
            $dateTime = Carbon::create(
                $validated['date'] . ' ' .
                $validated['time']['hours'] . ':' .
                $validated['time']['minutes'] . ':00' // Asumimos 00 segundos
            );
        } catch (\Exception $e) {
            return ['error' => 'Invalid date or time format.', 'message' => $e->getMessage()];
        }

        if(empty($validated['dining_table_id'])){
             $reserveData = [
                'customer_id' => $validated['customer_id'],
                'customer_name' => $validated['customer_name'],
                'customer_phone' => $validated['customer_phone'],
                'customer_country_code' => $validated['customer_country_code'] ?? null,
                'reservation_datetime' => $dateTime->toDateTimeString(), // Formato SQL
                'number_of_guests' => $validated['number_diners'],
                'staff_notes' => $validated['client_observation'],
                'zone_notes' => json_encode($validated['zone_notes']),
                'assigned_group_uuid' =>  null,
                'duration_minutes' => $validated['duration_minutes'],
                'branch_id' => $validated['branch_id'],
            ];

            if(isset($validated['status'])){
                $reserveData['status'] = $validated['status'];
            }

            // 6. Crear la reserva
            $reserve = Reserve::create($reserveData);

            $this->redisPushed("new_reservation", $reserve->toArray(), $validated);
            return $reserve;
        }

        $mainId = $validated['dining_table_id'][0] ?? null;
        $isStool = false;
        $group = (string) Str::uuid();

        // 3. Determinar si el primer ID es una mesa o taburete (Lógica mejorada)
        $entity = DiningTable::find($mainId);
        if (!$entity) {
            $entity = Stool::find($mainId);
            if ($entity) {
                $isStool = true;
            } else {
                return ['error' => 'Main DiningTable or Stool ID not found.'];
            }
        }

        // VALIDACIÓN DE CONFLICTOS
        $newReservationStart = $dateTime;
        $newReservationEnd = $dateTime->copy()->addMinutes($validated['duration_minutes']);
        $requestedTablesOrStools = $validated['dining_table_id'];

        $conflictingReservation = Reserve::where('branch_id', $validated['branch_id'])
            ->where('status', '!=', 'cancelled')
            ->where('reservation_datetime', '<', $newReservationEnd)
            ->whereRaw("reservation_datetime + (duration_minutes || ' minutes')::interval > ?", [$newReservationStart])
            ->whereHas('group', function ($query) use ($requestedTablesOrStools, $isStool) {
                $column = $isStool ? 'stool_id' : 'dining_table_id';
                $query->whereIn($column, $requestedTablesOrStools);
            })
            ->first();

        if ($conflictingReservation) {
            return [
                'error' => 'One or more of the selected tables are already booked for the requested time slot. Please try a different time or table.',
                'conflicting_reservation_id' => $conflictingReservation->id
            ]; // HTTP 409 Conflict
        }

        // 4. Preparar el array de creación de la Reserva
        $reserveData = [
            'customer_id' => $validated['customer_id'],
            'customer_name' => $validated['customer_name'],
            'customer_phone' => $validated['customer_phone'],
            'customer_country_code' => $validated['customer_country_code'] ?? null,
            'reservation_datetime' => $dateTime->toDateTimeString(), // Formato SQL
            'number_of_guests' => $validated['number_diners'],
            'staff_notes' => $validated['client_observation'],
            'assigned_group_uuid' =>  $group,
            'duration_minutes' => $validated['duration_minutes'],
            'branch_id' => $validated['branch_id'],
        ];

        if(isset($validated['status'])){
            $reserveData['status'] = $validated['status'];
        }

        // 5. Asignar la clave foránea correcta
        if ($isStool) {
            $reserveData['assigned_stool_id'] = $mainId;
        } else {
            $reserveData['assigned_table_id'] = $mainId;
        }

        // 6. Crear la reserva
        $reserve = Reserve::create($reserveData);

        // 7. Procesar combinaciones de mesas/taburetes
        foreach ($validated['dining_table_id'] as $item) {
            $array = [
                'group_uuid' => $group,
            ];

            if ($isStool) {
                $array['stool_id'] = $item;
            } else {
                $array['dining_table_id'] = $item;
            }

            if ($item === $mainId) {
                $array['is_main_table'] = true;
            }

            // Usar 'create' si siempre se crea un nuevo registro por cada combinación/reserva
            // Si el objetivo es combinar, puede que necesites una clave de búsqueda única para updateOrCreate
            ReserveGroup::create($array);
        }

        $this->redisPushed("new_reservation", $reserve->toArray(), $validated);

        return $reserve;
    }

    /**
     * Muestra los detalles de una reserva específica.
     *
     * @param Reserve $reserve
     * @return JsonResponse
     */
    public function show(Reserve $reserve)
    {
        return response()->json($reserve);
    }

    /**
     * Actualiza una reserva existente.
     *
     * @param Request $request
     * @param Reserve $reserve
     * @return JsonResponse
     */
    public function update(Request $request, Reserve $reserve)
    {
        // 1. Comprehensive Validation
        $validated = $request->validate([
            'date' => 'required|string',
            'time' => 'required|array',
            'time.hours' => 'required|integer|min:0|max:23',
            'time.minutes' => 'required|integer|min:0|max:59',
            'duration_minutes' => 'required|integer|min:1',
            'number_diners' => 'required|integer|min:1',
            'customer_id' => 'nullable|uuid',
            'customer_name' => 'required|string',
            'customer_phone' => 'required|string',
            'customer_country_code' => 'nullable|string',
            'dining_table_id' => 'required|array',
            'dining_table_id.*' => 'required|uuid',
            'client_observation' => 'nullable|string',
            'status' => 'required|string',
            'branch_id' => 'required|uuid',
        ]);

        $validated['scope_global'] = ["restaurants"];
        $reserve2 = $this->updateLogic($validated, $reserve);



        // 7. Return the updated reservation
        return response()->json($reserve2);
    }

    public function updateLogic($validated, Reserve $reserve)
    {
        $group_uuid = $reserve->assigned_group_uuid;
        if (empty($group_uuid)) {
            $group_uuid = (string) Str::uuid();
        }

        // 2. DateTime Construction
        $this->setTimezone($validated['branch_id']); // Use the existing branch_id from the reservation
        try {
            $dateTime = Carbon::create(
                $validated['date'] . ' ' .
                $validated['time']['hours'] . ':' .
                $validated['time']['minutes'] . ':00'
            );
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid date or time format.'], 400);
        }

        // 3. Determine if new IDs are for tables or stools
        $mainId = $validated['dining_table_id'][0] ?? null;
        if (!$mainId) {
            return response()->json(['error' => 'At least one dining table or stool must be selected.'], 422);
        }
        $isStool = Stool::find($mainId) !== null;

        // 4. Conflict Validation (excluding self)
        $newReservationStart = $dateTime;
        $newReservationEnd = $dateTime->copy()->addMinutes($validated['duration_minutes']);
        $requestedTablesOrStools = $validated['dining_table_id'];

        $conflictingReservation = Reserve::where('id', '=', $reserve->id) // Exclude the current reservation
            ->where('branch_id', $reserve->branch_id)
            ->where('status', '!=', 'cancelled')
            ->where('reservation_datetime', '<', $newReservationEnd)
            ->whereRaw("reservation_datetime + (duration_minutes || ' minutes')::interval > ?", [$newReservationStart])
            ->with("group")
            ->first();

        if ($conflictingReservation) {
            foreach ($conflictingReservation->group as $item) {
                $item->delete();
            }
        }

        // 5. Update the main reservation
        $reserve->update([
//            'customer_id' => $validated['customer_id'],
            'customer_name' => $validated['customer_name'],
            'customer_phone' => $validated['customer_phone'],
            'customer_country_code' => $validated['customer_country_code'] ?? null,
            'reservation_datetime' => $dateTime->toDateTimeString(),
            'number_of_guests' => $validated['number_diners'],
            'staff_notes' => $validated['client_observation'],
            'duration_minutes' => $validated['duration_minutes'],
            'status' => $validated['status'],
            'assigned_stool_id' => $isStool ? $mainId : null,
            'assigned_table_id' => !$isStool ? $mainId : null,
            'assigned_group_uuid' => $group_uuid,
        ]);

        // 6. Re-sync the reservation group (delete old, create new)
        ReserveGroup::where('group_uuid', $group_uuid)->delete();

        foreach ($validated['dining_table_id'] as $item) {
            $array = [
                'group_uuid' => $group_uuid,
                'is_main_table' => $item === $mainId,
            ];
            if ($isStool) {
                $array['stool_id'] = $item;
            } else {
                $array['dining_table_id'] = $item;
            }
            ReserveGroup::create($array);
        }
        $this->redisPushed("update_reservation", $reserve->toArray(), $validated);
        return $reserve->fresh();
    }

    /**
     * Elimina una reserva.
     *
     * @param Reserve $reserve
     * @return JsonResponse
     */
    public function destroy(Reserve $reserve)
    {
        $json = ['scope_global' => ["restaurants"]];
        $this->destroyLogic($reserve, $json);

        return response()->json(null, 204);
    }

    public function destroyLogic(Reserve $reserve, array $json=[])
    {
        $row = $reserve->toArray();
        $reserve->delete();
        $this->redisPushed("delete_reservation", $row, $json);
        return null;
    }

    /**
     * Obtiene las fechas disponibles para reservar en una sucursal.
     *
     * @param PaginateRequest $request
     * @param string $branch
     * @return JsonResponse
     */
    public function getAvailableDates(PaginateRequest $request, $branch)
    {
        $availableDates = $this->getAvailableDatesArray($request, $branch);

        return response()->json($availableDates);
    }

    /**
     * Devuelve un array de fechas disponibles para reservar.
     *
     * @param PaginateRequest $request
     * @param string $branchId
     * @return array
     */
    public function getAvailableDatesArray(PaginateRequest $request, $branchId)
    {
        $branch = Branch::find($branchId);
        $this->setTimezone($branchId);
        $reservationHours = (new ReservationHourController(new \App\Services\ReservationHourServices()))->list($request, $branch);
        $closingDays = (new ClosingDaysController())->fechascierreList($branch)[0];

        $availableDates = [];
        $startDate = Carbon::now();
        $endDate = $startDate->copy()->addMonths(11);


        $reservationDays = collect($reservationHours)->where('reservation_times', '!=', '[]')->where('reservation_times', '!=', '[{"max_diners":1,"time":null,"is_active":true}]')->pluck('day_of_week')->all();

        $daysMap = ['sunday', 'monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday'];
        for ($date = $startDate; $date->lte($endDate); $date->addDay()) {
            $dayOfWeek = $daysMap[$date->dayOfWeek];
            $formattedDate = $date->format('Y-m-d');

            if (in_array($dayOfWeek, $reservationDays)) {
                if (!in_array($formattedDate, $closingDays['dates'])) {
                    $availableDates[] = $formattedDate;
                }
            }
        }

        return $availableDates;
    }

    /**
     * Obtiene los horarios disponibles para una fecha y sucursal específicas.
     *
     * @param string $branch
     * @param string $date
     * @return JsonResponse
     */
    public function getAvailableSlotsForDate(PaginateRequest $request, $branch, $date)
    {
        try {
            $reserve_id = null;
            if($request->reserve_id){
                $reserve_id = $request->reserve_id;
            }
            $availableSlots = $this->getAvailableSlotsForDateArray($branch, $date, $reserve_id);
            return response()->json($availableSlots);

        } catch (\Exception $e) {
            return response()->json(['error' => 'Could not calculate available slots.', 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Devuelve un array de horarios disponibles para una fecha y sucursal.
     *
     * @param string $branchId
     * @param string $date
     * @return array
     */
    public function getAvailableSlotsForDateArray($branchId, $date, $reserve_id=null)
    {
        try {
            $branch = Branch::find($branchId);
            $this->setTimezone($branch->id);
            $timezone = config('app.timezone');
            $now = Carbon::now($timezone);
            $targetDate = Carbon::parse($date, $timezone)->startOfDay();
            $dayOfWeek = strtolower($targetDate->format('l'));

            $reservationHour = ReservationHour::whereHas('openingHour', function ($query) use ($branch) {
                $query->where('branch_id', $branch->id);
            })->where('day_of_week', $dayOfWeek)->first();

            if (!$reservationHour) {
                return [];
            }

            $scheduledSlots = $reservationHour->reservation_times;
            if (!is_array($scheduledSlots)) {
                $scheduledSlots = json_decode($scheduledSlots, true) ?? [];
            }

            $allTables = DiningTable::where("status", 5)->whereHas('zone', function (builder $query) use ($branch) {
                $query->where('branch_id', $branch->id);
            })->get();

            $allStools = Stool::where("status", 5)->whereHas('zone', function (builder $query) use ($branch) {
                $query->where('branch_id', $branch->id);
            })->get();

            // Pre-load reservations for the day to avoid querying in a loop, excluding cancelled ones
            $existingReservationsQuery = Reserve::query(); // Renombramos para claridad
            if(!empty($reserve_id)){
                // Usamos 'id' para excluir la reserva actual, no 'reserve_id'
                $existingReservationsQuery->where("id", "!=", $reserve_id);
            }

            // ** ASIGNAR RESULTADO A $existingReservations **
            $existingReservations = $existingReservationsQuery
                ->whereDate('reservation_datetime', $targetDate->toDateString())
                ->where('status', '!=', 'cancelled')
                ->where('status', '!=', 'completed')
                ->with('group')
                ->get(); // <--- Ahora $existingReservations contiene la Colección


            $availableSlots = [];
            foreach ($scheduledSlots as $slot) {
                if (empty($slot['time']) || !$slot['is_active']) {
                    continue;
                }

                $slotTime = Carbon::createFromTime($slot['time']['hours'], $slot['time']['minutes'], $slot['time']['seconds'] ?? 0);
                $newReservationStart = $targetDate->copy()->setTimeFrom($slotTime);

                // Requirement 1: Minimum 40 minutes booking notice for today
                if ($targetDate->isToday()) {
                    $minTime = $now->copy()->addMinutes(40);
                    if ($newReservationStart->lessThan($minTime)) {
                        continue;
                    }
                }

                // Define the time window for the potential new reservation
                $newReservationDuration = $slot['max_time_at_table'] ?? 150; // Default to 2.5 hours (150 mins)
//                $newReservationDuration = $slot['max_time_at_table']; // Default to 2.5 hours (150 mins)
                $newReservationEnd = $newReservationStart->copy()->addMinutes($newReservationDuration);

                $bookedTableIdsForSlot = [];
                $bookedStoolIdsForSlot = [];

                // Requirement 2: Check for overlaps with existing reservations
                foreach ($existingReservations as $reservation) {
                    $existingReservationStart = Carbon::parse($reservation->reservation_datetime, $timezone);
                    $existingReservationEnd = $existingReservationStart->copy()->addMinutes($reservation->duration_minutes);
//                    $existingReservationEnd = $existingReservationStart->copy()->addMinutes($newReservationDuration);

                    // The core overlap logic: (StartA < EndB) and (StartB < EndA)
                    if ($existingReservationStart < $newReservationEnd && $newReservationStart < $existingReservationEnd) {
//                        dd("hola", $existingReservationStart, $existingReservationEnd, $newReservationEnd, $newReservationStart);
                        // This reservation conflicts with the potential new one. Add its tables/stools to the booked list for this slot.
                        foreach ($reservation->group as $groupItem) {
                            if ($groupItem->dining_table_id) {
                                $bookedTableIdsForSlot[] = $groupItem->dining_table_id;
                            }
                            if ($groupItem->stool_id) {
                                $bookedStoolIdsForSlot[] = $groupItem->stool_id;
                            }
                        }
                    }
                }

                $uniqueBookedTableIds = collect($bookedTableIdsForSlot)->unique();
                $uniqueBookedStoolIds = collect($bookedStoolIdsForSlot)->unique();

                $availableTables = $allTables->whereNotIn('id', $uniqueBookedTableIds);
                $availableStools = $allStools->whereNotIn('id', $uniqueBookedStoolIds);

                $max_diners_tables = $availableTables->sum('maximum_capacity');
                $max_diners_stools = $availableStools->sum('maximum_capacity');
                $maxAvailableCapacity = max($max_diners_tables, $max_diners_stools);

                // This logic calculates the remaining capacity based on a global limit for the slot, if defined.
                $totalGuestsForSlot = 0;
                foreach ($existingReservations as $reservation) {
                    if (Carbon::parse($reservation->reservation_datetime, $timezone)->equalTo($newReservationStart)) {
                        $totalGuestsForSlot += $reservation->number_of_guests;
                    }
                }

                if ( $slot['max_diners'] == null || $slot['max_diners'] == 0 ) {
                    $finalMaxDiners = $maxAvailableCapacity;
                } else {
                    $maxDinersForSlot = $slot['max_diners'] ?? 0;
                    $remainingCapacityFromTimeSlot = $maxDinersForSlot - $totalGuestsForSlot;
                    $finalMaxDiners = min($remainingCapacityFromTimeSlot, $maxAvailableCapacity);
                }

                if ($finalMaxDiners > 0) {
                    $availableSlots[] = [
                        'time' => $slot['time'],
                        'max_diners_remaining' => $finalMaxDiners,
                        'max_diners_tables' => $max_diners_tables,
                        'max_diners_stools' => $max_diners_stools,
                        'max_time_at_table' => $slot['max_time_at_table'],
                    ];
                }
            }

            return $availableSlots;

        } catch (\Exception $e) {
            return ['error' => 'Could not calculate available slots.', 'message' => $e->getMessage()];
        }
    }

    public function diningTableFree(Request $request){

        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
            'date' => 'required|string',
            'hour' => 'required|string',
            'branch_id' => 'required|uuid',
            'zones_id' => 'nullable|array',
            'zones_bars_id' => 'nullable|array',
            'reserve_id' => 'nullable|uuid',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $validatedData = $validator->validated();

        $free_tables = $this->diningTableFreeArray(
            $validatedData['date'],
            $validatedData['hour'],
            $validatedData['branch_id'],
            $validatedData['zones_id'] ?? [],
            $validatedData['zones_bars_id'] ?? [],
            $validatedData['reserve_id']
        );

        return response()->json($free_tables);
    }
    public function diningTableFreeArray($date, $hour, $branchId, $zonesId=[], $zonesBarsId=[], $reserve_id=null){
        $this->setTimezone($branchId);

        if(
            (empty($zonesId) && empty($zonesBarsId)) ||
            empty($date) ||
            empty($hour) ||
            empty($branchId)
        ){
            return [];
        }

        try {
            $slotDateTime = Carbon::create(
                $date . ' ' .
                $hour
            );
        } catch (\Exception $e) {
            // Manejar formato de fecha/hora inválido
            return ['error' => 'Invalid date or time format.'];
        }

        $conflictingGroupUuids = $this->_getConflictingGroupUuids($branchId, $slotDateTime, $reserve_id);

        if (!empty($zonesBarsId)) {
            // --- LÓGICA PARA TABURETES (STOOLS) ---

            // Obtener IDs de todos los taburetes en las zonas de barra especificadas
            $allStoolIds = Stool::whereHas('zone', function ($query) use ($zonesBarsId) {
                $query->whereIn('id', $zonesBarsId);
            })->where('status', 5)->pluck('id');

            // Obtener IDs de los taburetes ya reservados en el horario conflictivo
            $bookedStoolIds = ReserveGroup::whereIn('group_uuid', $conflictingGroupUuids)
                ->whereNotNull('stool_id')
                ->pluck('stool_id');

            // Filtrar los taburetes disponibles
            $freeStoolIds = $allStoolIds->diff($bookedStoolIds);

            // Devolver los modelos de los taburetes disponibles
            $row = Stool::whereIn('id', $freeStoolIds)->where('status', 5)->get();
        } else {
            // --- LÓGICA PARA MESAS (DINING TABLES) ---

            // Obtener IDs de todas las mesas en las zonas especificadas
            $allTableIds = DiningTable::whereHas('zone', function ($query) use ($zonesId) {
                $query->whereIn('id', $zonesId);
            })->where('status', 5)->pluck('id');

            // Obtener IDs de las mesas ya reservadas en el horario conflictivo
            $bookedTableIds = ReserveGroup::whereIn('group_uuid', $conflictingGroupUuids)
                ->whereNotNull('dining_table_id')
                ->pluck('dining_table_id');

            // Filtrar las mesas disponibles
            $freeTableIds = $allTableIds->diff($bookedTableIds);

            // Devolver los modelos de las mesas disponibles
            $row = DiningTable::whereIn('id', $freeTableIds)->where('status', 5)->get();
        }
        if($row != null || count($row) > 0){
            return $row->toArray();
        }
        return [];
    }

    public function availableZones(Request $request)
    {
        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
            'date' => 'required|string',
            'hour' => 'required|string',
            'branch_id' => 'required|uuid',
            'reserve_id' => 'nullable|uuid',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $validatedData = $validator->validated();

        $available_zones = $this->availableZonesArray(
            $validatedData['date'],
            $validatedData['hour'],
            $validatedData['branch_id'],
            $validatedData['reserve_id'] ?? null
        );

        return response()->json($available_zones);
    }

    public function availableZonesArray($date, $hour, $branchId, $reserve_id = null)
    {
        $this->setTimezone($branchId);

        if (empty($date) || empty($hour) || empty($branchId)) {
            return ['dining_zones' => [], 'bar_zones' => []];
        }

        try {
            $slotDateTime = Carbon::create($date . ' ' . $hour);
        } catch (\Exception $e) {
            return ['error' => 'Invalid date or time format.'];
        }

        $conflictingGroupUuids = $this->_getConflictingGroupUuids($branchId, $slotDateTime, $reserve_id);

        // --- Dining Tables / Zones ---
        $allTableIds = DiningTable::whereHas('zone', function ($query) use ($branchId) {
            $query->where('branch_id', $branchId);
        })->where('status', 5)->pluck('id');

        $bookedTableIds = ReserveGroup::whereIn('group_uuid', $conflictingGroupUuids)
            ->whereNotNull('dining_table_id')
            ->pluck('dining_table_id');

        $freeTableIds = $allTableIds->diff($bookedTableIds);

        $availableDiningZones = [];
        if ($freeTableIds->isNotEmpty()) {
            $availableDiningZones = DiningTable::whereIn('id', $freeTableIds)
                ->with('zone')
                ->get()
                ->map(function ($table) {
                    return $table->zone;
                })
                ->filter()
                ->unique('id')
                ->values()
                ->toArray();
        }

        // --- Stools / Bar Zones ---
        $allStoolIds = Stool::whereHas('zone', function ($query) use ($branchId) {
            $query->where('branch_id', $branchId);
        })->where('status', 5)->pluck('id');

        $bookedStoolIds = ReserveGroup::whereIn('group_uuid', $conflictingGroupUuids)
            ->whereNotNull('stool_id')
            ->pluck('stool_id');

        $freeStoolIds = $allStoolIds->diff($bookedStoolIds);

        $availableBarZones = [];
        if ($freeStoolIds->isNotEmpty()) {
            $availableBarZones = Stool::whereIn('id', $freeStoolIds)
                ->with('zone')
                ->get()
                ->map(function ($stool) {
                    return $stool->zone;
                })
                ->filter()
                ->unique('id')
                ->values()
                ->toArray();
        }

        return [
            'dining_zones' => $availableDiningZones,
            'bar_zones' => $availableBarZones,
        ];
    }

    private function _getConflictingGroupUuids($branchId, Carbon $slotDateTime, $reserve_id = null)
    {
        $query = Reserve::where('branch_id', $branchId)
            ->where('status', '!=', 'cancelled')
            ->where('status', '!=', 'completed')
            ->where('reservation_datetime', '<=', $slotDateTime)
            ->whereRaw("reservation_datetime + (duration_minutes || ' minutes')::interval > ?", [$slotDateTime]);

        if ($reserve_id) {
            $query->where('id', '!=', $reserve_id);
        }

        return $query->pluck('assigned_group_uuid');
    }

    public function changeState(Request $request)
    {
        try {
            // 1. Comprehensive Validation
            $validated = $request->validate([
                'reserve_id' => 'required|uuid',
                'status' => 'required|string',
            ]);
            $json = ['scope_global' => ["restaurants"]];
            $reserve = $this->changeStateArray($validated['reserve_id'], $validated['status'], $json);
            return response()->json($reserve);
        }catch (Exception $e){
            return response()->json(['error' => 'no se pudo cambiar el estado']);
        }
    }

    public function changeStateArray($reserve_id, $status, array $json=null)
    {
        try {
            $reserve = Reserve::find($reserve_id);
            $reserve_before = $reserve->toArray();
            $reserve->status = $status;
            $reserve->update();
            $reserve_after = $reserve->toArray();
            $this->redisPushed("change_state_reservation", ["after" => $reserve_after, "before" => $reserve_before], $json);

            return $reserve;
        }catch (Exception $e){
            return ['error' => 'no se pudo cambiar el estado', 'message' => $e->getMessage()];
        }
    }

    public function publishEvent(Request $request)
    {
        $validated = $request->validate([
            'channel' => 'required|string',
            'payload' => 'required|json',
        ]);

        Redis::publish($validated['channel'], $validated['payload']);

        return response()->json(['status' => 'published']);
    }

    /**
     * Expires reservations that are past their time and are in 'to_assign' or 'pending' status.
     * This is intended to be run as a scheduled task.
     *
     * @return JsonResponse
     */
    public function expireReservations()
    {
        // It's better to iterate over branches to set the correct timezone for each one.
        $branches = \App\Models\Mobile\Branch::all();
        $total_expired = 0;
        $branches_expired_id = [];

        foreach ($branches as $branch) {
            $branch->restaurant->tenant->run(function () use ($branch) {
                $this->setTimezone($branch->id);

            });
            $now = Carbon::now();

            $expired_in_branch = Reserve::where('branch_id', $branch->id)
                ->where('reservation_datetime', '<', $now)
                ->whereIn('status', ['to_assign', 'pending'])
                ->update(['status' => 'expired']);

            $total_expired += $expired_in_branch;
            $branches_expired_id[] = ['id' => $branch->id, 'expired' => $expired_in_branch, 'customer_id' => $branch->customer_id];
        }
        $this->redisPushed("expire_reservations", $branches_expired_id, ['scope_global' => ["restaurants", "notification_dinner"]]);

        return response()->json([
            'message' => "Expired {$total_expired} reservations successfully.",
            'total_expired' => $total_expired
        ]);
    }
}
