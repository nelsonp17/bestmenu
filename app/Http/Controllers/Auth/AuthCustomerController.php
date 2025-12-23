<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Controllers\SendEmailController;
use App\Models\UserCustomer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\JsonResponse;

class AuthCustomerController extends Controller
{
    public $emailController = null;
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
     * Register a new customer user.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function register(Request $request): JsonResponse
    {
        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:user_customers'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }


        $user = UserCustomer::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'is_mobile' => true,
        ]);
        $this->sendEmailWelcome($user);

        return response()->json([
            'success' => 'Customer registered successfully',
            'data' => $user,
        ], 201);
    }
}

