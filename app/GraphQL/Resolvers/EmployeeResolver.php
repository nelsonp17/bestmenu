<?php

namespace App\GraphQL\Resolvers;

use App\Http\Controllers\SendEmailController;
use App\Http\Controllers\UtilsController;
use App\Models\CoreCompany;
use App\Models\Customer;
use App\Models\TenantUser;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Nuwave\Lighthouse\Execution\ResolveInfo;
use Nuwave\Lighthouse\Support\Contracts\GraphQLContext;
use Nuwave\Lighthouse\Exceptions\AuthenticationException;

class EmployeeResolver
{
    public SendEmailController|null $emailController = null;
    public function login($root, array $args, GraphQLContext $context, ResolveInfo $resolveInfo)
    {
        $credentials = [
             'email' => $args['email'],
             'password' => $args['password'],
        ];

        // 1. Buscar el UserCustomer por NIF
        return tenancy()->central(function () use ($credentials, $args) {
            $company = CoreCompany::where("name", $args["company_name"])->first();
            if(!$company){
                return null;
            }
            return $company->tenant_company->tenant->run(function ($tenant) use ($credentials) {
                // Intentamos autenticar al usuario con las credenciales proporcionadas.
                if (!Auth::guard('Tenant')->attempt($credentials)) {
                    throw new AuthenticationException('Las credenciales proporcionadas son incorrectas.');
                }
                ///$user = TenantUser::where('email', $credentials['email'])->first();
                $user = Auth::guard('Tenant')->user();

                // Creamos un token de Sanctum para el usuario autenticado.
                $token = $user->createToken('auth_token')->plainTextToken;


                // Convertimos el usuario a un array
                $userArray = $user->toArray();

                // Formateamos manualmente el campo de fecha
                if (isset($userArray['email_verified_at'])) {
                    // Carbon parseará la fecha del array y la formateará como se necesita
                    $userArray['email_verified_at'] = \Carbon\Carbon::parse($userArray['email_verified_at'])->format('Y-m-d H:i:s');
                }

                // Devolvemos un payload con el token y los datos del usuario.
                return [
                    'token' => $token,
                    'user' => $userArray,
                    'tenant' => $tenant,
                ];
            });
        });
    }

    public String $web = "";

    private function send($user, $password)
    {
        $this->emailController = new SendEmailController();

        $emailRequest = new Request([
            'domain' => $this->emailController->emailData->constructURL($this->web),
            'name' => $user->name,
            'email' => $user->email,
            'password' => $password,
        ]);
        $this->emailController->credentials($emailRequest);
    }

    /**
     * @throws Exception
     */
    public function recoveryPassword($root, array $args, GraphQLContext $context, ResolveInfo $resolveInfo)
    {
        $email = $args['email'];
        $company_name = $args["company_name"] ?? null;
        $password = UtilsController::generateTemporaryPassword();

        if($company_name == null){
            $user = TenantUser::where('email', $email)->first();
            $user->password = bcrypt($password);
            $user->update();

            if($this->web == ""){
                $this->web = tenancy()->tenant->sitio;
            }

            // enviamos el email de recuperación de contraseña
            tenancy()->central(function () use ($password, $user) {
                $this->send($user, $password);
            });

            return $user;
        }else{
            // 1. Buscar el UserCustomer por NIF
            return tenancy()->central(function () use ($password, $email, $company_name) {
                $company = CoreCompany::where("name", $company_name)->first();
                if(!$company){
                    return null;
                }
                $this->web = $company->tenant_company->tenant->sitio;
                $user = $company->tenant_company->tenant->run(function ($tenant) use ($password, $email) {
                    $user = TenantUser::where('email', $email)->first();
                    $user->password = bcrypt($password);
                    $user->update();



                    return $user;
                });
                $this->send($user, $password);
                return $user;
            });

        }
    }
}
