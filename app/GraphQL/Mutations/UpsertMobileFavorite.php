<?php

namespace App\GraphQL\Mutations;

use App\Models\Mobile\Favorite as MobileFavorite;
use GraphQL\Type\Definition\ResolveInfo;
use Nuwave\Lighthouse\Support\Contracts\GraphQLContext;

class UpsertMobileFavorite
{
    /**
     * Resuelve la mutación para crear o actualizar un registro de favoritos.
     *
     * @param  mixed  $_
     *   El valor del objeto padre (root), usualmente null para mutaciones.
     * @param  array<string, mixed>  $args
     *   Los argumentos pasados a la mutación (customer_id, data, restaurants).
     * @param  \Nuwave\Lighthouse\Support\Contracts\GraphQLContext  $context
     *   El contexto de la solicitud GraphQL.
     * @param  \GraphQL\Type\Definition\ResolveInfo  $resolveInfo
     *   Información sobre la resolución de la consulta.
     * @return \App\Models\Mobile\Favorite
     *   El registro de favorito creado o actualizado.
     */
    public function resolve($_, array $args, GraphQLContext $context, ResolveInfo $resolveInfo): MobileFavorite
    {
        // Usamos el método updateOrCreate de Eloquent.
        // Es la forma más limpia y segura de hacer un "upsert".

        // 1. El primer array contiene las condiciones para BUSCAR el registro.
        //    En este caso, buscamos un favorito que coincida con el 'customer_id'.
        $searchAttributes = [
            'customer_id' => $args['customer_id'],
        ];

        // 2. El segundo array contiene los valores que se ACTUALIZARÁN si se encuentra,
        //    o con los que se CREARÁ el nuevo registro si no se encuentra.
        //    Lighthouse se encarga de fusionar el primer y segundo array al crear.
        $valuesToUpdateOrCreate = [
            'data'        => $args['data'] ?? null,
            'restaurants' => $args['restaurants'] ?? null,
        ];

        // Ejecutamos la operación y devolvemos el modelo resultante.
        return MobileFavorite::updateOrCreate($searchAttributes, $valuesToUpdateOrCreate);
    }
}
