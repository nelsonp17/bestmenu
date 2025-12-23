<?php

namespace App\GraphQL\Resolvers;

use App\Models\OpeningHour;
use App\Models\Tenant;
use Illuminate\Support\Facades\DB;
use App\Models\UserCustomer;
use GraphQL\Type\Definition\ResolveInfo;
use Illuminate\Support\Facades\Log;
use Nuwave\Lighthouse\Support\Contracts\GraphQLContext;

class OpeningHoursResolver
{
    /**
     * Pagina los UserCustomer e incluye estadísticas adicionales.
     *
     * @param null $root El objeto padre, en este caso es null.
     * @param array{first?: int, page?: int} $args Argumentos de la query (first, page).
     * @param GraphQLContext $context Contexto de la petición.
     * @param ResolveInfo $resolveInfo Información sobre la resolución de la query.
     * @return array|null La estructura de datos que coincide con UserCustomerPaginator.
     */
    public function paginatedWithStats($root, array $args, GraphQLContext $context, ResolveInfo $resolveInfo): array|null
    {
        try{
            $branch_id = $args['branch_id'];
            $find = \App\Models\Mobile\Branch::find($branch_id);
            $tenant_id = $find->restaurant->tenant_id;

            $tenant = Tenant::find($tenant_id);
            return $tenant->run(function () use ($branch_id) {

                // 2. Obtener los resultados paginados para la página actual.
                $paginator = OpeningHour::query()->where('branch_id', $branch_id)->paginate(
                    $args['first'] ?? 15,
                    ['*'],
                    'page',
                    $args['page'] ?? 1
                );

                // 3. Construir y devolver la estructura de respuesta personalizada.
                // Esta estructura debe coincidir exactamente con tu tipo OpeningHourPaginator.
                return [
                    'data' => $paginator->items(),
                    'paginatorInfo' => [
                        'total' => $paginator->total(),
                        'currentPage' => $paginator->currentPage(),
                        'lastPage' => $paginator->lastPage(),
                        'perPage' => $paginator->perPage(),
                        'count' => $paginator->count(),
                        'firstItem' => $paginator->firstItem(),
                        'lastItem' => $paginator->lastItem(),
                        'hasMorePages' => $paginator->hasMorePages(),
                    ],
                ];
            });
        }catch (\Exception $exception){
            Log::error($exception);
            return null;
        }


    }
}
