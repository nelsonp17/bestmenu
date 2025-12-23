<?php

namespace App\GraphQL\Resolvers;

use Illuminate\Support\Facades\DB;
use App\Models\UserCustomer;
use GraphQL\Type\Definition\ResolveInfo;
use Nuwave\Lighthouse\Support\Contracts\GraphQLContext;

class UserCustomerResolver
{
    /**
     * Pagina los UserCustomer e incluye estadísticas adicionales.
     *
     * @param  null  $root  El objeto padre, en este caso es null.
     * @param  array{first?: int, page?: int}  $args  Argumentos de la query (first, page).
     * @param  GraphQLContext  $context  Contexto de la petición.
     * @param  ResolveInfo  $resolveInfo  Información sobre la resolución de la query.
     * @return array La estructura de datos que coincide con UserCustomerPaginator.
     */
    public function paginatedWithStats($root, array $args, GraphQLContext $context, ResolveInfo $resolveInfo): array
    {
        // 1. Ejecutar una única consulta para obtener ambos conteos de forma eficiente.
        $userCounts = UserCustomer::query()
            ->select('is_mobile', DB::raw('count(*) as total'))
            ->groupBy('is_mobile')
            ->pluck('total', 'is_mobile');

        // Asignar los valores, usando 0 como predeterminado si no hay usuarios de un tipo.
        $mobileUsersCount = $userCounts[true] ?? 0;
        $webUsersCount = $userCounts[false] ?? 0;

        // 2. Obtener los resultados paginados para la página actual.
        $paginator = UserCustomer::query()->paginate(
            $args['first'] ?? 15,
            ['*'],
            'page',
            $args['page'] ?? 1
        );

        $query = UserCustomer::query();

        // Agrupamos los filtros principales (nombre y NIF) para que actúen juntos.
        // La consulta resultante será como: WHERE (condicion_nombre AND condicion_nif)
        $query->where(function ($q) use ($args) {
            // Filtro por nombre (si se proporciona)
            if (isset($args['name']) && $args['name'] != '') {
                $q->where('name', 'ilike', '%' . $args['name'] . '%');
            }
            if (isset($args['nif']) && $args['nif'] != '') {
                $q->where('nif', 'ilike', '%' . $args['nif'] . '%');
            }
            if (isset($args['email']) && $args['email'] != '') {
                $q->where('email', 'ilike', '%' . $args['email'] . '%');
            }
            if (isset($args['phone']) && $args['phone'] != '') {
                $q->where('phone', 'ilike', '%' . $args['phone'] . '%');
            }

            // Filtro por NIF (si se proporciona)
            if (isset($args['has_nif']) && $args['has_nif']) {
                $q->whereNotNull('nif')->where('nif', '!=', '');
            }
        });

        // Si se especifica, nos aseguramos de que "Clientes varios" siempre se incluya
        // en los resultados, sin importar los otros filtros.
        // La consulta resultante será como: WHERE (...) OR name LIKE '%Clientes varios%'
        if (isset($args['show_various_clients']) && $args['show_various_clients']) {
            $query->orWhere('name', 'like', '%Clientes varios%');
        }

        $paginator = $query->paginate(
            $args['first'] ?? 15,
            ['*'],
            'page',
            $args['page'] ?? 1
        );

        // 3. Construir y devolver la estructura de respuesta personalizada.
        // Esta estructura debe coincidir exactamente con tu tipo UserCustomerPaginator.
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
            'mobileUsersCount' => $mobileUsersCount,
            'webUsersCount' => $webUsersCount,
        ];
    }
}
