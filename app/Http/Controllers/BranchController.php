<?php

namespace App\Http\Controllers;

use App\Services\BranchContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class BranchController extends Controller
{
    public function __construct(private readonly BranchContext $branchContext)
    {
    }

    public function switch(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'branch_id' => ['required', 'integer', 'exists:branches,id'],
        ]);

        $branchId = (int) $data['branch_id'];

        abort_unless(
            $this->branchContext->userCanAccess($branchId),
            403,
            'Anda tidak memiliki akses ke cabang tersebut.',
        );

        session(['active_branch_id' => $branchId]);

        return back()->with('success', 'Cabang aktif diperbarui.');
    }
}
