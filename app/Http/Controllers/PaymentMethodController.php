<?php

namespace App\Http\Controllers;

use App\Models\PaymentMethod;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentMethodController extends Controller
{
    public function index(): View
    {
        $this->authorizeMasterData();

        return view('payment-methods.index', ['methods' => PaymentMethod::orderBy('sort_order')->orderBy('name')->paginate(20)]);
    }

    public function create(): View
    {
        $this->authorizeMasterData();

        return view('payment-methods.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorizeMasterData();
        PaymentMethod::create($this->validated($request));

        return to_route('payment-methods.index')->with('success', 'Metode pembayaran dibuat.');
    }

    public function edit(PaymentMethod $paymentMethod): View
    {
        $this->authorizeMasterData();

        return view('payment-methods.edit', ['method' => $paymentMethod]);
    }

    public function update(Request $request, PaymentMethod $paymentMethod): RedirectResponse
    {
        $this->authorizeMasterData();
        $paymentMethod->update($this->validated($request, $paymentMethod));

        return to_route('payment-methods.index')->with('success', 'Metode pembayaran diperbarui.');
    }

    public function destroy(PaymentMethod $paymentMethod): RedirectResponse
    {
        $this->authorizeMasterData();
        $paymentMethod->delete();

        return back()->with('success', 'Metode pembayaran dihapus.');
    }

    private function validated(Request $request, ?PaymentMethod $method = null): array
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:30', 'unique:payment_methods,code,'.($method?->id ?? 'NULL')],
            'name' => ['required', 'string', 'max:80'],
            'type' => ['required', 'in:'.implode(',', PaymentMethod::TYPES)],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }

    private function authorizeMasterData(): void
    {
        abort_unless(in_array(auth()->user()?->role?->name, ['owner', 'admin_cabang'], true), 403);
    }
}
