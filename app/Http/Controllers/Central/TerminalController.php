<?php

namespace App\Http\Controllers\Central;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Symfony\Component\Process\Process;

class TerminalController extends Controller
{
    public function executePhp(Request $request)
    {
        $command = $request->input('command');
        $process = Process::fromShellCommandline($command);
        $process->run();

        if (!$process->isSuccessful()) {
            return response()->json(['output' => $process->getErrorOutput()], 500);
        }

        return response()->json(['output' => $process->getOutput()]);
    }

    public function executeArtisan(Request $request)
    {
        $command = $request->input('command');
        $artisanCommand = str_replace("php artisan", "", $command);
        try {
            // Ejecutar comandos Artisan directamente usando la fachada Artisan
            Artisan::call($artisanCommand);
            $output = Artisan::output();

            return response()->json(['output' => $output]);
        } catch (\Exception $e) {
            return response()->json(['output' => "Error: " . $e->getMessage()], 500);
        }
    }
}
