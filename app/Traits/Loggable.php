<?php

namespace App\Traits;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Throwable;

trait Loggable
{
    protected function logError(Throwable $th, Request $request)
    {
        $backtrace = debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 2);
        $caller = $backtrace[1];
        $autoContext = $caller['class'] . '::' . $caller['function'];

        $logMessage = [
            "🚨 ERROR CRÍTICO - {$autoContext}",
            "Usuario: " . (Auth::check() ? Auth::user()->name . ' (ID: ' . Auth::id() . ')' : 'No autenticado'),
            "Fecha/Hora: " . now()->format('d/m/Y H:i:s'),
            "IP: " . $request->ip(),
            "URL: " . $request->fullUrl(),
            "Mensaje: " . $th->getMessage(),
            "Archivo: " . $th->getFile() . ':' . $th->getLine(),
        ];

        $requestData = $request->except(['password', 'password_confirmation', '_token', '_method']);
        foreach ($requestData as $key => $value) {
            $logMessage[] = "{$key}: " . (is_array($value) ? json_encode($value) : $value);
        }
        $logMessage[] = $th->getTraceAsString();

        Log::error(implode(PHP_EOL, $logMessage));
    }
}
