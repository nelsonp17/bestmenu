<?php

namespace App\GraphQL\Resolvers;

use App\Http\Controllers\Admin\ReserveController;
use GraphQL\Type\Definition\ResolveInfo;
use Illuminate\Http\Request;
use Nuwave\Lighthouse\Support\Contracts\GraphQLContext;

class ReserveResolver
{
    /**
     * Resuelve la consulta de clientes, combinando datos del tenant y la base de datos central, con paginación.
     *
     * @param  mixed  $root
     * @param  array  $args
     * @param GraphQLContext $context
     * @param ResolveInfo $resolveInfo
     * @return array
     */
    public function reserves($root, array $args, GraphQLContext $context, ResolveInfo $resolveInfo): array
    {
        $customer_id = $args['customer_id'] ?? null;
        $statusIn = $args['status_in'] ?? null;
        $status = (!empty($statusIn)) ? $statusIn : $args['status'] ?? null;
        $name = $args['name'] ?? null;
        $phone = $args['phone'] ?? null;
        $branch_id = $args['branch_id'] ?? null;
        $id = $args['id'] ?? null;
        $orderBy = $args['orderBy'] ?? null;
        $orderColumn = (isset($orderBy['column'])) ? $orderBy['column'] : null;
        $orderType = (isset($orderBy['order'])) ? $orderBy['order'] : null;

        $perPage = $args['first'] ?? 15;
        $page = $args['page'] ?? 1;

        $controller = new ReserveController();
        $paginator = $controller->list(false, $orderColumn, $orderType, $id, null, $customer_id, $phone, $name, $status, $branch_id, null, $perPage, $page, $orderBy);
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

    public function listNonPaginated($root, array $args, GraphQLContext $context, ResolveInfo $resolveInfo): array
    {
        $branch_id = $args['branch_id'] ?? null;
        if (!$branch_id) {
            throw new \Exception('Branch ID is required.');
        }

        $response = (new ReserveController())->listNonPaginated($branch_id);

        // The controller returns a JsonResponse, so we decode its content.
//        $data = json_decode($response->getContent(), true);

        return [
            'to_assign' => $response['to_assign'] ?? [],
            'pending' => $response['pending'] ?? [],
            'history' => $response['history'] ?? [],
        ];
    }
}
