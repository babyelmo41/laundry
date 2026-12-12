<?php

namespace App\Http\Middleware;

use App\Models\Branch;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureBranchAccess
{
    /**
     * Ensure the authenticated user can access the branch in the route.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string $parameter = 'branch'): Response
    {
        $user = $request->user();
        $routeBranch = $request->route($parameter);

        $branchId = $routeBranch instanceof Branch
            ? $routeBranch->id
            : (int) $routeBranch;

        abort_unless(
            $user && $user->hasBranchAccess($branchId),
            403,
            'Anda tidak memiliki akses ke cabang tersebut.',
        );

        return $next($request);
    }
}
