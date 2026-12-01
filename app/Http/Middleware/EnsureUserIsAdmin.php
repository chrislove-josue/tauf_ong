<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::check()) {
            return redirect()->route('admin.login');
        }

        if (! Auth::user()->is_active) {
            Auth::logout();

            return redirect()->route('admin.login')->withErrors([
                'email' => 'Votre compte a été désactivé.',
            ]);
        }

        if (! Auth::user()->canManageContent()) {
            Auth::logout();

            return redirect()->route('admin.login')->withErrors([
                'email' => "Votre rôle ne vous permet pas d'accéder à l'administration.",
            ]);
        }

        return $next($request);
    }
}
