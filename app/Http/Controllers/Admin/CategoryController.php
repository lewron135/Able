<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        $categories = Category::withCount('jobListings')->orderBy('name')->paginate(15);

        return view('admin.categories.index', compact('categories'));
    }

    public function create(): View
    {
        return view('admin.categories.form', ['category' => new Category()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $name = $this->validatedName($request);
        Category::create(['name' => $name, 'slug' => Str::slug($name)]);

        return redirect()->route('admin.categories.index')->with('success', 'Kategori ditambahkan.');
    }

    public function edit(Category $category): View
    {
        return view('admin.categories.form', compact('category'));
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $name = $this->validatedName($request, $category);
        $category->update(['name' => $name, 'slug' => Str::slug($name)]);

        return redirect()->route('admin.categories.index')->with('success', 'Kategori diperbarui.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        $count = $category->jobListings()->count();
        $category->delete(); // lowongan terkait menjadi tanpa kategori (nullOnDelete)

        return redirect()->route('admin.categories.index')->with('success', $count
            ? "Kategori dihapus. {$count} lowongan kini tanpa kategori."
            : 'Kategori dihapus.');
    }

    private function validatedName(Request $request, ?Category $category = null): string
    {
        $slug = Str::slug((string) $request->input('name'));
        $request->merge(['slug' => $slug]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'slug' => ['required', Rule::unique('categories', 'slug')->ignore($category?->id)],
        ], [
            'slug.unique' => 'Kategori dengan nama itu sudah ada.',
            'slug.required' => 'Nama kategori harus mengandung huruf atau angka.',
        ], ['name' => 'nama kategori']);

        return trim($data['name']);
    }
}
