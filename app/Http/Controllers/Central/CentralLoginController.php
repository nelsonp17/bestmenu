<?php

namespace App\Http\Controllers\Central;


use App\Http\Controllers\Controller;
use App\Models\CentralUser;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use PragmaRX\Google2FA\Exceptions\InvalidCharactersException;
use PragmaRX\Google2FA\Exceptions\SecretKeyTooShortException;
use PragmaRX\Google2FA\Google2FA;

class CentralLoginController extends Controller
{

    public string $token;

    /**
     * @throws \Exception
     */
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => ['required', 'string', 'email', 'max:255'],
            'password' => ['required', 'string', 'min:6'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }

        $email = $request->email;

        if (!Auth::guard('Central')->attempt( $request->only('email', 'password') )) {
            return response()->json([
                'errors' => ['validation' => trans('all.message.credentials_invalid')]
            ], 400);
        }

        $user = CentralUser::where('email', $email)->first();

        // VERIFICAR QUE ESTA VERIFICADO EL USUARIO
        if ($user->email_verified_at === null) {
            return new JsonResponse(
                [
                    'success' => false,
                    'message' => 'Please verify your email before you can continue'
                ],
                401
            );
        }
        $this->token = $user->createToken('auth_token')->plainTextToken;


//        return response()->json([
//            'message' => trans('all.message.login_success'),
//            'token'             => $this->token,
//            'user' => $user,
//        ]);
        return $this->checkCode($request, $user);
    }

    public function checkCode(Request $request, CentralUser $user)
    {
        $google2fa = new Google2FA(); // Google2FA $google2fa
        if (empty($user->google2fa_secret) || !$user->enable_f2a) {
           return response()->json([
                'message' => trans('all.message.login_success'),
                'token'             => $this->token,
                'user' => $user,
            ]);
        }

        // 1. Obtener el código de la solicitud (ajusta 'code' si usas otro nombre en el frontend)
        $code = $request->input('code');
        if ($code == null){
            $code = $request->header('X-2FA-Code');
        }

        // 2. Validar la entrada
        if (empty($code) || strlen($code) !== 6 || !ctype_digit($code)) {
            return response()->json(['message' => 'El código 2FA es inválido o no fue proporcionado.'], 422); // 422 Unprocessable Entity
        }

        // 3. Obtener la clave secreta
        $secretKey = $user->google2fa_secret;

        // 4. Verificar el código usando el paquete
        try {
            // No necesitas crear new Google2FA(), ya la inyectamos
            $isValid = $google2fa->verifyKey($secretKey, $code);

        } catch (InvalidCharactersException | SecretKeyTooShortException $e) {
            Log::error('Error de clave secreta 2FA para usuario ' . $user->id . ': ' . $e->getMessage());
            return response()->json(['message' => 'Error interno al verificar el código (clave inválida).'], 500);
        } catch (\Exception $e) {
            Log::error('Error inesperado al verificar código 2FA para usuario ' . $user->id . ': ' . $e->getMessage());
            return response()->json(['message' => 'Error interno inesperado.'], 500);
        }

        // 5. Devolver la respuesta o continuar
        if ($isValid) {
            // El código es válido, permite que la solicitud continúe hacia el controlador
            return response()->json([
                'message' => trans('all.message.login_success'),
                'token'             => $this->token,
                'user' => $user,
            ]);
        } else {
            // El código es inválido
            return response()->json(['message' => 'El código 2FA proporcionado es inválido.'], 422); // 401 Unauthorized es apropiado aquí
        }

    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json([
            'message' => trans('all.message.logout_success')
        ], 200);
    }
}
