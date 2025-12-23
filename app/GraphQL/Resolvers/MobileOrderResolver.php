<?php

namespace App\GraphQL\Resolvers;

use App\Models\Mobile\Order;
use Nuwave\Lighthouse\Support\Contracts\GraphQLContext;
use Nuwave\Lighthouse\Execution\ResolveInfo;

class MobileOrderResolver
{
    /**
     * Resolve a single MobileOrder by ID.
     *
     * @param  null  $_           The previous result, ignored.
     * @param  array  $args       The arguments passed to the query.
     * @param  GraphQLContext  $context    The GraphQL context.
     * @param  ResolveInfo  $resolveInfo The resolve info.
     * @return Order|null
     */
    public function find($_, array $args, GraphQLContext $context, ResolveInfo $resolveInfo)
    {
        $query = Order::query();

        if (isset($args['status_in']) && is_array($args['status_in']) && count($args['status_in']) > 0) {
            $query->whereIn('status', $args['status_in']);
        }
        if (isset($args['type_order_in']) && is_array($args['type_order_in']) && count($args['type_order_in']) > 0) {
            $query->whereIn('type_order', $args['type_order_in']);
        }
        if (isset($args['branch_id'])) {
            $query->where('branch_id', $args['branch_id']);
        }
        if (isset($args['customer_id'])) {
            $query->where('customer_id', $args['customer_id']);
        }
        if (isset($args['serial'])) {
            $query->where('serial', $args['serial']);
        }
        if (isset($args['waiter_id'])) {
            $query->where('waiter_id', $args['waiter_id']);
        }
        if (isset($args['id'])) {
            $query->where('id', $args['id']);
        }
        if (isset($args['restaurant_id'])) {
            $query->where('restaurant_id', $args['restaurant_id']);
        }
        if (isset($args['type_order'])) {
            $query->where('type_order', $args['type_order']);
        }
        if (isset($args['status'])) {
            $query->where('status', $args['status']);
        }

        return $query->first();
    }

    /**
     * Resolve a paginated list of MobileOrders.
     *
     * @param  null  $_           The previous result, ignored.
     * @param  array  $args       The arguments passed to the query.
     * @param  GraphQLContext  $context    The GraphQL context.
     * @param  ResolveInfo  $resolveInfo The resolve info.
     * @return array
     */
    public function paginate($_, array $args, GraphQLContext $context, ResolveInfo $resolveInfo)
    {
        $query = Order::query();

        if (isset($args['status_in']) && is_array($args['status_in']) && count($args['status_in']) > 0) {
            $query->whereIn('status', $args['status_in']);
        }
        if (isset($args['type_order_in']) && is_array($args['type_order_in']) && count($args['type_order_in']) > 0) {
            $query->whereIn('type_order', $args['type_order_in']);
        }
        if (isset($args['branch_id'])) {
            $query->where('branch_id', $args['branch_id']);
        }
        if (isset($args['customer_id'])) {
            $query->where('customer_id', $args['customer_id']);
        }
        if (isset($args['serial'])) {
            $query->where('serial', $args['serial']);
        }
        if (isset($args['waiter_id'])) {
            $query->where('waiter_id', $args['waiter_id']);
        }
        if (isset($args['id'])) {
            $query->where('id', $args['id']);
        }
        if (isset($args['restaurant_id'])) {
            $query->where('restaurant_id', $args['restaurant_id']);
        }
        if (isset($args['type_order'])) {
            $query->where('type_order', $args['type_order']);
        }
        if (isset($args['status'])) {
            $query->where('status', $args['status']);
        }

        $first = $args['first'] ?? 10;
        $page = $args['page'] ?? 1;

        $paginator = $query->paginate($first, ['*'], 'page', $page);

//        return $query->paginate($first, ['*'], 'page', $page);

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
