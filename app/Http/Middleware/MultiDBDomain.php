<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Stancl\Tenancy\Middleware\IdentificationMiddleware;
use Symfony\Component\HttpFoundation\Response;
use Stancl\Tenancy\Resolvers\DomainTenantResolver;
use Stancl\Tenancy\Tenancy;
class MultiDBDomain extends IdentificationMiddleware
{
    /** @var callable|null */
    public static $onFail;

    /** @var Tenancy */
    protected $tenancy;

    /** @var DomainTenantResolver */
    protected $resolver;

    public function __construct(Tenancy $tenancy, DomainTenantResolver $resolver)
    {
        $this->tenancy = $tenancy;
        $this->resolver = $resolver;
    }

    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        // Obtenemos el host de la petición (ej: 'tenant1.foodscan.test' o 'foodscan.test')
        $hostname = $request->getHost();

        // Obtenemos la lista de dominios centrales desde la configuración
        $centralDomains = config('tenancy.central_domains');

        // Comprobamos si el host actual está en la lista de dominios centrales
        if (in_array($hostname, $centralDomains)) {
            // Si es un dominio central, no hacemos nada de tenancy.
            // Simplemente dejamos que la petición continúe a la siguiente capa.
            return $next($request);
        }

        // Si NO es un dominio central, entonces es un subdominio de un tenant.
        // Procedemos a inicializar el tenant como lo hacía antes.
        return $this->initializeTenancy(
            $request,
            $next,
            $hostname
        );
    }
}
