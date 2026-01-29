<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class LogRememberCookie
{
    public function handle(Request $request, Closure $next)
    {
        // Log cookies để debug
        $cookies = $request->cookies->all();
        $rememberCookie = null;
        
        foreach ($cookies as $name => $value) {
            if (str_contains($name, 'remember_web')) {
                $rememberCookie = $name;
                break;
            }
        }
        
        Log::info('Request info', [
            'url' => $request->url(),
            'authenticated' => Auth::check(),
            'remember_cookie_exists' => $rememberCookie !== null,
            'remember_cookie_name' => $rememberCookie,
            'session_id' => $request->session()->getId(),
        ]);
        
        return $next($request);
    }
}
