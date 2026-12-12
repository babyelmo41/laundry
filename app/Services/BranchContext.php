<?php

namespace App\Services;

use App\Models\Branch;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class BranchContext
{
    public function id(): ?int
    {
        $id = session('active_branch_id');

        return $id === null ? null : (int) $id;
    }

    public function branch(): ?Branch
    {
        $id = $this->id();

        return $id ? Branch::find($id) : null;
    }

    public function userCanAccess(int $branchId): bool
    {
        $user = Auth::user();

        return $user?->hasBranchAccess($branchId) ?? false;
    }

    /**
     * Restrict a query with a branch_id column to the authenticated user's branches.
     */
    public function scope(Builder $query): Builder
    {
        $user = Auth::user();

        if (! $user) {
            return $query->whereRaw('1 = 0');
        }

        if ($user->isOwner()) {
            return $query;
        }

        $branchIds = $user->branches()->pluck('branches.id')->all();
        $column = $query->getModel()->getTable().'.branch_id';

        return $query->whereIn($column, $branchIds);
    }
}
