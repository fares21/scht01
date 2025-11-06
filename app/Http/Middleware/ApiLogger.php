<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\DB;

class ApiLogger
{
    public function handle($request, Closure $next)
    {
        $resp = $next($request);

        try {
            DB::table('api_logs')->insert([
                'method' => $request->method(),
                'path' => $request->path(),
                'status_code' => $resp->getStatusCode(),
                'ip' => $request->ip(),
                'user_id' => auth()->id(),
                'meta_json' => json_encode([
                    'query' => $request->query(),
                    'time' => microtime(true)
                ]),
                'created_at' => now()
            ]);
        } catch (\Throwable $e) {
            // تجاهل أخطاء التسجيل حتى لا تؤثر على الاستجابة
        }

        return $resp;
    }
}
