<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class CustomerController extends Controller
{
    public function index(Request $request): View
    {
        $customers = Customer::when($request->q, fn ($q, $term) => $q->where('name', 'like', "%{$term}%")->orWhere('phone', 'like', "%{$term}%"))->latest()->paginate(12)->withQueryString();
        return view('customers.index', compact('customers'));
    }
    public function create(): View { return view('customers.create'); }
    public function store(Request $request): RedirectResponse
    {
        Customer::create($request->validate(['name'=>'required|string|max:160','phone'=>'nullable|string|max:40','email'=>'nullable|email|max:160','address'=>'nullable|string|max:500']));
        return redirect()->route('customers.index')->with('success', '��� ����� ������.');
    }
    public function edit(Customer $customer): View { return view('customers.edit', compact('customer')); }
    public function update(Request $request, Customer $customer): RedirectResponse
    {
        $customer->update($request->validate(['name'=>'required|string|max:160','phone'=>'nullable|string|max:40','email'=>'nullable|email|max:160','address'=>'nullable|string|max:500']));
        return redirect()->route('customers.index')->with('success', '�� ����� ������ ������.');
    }
    public function destroy(Customer $customer): RedirectResponse
    {
        if ($customer->sales()->exists()) return back()->with('error', '�� ���� ��� ���� ����� ������� ������.');
        $customer->delete(); return back()->with('success', '�� ��� ������.');
    }
}
