<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureMasterDataAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        abort_unless(
            in_array($request->user()?->role?->name, ['owner', 'admin_cabang'], true),
            403,
            'Hanya owner atau admin cabang yang boleh mengubah master data.',
        );

        return $next($request);
    }
}
