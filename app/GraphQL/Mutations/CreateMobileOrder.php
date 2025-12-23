<?php

namespace App\GraphQL\Mutations;

use App\Models\Mobile\Order as MobileOrder;
use GraphQL\Type\Definition\ResolveInfo;
use Nuwave\Lighthouse\Support\Contracts\GraphQLContext;

class CreateMobileOrder
{
    /**
     * Resuelve la mutación para crear una nueva orden móvil.
     *
     * @param  mixed  $_
     *   El valor del objeto padre (root), usualmente null para mutaciones.
     * @param  array<string, mixed>  $args
     *   Los argumentos pasados a la mutación (basados en CreateMobileOrderInput).
     * @param  \Nuwave\Lighthouse\Support\Contracts\GraphQLContext  $context
     *   El contexto de la solicitud GraphQL.
     * @param  \GraphQL\Type\Definition\ResolveInfo  $resolveInfo
     *   Información sobre la resolución de la consulta.
     * @return \App\Models\Mobile\Order
     *   La orden móvil creada.
     */
    public function resolve($_, array $args, GraphQLContext $context, ResolveInfo $resolveInfo): MobileOrder
    {
        // Aquí $args['input'] contendrá todos los campos de CreateMobileOrderInput.
        // Directamente podemos crear la orden usando los datos proporcionados.
        // Asegúrate de que el modelo MobileOrder tenga los campos correctos
        // y que sean fillable si usas mass assignment.

//        $input = $args['input'];
        $args['order_datetime'] = now(); // Set the current datetime
        $args['serial'] = date('Ymd') . '-' . mt_rand(1000, 9999); // Generate serial


        return MobileOrder::create($args);
    }
}
