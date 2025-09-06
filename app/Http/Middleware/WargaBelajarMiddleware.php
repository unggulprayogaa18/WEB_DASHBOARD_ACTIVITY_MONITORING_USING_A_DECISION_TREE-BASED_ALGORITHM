<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class WargaBelajarMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check() && Auth::user()->role == 'warga_belajar') {
            return $next($request);
        }
        return redirect('/login')->with('error', 'Silakan login sebagai Warga Belajar.');
    }
}
