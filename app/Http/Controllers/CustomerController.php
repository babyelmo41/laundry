<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorizeCustomerAccess();
        $customers = Customer::query()
            ->search($request->input('q'))
            ->when($request->input('type'), fn ($query, $type) => $query->where('type', $type))
            ->orderBy('name')->paginate(20)->withQueryString();

        return view('customers.index', compact('customers'));
    }

    public function create(): View
    {
        $this->authorizeCustomerAccess();

        return view('customers.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorizeCustomerAccess();
        Customer::create($this->validated($request));

        return to_route('customers.index')->with('success', 'Pelanggan ditambahkan.');
    }

    public function edit(Customer $customer): View
    {
        $this->authorizeCustomerAccess();

        return view('customers.edit', compact('customer'));
    }

    public function update(Request $request, Customer $customer): RedirectResponse
    {
        $this->authorizeCustomerAccess();
        $customer->update($this->validated($request, $customer));

        return to_route('customers.index')->with('success', 'Data pelanggan diperbarui.');
    }

    public function destroy(Customer $customer): RedirectResponse
    {
        $this->authorizeCustomerAccess();
        $customer->delete();

        return back()->with('success', 'Pelanggan dihapus.');
    }

    private function authorizeCustomerAccess(): void
    {
        abort_unless(in_array(auth()->user()?->role?->name, ['owner', 'admin_cabang', 'kasir'], true), 403);
    }

    private function validated(Request $request, ?Customer $customer = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'phone' => ['required', 'string', 'max:30', 'unique:customers,phone,'.($customer?->id ?? 'NULL')],
            'email' => ['nullable', 'email', 'max:150'],
            'address' => ['nullable', 'string'],
            'type' => ['required', 'in:'.implode(',', Customer::TYPES)],
            'notes' => ['nullable', 'string'],
        ]);
        $data['is_active'] = $request->boolean('is_active', true);

        return $data;
    }
}
