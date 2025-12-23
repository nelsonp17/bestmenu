<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redis;
use Symfony\Component\HttpFoundation\Response;

class VerifyOTPEmail
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $email = $request->input("email");
        $code = $request->input("otp");
        $key = $request->input("key", "otp:email:".$code);

        if (!$email || !$code || !$key) {
            return response()->json(['message' => 'Not result'], 422); // // 422 Unprocessable Entity
        }
        if (empty($code) || strlen($code) !== 6 || !ctype_digit($code)) {
            return response()->json(['message' => 'El código es inválido o no fue proporcionado.'], 422); // 422 Unprocessable Entity
        }
        $dataJson = Redis::get($key);
        if ($dataJson) {
            $data = json_decode($dataJson, true);
            if($code == $data['code']){
                return $next($request);
            }
        }

        return response()->json(['message' => 'Código no válido o vencido'], 422); // // 422 Unprocessable Entity
    }
}
