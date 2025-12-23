<?php

namespace App\Http\Controllers\Central;

use App\Http\Controllers\Controller;
use App\Http\Requests\CentralProfileRequest;
use App\Http\Requests\CentralSecurityRequest;
use App\Models\CentralUser;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use PragmaRX\Google2FA\Google2FA;
use PragmaRX\Google2FA\Exceptions\InvalidCharactersException;
use PragmaRX\Google2FA\Exceptions\SecretKeyTooShortException;
use PragmaRX\Google2FALaravel\Exceptions\InvalidSecretKey;

class CentralProfileController extends Controller
{
    public function getData()
    {
        $user = Auth::user();
        return response()->json([
            'user'=>$user,
        ]);
    }


    public function update(CentralProfileRequest $request){
        try {
            CentralUser::whereId(Auth::id())->update($request->all());
            return response()->json(['message'=>'Los datos fueron actualizados correctamente '],200);
        } catch (\Throwable $th) {
            return response()->json(['data'=>$th],500);
        }
    }

    public function updatePassword(CentralSecurityRequest $request){
        // $id = Auth::id();

        try {
            $user = CentralUser::find(Auth::id());
            $user->password = bcrypt($request->get('password'));
            $user->email = $request->get('email');
            $user->save();
            return response()->json(['message'=>'Los datos fueron actualizados correctamente '],200);
        } catch (\Throwable $th) {
            return response()->json(['data'=>$th],500);
        }
    }

    /**
     * Genera y devuelve la URL del código QR para Google Authenticator.
     *
     * @param Request $request
     * @param Google2FA $google2fa Instancia del servicio Google2FA inyectada.
     * @return \Illuminate\Http\JsonResponse
     * @throws \PragmaRX\Google2FA\Exceptions\InvalidCharactersException
     * @throws \PragmaRX\Google2FA\Exceptions\SecretKeyTooShortException
     */
    public function get_qr(Request $request, Google2FA $google2fa): \Illuminate\Http\JsonResponse
    {
        /** @var CentralUser $user */
        $user = Auth::user();

        // Generar una nueva clave secreta si el usuario aún no tiene una
        // o si se solicita explícitamente regenerarla (podrías añadir un parámetro para esto)
        if (empty($user->google2fa_secret)) {
            $user->google2fa_secret = $google2fa->generateSecretKey();
            $user->enable_f2a = true;
            $user->save(); // Guarda la nueva clave secreta en la base de datos
        }else{
            $user->enable_f2a = true;
            $user->save(); // Guarda la nueva clave secreta en la base de datos
        }

        // Obtener la clave secreta del usuario
        $secretKey = $user->google2fa_secret;

        // Generar la URL del código QR
        // Parámetros: Nombre de la empresa/aplicación, Email/Identificador del usuario, Clave secreta
        $qrCodeUrl = $google2fa->getQRCodeUrl(
            config('app.name'), // Nombre de tu aplicación (desde config/app.php)
            $user->email,       // Email del usuario
            $secretKey          // La clave secreta del usuario
        );

        // Devolver la URL del QR y opcionalmente la clave secreta para entrada manual
        return response()->json([
            'qr_code_url' => $qrCodeUrl,
            'secret_key' => $secretKey // Útil si el usuario prefiere ingresar la clave manualmente
        ]);
    }

    public function disable_2fa(Request $request)
    {
         /** @var CentralUser $user */
        $user = Auth::user();
        $user->enable_f2a = false;
        $user->save(); // Guarda la nueva clave secreta en la base de datos

        return response()->json([
            'message' => '2FA deshabilitado correctamente',
        ]);
    }

    /**
     * Verifica el código TOTP proporcionado por el usuario.
     *
     * @param Request $request
     * @param Google2FA $google2fa
     * @return JsonResponse
     */
    public function test_code(Request $request, Google2FA $google2fa): JsonResponse
    {
        /** @var CentralUser $user */
        $user = Auth::user();

        // 1. Validar la entrada
        $validator = Validator::make($request->all(), [
            'code' => 'required|digits:6', // Asegura que el código sea requerido y tenga 6 dígitos
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422); // 422 Unprocessable Entity
        }

        // 2. Obtener el código y la clave secreta
        $code = $request->input('code');
        $secretKey = $user->google2fa_secret;

        // 3. Verificar que el usuario tenga una clave secreta configurada
        if (empty($secretKey)) {
            return response()->json(['message' => '2FA no está configurado para este usuario.'], 400); // 400 Bad Request
        }

        // 4. Verificar el código usando el paquete
        try {
            $isValid = $google2fa->verifyKey($secretKey, $code);
        } catch (InvalidSecretKey | InvalidCharactersException | SecretKeyTooShortException $e) {
            // Manejar errores relacionados con la clave secreta (aunque no deberían ocurrir si se generó correctamente)
             // Log::error('Error de clave secreta 2FA para usuario ' . $user->id . ': ' . $e->getMessage());
            return response()->json(['message' => 'Error interno al verificar el código.'], 500);
        } catch (\Exception $e) {
            // Capturar cualquier otro error inesperado
            // Log::error('Error inesperado al verificar código 2FA para usuario ' . $user->id . ': ' . $e->getMessage());
            return response()->json(['message' => 'Error interno inesperado.'], 500);
        }


        // 5. Devolver la respuesta
        if ($isValid) {
            // Opcional: Podrías marcar aquí que el 2FA ha sido verificado exitosamente
            // en esta sesión si necesitas ese tipo de lógica.
            // Por ejemplo: session(['2fa_verified' => true]);

            return response()->json(['message' => 'Código 2FA verificado correctamente.']);
        } else {
            return response()->json(['message' => 'El código 2FA proporcionado es inválido.'], 400); // 401 Unauthorized o 422 si prefieres
        }
    }

}
