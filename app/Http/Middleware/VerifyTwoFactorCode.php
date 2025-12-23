<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redis;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;
use PragmaRX\Google2FA\Google2FA;
use PragmaRX\Google2FA\Exceptions\InvalidCharactersException;
use PragmaRX\Google2FA\Exceptions\SecretKeyTooShortException;
use App\Models\CentralUser; // Asegúrate que el namespace sea correcto para tu CentralUser

class VerifyTwoFactorCode
{

    public function handle(Request $request, Closure $next): Response
    {
        $key = "auth:verify_2fa";
        $dataJson = Redis::get($key);

        $data = (!empty($dataJson)) ? json_decode($dataJson, true) : null;
        if (!empty($data)) {
            return $next($request);
        }

        $expiresAt = 5*60; // 5 min


        $google2fa = new Google2FA(); // Google2FA $google2fa
        $user = Auth::user(); // O $request->user()

        if (!$user || empty($user->google2fa_secret) || !$user->enable_f2a) {
            return response()->json(['message' => '2FA no está habilitado para este usuario.'], 422); // // 422 Unprocessable Entity
        }

        // 1. Obtener el código de la solicitud (ajusta 'code' si usas otro nombre en el frontend)
        $code = $request->input('code', null);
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
            Redis::setex($key, $expiresAt, json_encode(['success' => true]));
            // El código es válido, permite que la solicitud continúe hacia el controlador
            return $next($request);
        } else {
            // El código es inválido
            return response()->json(['message' => 'El código 2FA proporcionado es inválido.'], 422); // 401 Unauthorized es apropiado aquí
        }
    }
}
