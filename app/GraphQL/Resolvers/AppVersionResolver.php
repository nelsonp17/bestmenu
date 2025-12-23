<?php

namespace App\GraphQL\Resolvers;

use App\Models\App;
use GraphQL\Type\Definition\ResolveInfo;
use Nuwave\Lighthouse\Support\Contracts\GraphQLContext;

class AppVersionResolver
{
    /**
     * Return the latest version for a given application name.
     *
     * @param  null  $root
     * @param  array<string, mixed>  $args
     * @param  \Nuwave\Lighthouse\Support\Contracts\GraphQLContext  $context
     * @param  \GraphQL\Type\Definition\ResolveInfo  $resolveInfo
     * @return \App\Models\AppVersion|null
     */
    public function latest($root, array $args, GraphQLContext $context, ResolveInfo $resolveInfo): ?\App\Models\AppVersion
    {
        return tenancy()->central(function () use ($args) {
            // Find the app by its unique name.
            $app = App::where('name', $args['name'])->first();

            if (! $app) {
                // If the app doesn't exist, return null. The validation rule in the schema should prevent this.
                return null;
            }

            // Get the latest version for that app, filtered by platform, and ordered by version_code in descending order.
            return $app->versions()
                ->where('platform', $args['platform'])
                ->orderBy('version_code', 'desc')->first();
        });
    }
}
