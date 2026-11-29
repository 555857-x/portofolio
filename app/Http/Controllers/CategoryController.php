<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

// P13: CRUD kategori untuk admin. Kategori dipakai dropdown /projects DAN card unggulan di Home,
// jadi setiap perubahan menghapus dua key: portfolio.categories dan portfolio.featured.
class CategoryController extends Controller
{
    public function index()
    {
        return view('posts.categories.index', [
            'categories' => Category::withCount('projects')->orderBy('name')->get(),
        ]);
    }

    public function create()
    {
        return view('posts.categories.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->rules(), $this->messages());
        $validated['slug'] = Str::slug($validated['name']);

        Category::create($validated);

        Cache::forget('portfolio.categories');
        Cache::forget('portfolio.featured');

        return redirect()->route('post.categories.index')
            ->with('success', 'Kategori ditambahkan.');
    }

    public function edit(Category $category)
    {
        return view('posts.categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $validated = $request->validate($this->rules($category), $this->messages());
        $validated['slug'] = Str::slug($validated['name']);

        $category->update($validated);

        Cache::forget('portfolio.categories');
        Cache::forget('portfolio.featured');   // card unggulan memuat nama kategori

        return redirect()->route('post.categories.index')
            ->with('success', 'Kategori diperbarui.');
    }

    public function destroy(Category $category)
    {
        // category_id di projects memakai nullOnDelete, project-nya tetap ada tanpa kategori.
        $category->delete();

        Cache::forget('portfolio.categories');
        Cache::forget('portfolio.featured');

        return redirect()->route('post.categories.index')
            ->with('success', 'Kategori dihapus.');
    }

    private function rules(?Category $category = null): array
    {
        return [
            'name' => 'required|max:100|unique:categories,name' . ($category ? ',' . $category->id : ''),
        ];
    }

    private function messages(): array
    {
        return [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.max'      => 'Nama kategori maksimal 100 karakter.',
            'name.unique'   => 'Nama kategori sudah dipakai.',
        ];
    }
}
