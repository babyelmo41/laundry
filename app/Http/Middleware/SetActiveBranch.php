<?php

namespace App\Http\Middleware;

use App\Models\Branch;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetActiveBranch
{
    /**
     * Set and validate the active branch for authenticated requests.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        if (! $user->is_active) {
            auth()->logout();

            return redirect()->route('login')
                ->withErrors(['email' => 'Akun Anda dinonaktifkan.']);
        }

        if ($user->isOwner()) {
            if (! session()->has('active_branch_id')) {
                $branch = Branch::query()
                    ->where('is_active', true)
                    ->orderBy('name')
                    ->first();

                if ($branch) {
                    session(['active_branch_id' => $branch->id]);
                }
            }
        } else {
            $allowedBranchIds = $user->branches()->pluck('branches.id')->all();

            if ($allowedBranchIds === []) {
                abort(403, 'Anda belum ditugaskan ke cabang mana pun.');
            }

            $activeBranchId = session('active_branch_id');

            if (! $activeBranchId || ! in_array((int) $activeBranchId, $allowedBranchIds, true)) {
                $defaultBranch = $user->branches()
                    ->wherePivot('is_default', true)
                    ->first() ?? $user->branches()->first();

                session(['active_branch_id' => $defaultBranch->id]);
            }
        }

        return $next($request);
    }
}
