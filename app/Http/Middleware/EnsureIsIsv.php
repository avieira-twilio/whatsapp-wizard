<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureIsIsv
{
    public function handle(Request $request, Closure $next): Response
    {
        // Support admin impersonation: admin can view any ISV's area
        $impersonatingId = session('impersonating_user_id');

        if ($impersonatingId) {
            $impersonated = User::find($impersonatingId);
            if ($impersonated && $impersonated->isIsv()) {
                $request->merge(['_impersonated_user' => $impersonated]);
                return $next($request);
            }
        }

        if (! $request->user() || (! $request->user()->isIsv() && ! $request->user()->isAdmin())) {
            abort(403, 'Unauthorized.');
        }

        return $next($request);
    }
}
