<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAvatarSelected
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle($request, \Closure $next)
    {
        if (
            auth()->check()) {
                $user = auth()->user();

                if (
                    is_null($user->avatar_id)
                    && !$request->routeIs('profile.avatar*')
                    && !$request->routeIs('logout')
                ) {
                    return redirect()->route('profile.avatar.index');
                }
            }
        return $next($request);
    }
}
