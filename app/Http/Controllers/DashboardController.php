<?php

namespace App\Http\Controllers;

use App\Services\BranchContext;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(private readonly BranchContext $branchContext)
    {
    }

    public function index(): View
    {
        return view('dashboard', [
            'activeBranch' => $this->branchContext->branch(),
            'user' => auth()->user(),
        ]);
    }
}
