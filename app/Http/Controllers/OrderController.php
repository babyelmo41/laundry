<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Branch $branch): View
    {
        return view('orders.index', compact('branch'));
    }
}
