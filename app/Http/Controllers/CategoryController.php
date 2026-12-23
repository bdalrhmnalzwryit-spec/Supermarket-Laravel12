<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class CategoryController extends Controller
{
    public function index(Request $request): View
    {
        $categories = Category::withCount('products')->when($request->q, fn ($q, $term) => $q->where('name', 'like', "%{$term}%"))->latest()->paginate(12)->withQueryString();
        return view('categories.index', compact('categories'));
    }
    public function create(): View { return view('categories.create'); }
    public function store(Request $request): RedirectResponse
    {
        Category::create($request->validate(['name' => 'required|string|max:120|unique:categories,name', 'description' => 'nullable|string|max:1000']));
        return redirect()->route('categories.index')->with('success', '��� ����� ����� �����.');
    }
    public function edit(Category $category): View { return view('categories.edit', compact('category')); }
    public function update(Request $request, Category $category): RedirectResponse
    {
        $category->update($request->validate(['name' => 'required|string|max:120|unique:categories,name,' . $category->id, 'description' => 'nullable|string|max:1000']));
        return redirect()->route('categories.index')->with('success', '�� ����� ����� �����.');
    }
    public function destroy(Category $category): RedirectResponse
    {
        $category->delete();
        return redirect()->route('categories.index')->with('success', '�� ��� �����. �������� �������� �� ���� ��� ���.');
    }
}
