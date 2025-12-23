<?php

namespace App\GraphQL\Resolvers;

use App\Models\Customer;
use App\Models\UserCustomer;
use Illuminate\Support\Collection;
use GraphQL\Type\Definition\ResolveInfo;
use Nuwave\Lighthouse\Support\Contracts\GraphQLContext;

class CustomerResolver
{
    /**
     * Resuelve la consulta de clientes, combinando datos del tenant y la base de datos central, con paginación.
     *
     * @param  mixed  $root
     * @param  array  $args
     * @param  \Nuwave\Lighthouse\Support\Contracts\GraphQLContext  $context
     * @param  \GraphQL\Type\Definition\ResolveInfo  $resolveInfo
     * @return array
     */
    public function resolve($root, array $args, GraphQLContext $context, ResolveInfo $resolveInfo): array
    {
        // 1. Obtener los IDs de UserCustomer que coinciden con los filtros de la base de datos central.
        $matchingUserCustomerIds = tenancy()->central(function () use ($args) {
            $query = UserCustomer::query();
            $hasFilters = false;

            if (!empty($args['name'])) {
                $query->where('name', 'like', '%' . $args['name'] . '%');
                $hasFilters = true;
            }
            if (!empty($args['nif'])) {
                $query->where('nif', 'like', '%' . $args['nif'] . '%');
                $hasFilters = true;
            }
            if (!empty($args['email'])) {
                $query->where('email', 'like', '%' . $args['email'] . '%');
                $hasFilters = true;
            }
            if (!empty($args['phone'])) {
                $query->where('phone', 'like', '%' . $args['phone'] . '%');
                $hasFilters = true;
            }

            if ($hasFilters) {
                return $query->pluck('id')->toArray();
            }
            return null;
        });

        // 2. Construir la consulta principal sobre los clientes del tenant.
        $tenantCustomersQuery = Customer::query();

        if ($matchingUserCustomerIds !== null) {
            if (empty($matchingUserCustomerIds)) {
                return [
                    'data' => [],
                    'paginatorInfo' => [
                        'total' => 0,
                        'currentPage' => $args['page'] ?? 1,
                        'lastPage' => 1,
                        'perPage' => $args['first'] ?? 15,
                        'count' => 0,
                        'firstItem' => null,
                        'lastItem' => null,
                        'hasMorePages' => false,
                    ],
                ];
            }
            $tenantCustomersQuery->whereIn('user_customer_id', $matchingUserCustomerIds);
        }

        // 3. Paginar los resultados.
        $paginator = $tenantCustomersQuery->paginate(
            $args['first'] ?? 15,
            ['*'],
            'page',
            $args['page'] ?? 1
        );

        // 4. Obtener los user_customer_id de los clientes paginados.
        $userCustomerIds = $paginator->pluck('user_customer_id')->filter()->unique()->toArray();

        // 5. Obtener los datos completos de UserCustomer de la base de datos central.
        $centralUserCustomersById = new Collection();
        if (!empty($userCustomerIds)) {
            $centralUserCustomersById = tenancy()->central(function () use ($userCustomerIds) {
                return UserCustomer::whereIn('id', $userCustomerIds)->get()->keyBy('id');
            });
        }

        // 6. Mapear los resultados para construir la estructura de respuesta.
        $resultData = $paginator->map(function ($tenantCustomer) use ($centralUserCustomersById) {
            $userCustomerData = $tenantCustomer->user_customer_id
                ? $centralUserCustomersById->get($tenantCustomer->user_customer_id)
                : null;

            return (object) [
                'id'               => $tenantCustomer->id,
                'user_customer_id' => $tenantCustomer->user_customer_id,
                'user_customer'    => $userCustomerData,
                'created_at'       => $tenantCustomer->created_at,
                'updated_at'       => $tenantCustomer->updated_at,
            ];
        });

        // 7. Devolver la estructura del paginador.
        return [
            'data' => $resultData->values(),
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
