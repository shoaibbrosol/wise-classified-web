<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class ClearDBProcessesMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
//        Log::info("====================HIT===========================");
        $databaseName = config('database.connections.mysql.database');
        $processes = DB::select("SHOW PROCESSLIST");
        foreach ($processes as $process) {
            if ($process->db === $databaseName && $process->Command === 'Sleep' && $process->Time > 2) {
                DB::statement("KILL {$process->Id}"); // Ensure `Id` is correctly referenced
            }
        }


        return $next($request);
    }
}
