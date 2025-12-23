<?php

namespace App\GraphQL\Resolvers;

use AllowDynamicProperties;
use App\Http\Controllers\SendEmailController;
use App\Http\Controllers\UtilsController;
use App\Models\Customer;
use App\Models\UserCustomer;
use DASPRiD\Enum\Exception\ExpectationException;
use GraphQL\Type\Definition\ResolveInfo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Nuwave\Lighthouse\Support\Contracts\GraphQLContext;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\DB;

#[AllowDynamicProperties] class UserCustomerMutator
{
    /**
     * Resuelve la mutación para buscar o crear un UserCustomer por NIF.
     *
     * @param mixed $root
     * @param array $args
     * @param \Nuwave\Lighthouse\Support\Contracts\GraphQLContext $context
     * @param \GraphQL\Type\Definition\ResolveInfo $resolveInfo
     * @return \App\Models\UserCustomer
     * @throws \Exception
     */
    public function findOrCreate($root, array $args, GraphQLContext $context, ResolveInfo $resolveInfo)
    {
        $input = $args['input'];
        $nif = $input['nif'];

        // 1. Buscar el UserCustomer por NIF
        $userCustomer = tenancy()->central(function () use ($nif) {
            return UserCustomer::where('nif', $nif)->first();
        });

        if ($userCustomer) {
            // Verifica que no esta marcado como eliminado (en contexto de tenant)
            $customer_trash = Customer::where(['user_customer_id' => $userCustomer->id])->onlyTrashed()->first();
            if($customer_trash){
                $customer_trash->restore();
            }else{
                $customer = Customer::where(['user_customer_id' => $userCustomer->id])->first();
                if (!$customer) {
                    $customer = Customer::create([
                        'user_customer_id' => $userCustomer->id,
                    ]);
                }
            }
            return $userCustomer;
        }

        // 2. Si el usuario no existe, lo creamos en ambas tablas dentro de una transacción.
        DB::beginTransaction();
        try {
            // Crear en la tabla user_customers
            $userCustomer = tenancy()->central(function () use ($nif, $input) {
                return UserCustomer::create([
                    'nif' => $nif,
                    'name' => $input['name'],
                    'email' => $input['email'],
                    'phone' => $input['phone'] ?? null,
                    'address' => $input['address'] ?? null,
                    'zip_code' => $input['zip_code'] ?? null,
                    'country_code' => $input['country_code'] ?? null,
                    'is_mobile' => $input['is_mobile'] ?? false,
                    'city_id' => $input['city_id'],
                    'cod_country' => $input['cod_country'],
                    'cod_state' => $input['codigo_state'],
                ]);
            });

            // Crear en la tabla customer_details (segunda tabla)
            $customer = Customer::create([
                'user_customer_id' => $userCustomer->id,
            ]);

            DB::commit();

            return $userCustomer;

        } catch (\Exception $e) {
            DB::rollBack();
            // Lanza una excepción GraphQL para que el cliente la reciba.
            throw new \Exception("Error al crear el usuario y sus detalles: " . $e->getMessage());
        }
    }

    public function findByNif($root, array $args, GraphQLContext $context, ResolveInfo $resolveInfo)
    {
        $nif = $args['nif'];

        // 1. Buscar el UserCustomer por NIF
        $userCustomer = tenancy()->central(function () use ($nif) {
            return UserCustomer::where('nif', $nif)->first();
        });

        if ($userCustomer){
            return $userCustomer;
        }

        return null;


    }

    public function findByEmail($root, array $args, GraphQLContext $context, ResolveInfo $resolveInfo)
    {
        $email = $args['email'];

        // 1. Buscar el UserCustomer por email
        $userCustomer = tenancy()->central(function () use ($email) {
            return UserCustomer::where('email', $email)->first();
        });

        if ($userCustomer){
            return $userCustomer;
        }

        return null;


    }

        /**
     * Resuelve la mutación para actualizar un UserCustomer existente por su ID.
     *
     * @param mixed $root
     * @param array $args
     * @param \Nuwave\Lighthouse\Support\Contracts\GraphQLContext $context
     * @param \GraphQL\Type\Definition\ResolveInfo $resolveInfo
     * @return \App\Models\UserCustomer
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException
     * @throws \Exception
     */
    public function update2($root, array $args, GraphQLContext $context, ResolveInfo $resolveInfo)
    {
        $input = $args['input'];
        $id = $args['id'];

        // Usamos una transacción para garantizar la integridad de los datos.
        return tenancy()->central(function () use ($id, $input) {
            // 1. Buscar el UserCustomer por ID. findOrFail lanzará una excepción si no lo encuentra.
            $user = UserCustomer::findOrFail($id);

            // 2. Actualizar los datos del usuario con la información del input.
            $user->update($input);

            return $user;
        });
    }

    /**
     * Authenticate a user customer.
     *
     * @param  mixed  $root
     * @param  array  $args
     * @return array
     * @throws \Illuminate\Validation\ValidationException
     */
    public function login($root, array $args)
    {
        $credentials = [
            'email' => $args['email'],
            'password' => $args['password'],
        ];

        $user = tenancy()->central(function () use ($credentials) {
            $user = UserCustomer::where('email', $credentials['email'])->first();

            if (!$user || !Hash::check($credentials['password'], $user->password)) {
                throw ValidationException::withMessages([
                    'email' => ['Las credenciales proporcionadas son incorrectas.'],
                ]);
            }
            return $user;
        });


        $token = $user->createToken('auth-token')->plainTextToken;

        return [
            'token' => $token,
            'user' => $user,
        ];
    }

    /**
     * Create a new user customer with a password.
     *
     * @param  mixed  $root
     * @param  array  $args
     * @return \App\Models\UserCustomer
     */
    public function createWithPassword($root, array $args)
    {
        return tenancy()->central(function () use ($args) {
            $user = UserCustomer::where('email', $args['email'])->first();
            if($user != null){
                return $user;
            }
            $user = UserCustomer::create([
                'name' => $args['name'],
                'email' => $args['email'],
                'password' => Hash::make($args['password']),
                'is_mobile' => true,
            ]);
            $this->sendEmailWelcome($user);
            return $user;
        });
    }


    private function sendEmailWelcome($user)
    {
        $this->emailController = new SendEmailController();

        $settings = $this->emailController->settings("welcome_customers", [
            'name' => $user->name,
        ], [
            'subject' => "Bienvenido a Bestmenu",
            'to' => $user->email,
        ]);
        $this->emailController->send($settings);
    }

    private function sendEmailRecoveryPassword($user, $password)
    {
        $this->emailController = new SendEmailController();

        $settings = $this->emailController->settings("forgot_password_customers", [
            'name' => $user->name,
            'password' => $password,
        ], [
            'subject' => "Correo de recuperación de contraseña a Bestmenu",
            'to' => $user->email,
        ]);
        $this->emailController->send($settings);
    }

    /**
     * @throws \Exception
     */
    public function recoveryPassword($root, array $args, GraphQLContext $context, ResolveInfo $resolveInfo)
    {
        $email = $args['email'];
        // enviamos el email de recuperación de contraseña
        return tenancy()->central( function () use ($email) {
            $user = UserCustomer::where('email', $email)->first();

            if($user == null){
                return null;
            }

            $password = UtilsController::generateTemporaryPassword(8);
            $user->password = bcrypt($password);
            $user->update();
            $this->sendEmailRecoveryPassword($user, $password);

            return $user;
        });


    }
}
