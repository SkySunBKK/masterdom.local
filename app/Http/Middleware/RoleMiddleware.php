<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles)
    {
        if (!Auth::check()) {
            return redirect()->route('auth');
        }

        $user = Auth::user();

        if ($user->is_blocked) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect()->route('auth')->with('error', 'Ваш аккаунт заблокирован. ' . ($user->block_reason ?? ''));
        }

        if (!$user->role || !in_array($user->role->name, $roles, true)) {
            abort(403, 'У вас нет доступа к этой странице.');
        }

        return $next($request);
    }
}
