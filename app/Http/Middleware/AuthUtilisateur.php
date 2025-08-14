<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AuthUtilisateur
{
    public function handle(Request $request, Closure $next)
    {
        if (!session()->has('utilisateur')) {
            return redirect()->route('login')->with('error', 'Veuillez vous connecter.');
        }

        return $next($request);
    }
}
