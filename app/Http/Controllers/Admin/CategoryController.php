<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CategoryRequest;
use App\Models\Category;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(Request $request): View
    {
        $categories = Category::withCount('complaints')
            ->when($request->filled('search'), fn ($q) => $q->where('nama', 'like', '%'.$request->string('search').'%'))
            ->orderBy('urutan')
            ->orderBy('nama')
            ->get();

        return view('admin.categories.index', [
            'categories' => $categories,
            'totalPengaduan' => $categories->sum('complaints_count'),
        ]);
    }

    public function store(CategoryRequest $request): RedirectResponse
    {
        $category = Category::create($request->validated());

        ActivityLogger::record('Tambah kategori', "Kategori \"{$category->nama}\" ditambahkan.", $category);

        return back()->with('success', "Kategori \"{$category->nama}\" berhasil ditambahkan.");
    }

    public function update(CategoryRequest $request, Category $category): RedirectResponse
    {
        $category->update($request->validated());

        ActivityLogger::record('Ubah kategori', "Kategori \"{$category->nama}\" diperbarui.", $category);

        return back()->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        if ($category->complaints()->exists()) {
            return back()->with('error', 'Kategori tidak dapat dihapus karena sudah memiliki pengaduan. Nonaktifkan kategori ini saja.');
        }

        $nama = $category->nama;
        $category->delete();

        ActivityLogger::record('Hapus kategori', "Kategori \"{$nama}\" dihapus.");

        return back()->with('success', "Kategori \"{$nama}\" berhasil dihapus.");
    }
}
