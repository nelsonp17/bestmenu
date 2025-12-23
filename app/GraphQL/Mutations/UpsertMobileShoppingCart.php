<?php

namespace App\GraphQL\Mutations;

use App\Models\Mobile\ShoppingCart as MobileShoppingCart;
use GraphQL\Type\Definition\ResolveInfo;
use Nuwave\Lighthouse\Support\Contracts\GraphQLContext;

class UpsertMobileShoppingCart
{
    /**
     * Resuelve la mutación para crear o actualizar un carrito de compras.
     *
     * @param  mixed  $_
     *   El valor del objeto padre (root), usualmente null para mutaciones.
     * @param  array<string, mixed>  $args
     *   Los argumentos pasados a la mutación.
     * @param  \Nuwave\Lighthouse\Support\Contracts\GraphQLContext  $context
     *   El contexto de la solicitud GraphQL.
     * @param  \GraphQL\Type\Definition\ResolveInfo  $resolveInfo
     *   Información sobre la resolución de la consulta.
     * @return \App\Models\Mobile\ShoppingCart
     *   El carrito de compras creado o actualizado.
     */
    public function resolve($_, array $args, GraphQLContext $context, ResolveInfo $resolveInfo): MobileShoppingCart
    {
        // 1. Atributos para buscar el registro existente.
        //    Buscamos un carrito que pertenezca al 'customer_id' proporcionado.
        $searchAttributes = [
            'customer_id' => $args['customer_id'],
        ];

        // 2. Valores para actualizar el registro si se encuentra,
        //    o para crear el nuevo registro si no existe.
        $valuesToUpdateOrCreate = [
            'restaurant_id' => $args['restaurant_id'],
            'branch_id'     => $args['branch_id'],
            'data'          => $args['data'] ?? null,
        ];

        // Ejecutamos la operación "update or create" de Eloquent y devolvemos el modelo.
        // Esta es la forma más eficiente y segura de realizar esta operación.
        return MobileShoppingCart::updateOrCreate($searchAttributes, $valuesToUpdateOrCreate);
    }
}