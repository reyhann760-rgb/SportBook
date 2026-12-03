<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public const ICONS = ['badminton', 'futsal', 'basketball', 'tenis', 'voli', 'tenis-meja', 'other'];

    public function index()
    {
        return view('admin.categories', [
            'categories' => Category::withCount('courts')->orderBy('id')->get(),
            'icons' => self::ICONS,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:60', 'unique:categories,name'],
            'icon' => ['required', Rule::in(self::ICONS)],
        ], [], ['name' => 'nama kategori']);

        Category::create($data + ['slug' => Str::slug($data['name'])]);

        return back()->with('success', 'Kategori ditambahkan.');
    }

    public function update(Request $request, Category $category)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:60', Rule::unique('categories', 'name')->ignore($category->id)],
            'icon' => ['required', Rule::in(self::ICONS)],
        ], [], ['name' => 'nama kategori']);

        $category->update($data + ['slug' => Str::slug($data['name'])]);

        return back()->with('success', 'Kategori diperbarui.');
    }

    public function destroy(Category $category)
    {
        if ($category->courts()->exists()) {
            return back()->with('error', 'Kategori masih digunakan oleh lapangan dan tidak dapat dihapus.');
        }
        $category->delete();

        return back()->with('success', 'Kategori dihapus.');
    }
}
