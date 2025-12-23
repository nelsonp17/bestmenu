<?php

namespace App\GraphQL\Resolvers;

use App\Models\Mobile\Branch as MobileBranch;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Nuwave\Lighthouse\Support\Contracts\GraphQLContext;

class MobileBranchesByIds
{
    /**
     * Resuelve la query para obtener múltiples sucursales por sus IDs.
     *
     * @param  mixed  $_
     * @param  array{ids: array<string>, first?: int, page?: int}  $args
     * @param  \Nuwave\Lighthouse\Support\Contracts\GraphQLContext  $context
     * @return array
     */
    public function resolve($_, array $args, GraphQLContext $context): array
    {
        $ids = $args['ids'];
        $perPage = $args['first'] ?? 15;
        $page = $args['page'] ?? 1;

        // 1. Construir la consulta base sin ejecutarla.
        $query = MobileBranch::whereIn('id', $ids);

        // 2. Paginar los resultados manualmente.
        $paginator = $query->paginate(
            $perPage,
            ['*'],
            'page',
            $page
        );

        // 3. Construir y devolver la estructura de respuesta personalizada.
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
    }
}
