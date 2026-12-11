<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class UserAkses
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (in_array(auth()->user()->role, $roles)) {
            return $next($request);
        }
    
        // Debugging untuk memeriksa role pengguna
        logger('Role pengguna:', ['role' => auth()->user()->role]);
    
        // Redirect berdasarkan role pengguna jika akses tidak diperbolehkan
        switch (auth()->user()->role) {
            case 'admin':
                return redirect('/dashboard/admin');
            case 'kasir':
                return redirect('/dashboard/kasir');
            case 'owner':
                return redirect('/dashboard/owner');
            default:
                return redirect('/');
        }
    }
    
}
