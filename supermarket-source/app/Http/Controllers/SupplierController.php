<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class SupplierController extends Controller
{
    public function index(Request $request): View
    {
        $suppliers = Supplier::when($request->q, fn ($q, $term) => $q->where('name', 'like', "%{$term}%")->orWhere('phone', 'like', "%{$term}%"))->latest()->paginate(12)->withQueryString();
        return view('suppliers.index', compact('suppliers'));
    }
    public function create(): View { return view('suppliers.create'); }
    public function store(Request $request): RedirectResponse
    {
        Supplier::create($request->validate(['name'=>'required|string|max:160','phone'=>'nullable|string|max:40','email'=>'nullable|email|max:160','address'=>'nullable|string|max:500','notes'=>'nullable|string|max:1000']));
        return redirect()->route('suppliers.index')->with('success', '��� ����� ������.');
    }
    public function edit(Supplier $supplier): View { return view('suppliers.edit', compact('supplier')); }
    public function update(Request $request, Supplier $supplier): RedirectResponse
    {
        $supplier->update($request->validate(['name'=>'required|string|max:160','phone'=>'nullable|string|max:40','email'=>'nullable|email|max:160','address'=>'nullable|string|max:500','notes'=>'nullable|string|max:1000']));
        return redirect()->route('suppliers.index')->with('success', '�� ����� ������ ������.');
    }
    public function destroy(Supplier $supplier): RedirectResponse
    {
        if ($supplier->purchases()->exists()) return back()->with('error', '�� ���� ��� ���� ����� ������� �������.');
        $supplier->delete(); return back()->with('success', '�� ��� ������.');
    }
}
