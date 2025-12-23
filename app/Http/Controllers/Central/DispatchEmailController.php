<?php

namespace App\Http\Controllers\Central;

use App\Http\Controllers\Controller;
use App\Http\Controllers\SendEmailController;
use App\Services\EmailMicroservice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class DispatchEmailController extends Controller
{
    public function sendOTP(Request $request)
    {
        try{
            if ($request->input("email") == null){
                return response()->json(['error' => 'El email es requerido', 'message' => 'El email es requerido'], 422);
            }
            $controller = new SendEmailController(new EmailMicroservice());
            $subject = $request->input("subject", "Confirme el código de seguridad");
            $request->merge(['subject'=> $subject]);
            $controller->optEmail($request);
            return response()->json(['message' => 'Correo enviado']);
        }catch (\Exception $exception){
            Log::error($exception->getMessage());
            return response()->json(['error' => 'Ah ocurrido un error', 'message' => $exception], 500);
        }
    }
}
