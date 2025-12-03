<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\CategoryExport;
use Yajra\DataTables\Facades\DataTables;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Category::all(); // eloquent
        return view('admin.category.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.category.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'category_name' => 'required|min:3'
        ], [
            'category_name.required' => 'Nama Kategori wajib diisi',
            'category_name.min' => 'Nama wajib diisi minimal 3 karakter',
        ]);

        $createCategory = Category::create([
            'category_name' => $request->category_name,
        ]);

        // redirect / perpindahan halaman
        if ($createCategory) {
            return redirect()->route('admin.categories.index')->with('success', 'Berhasil membuat data kategori');
        } else {
            return redirect()->back()->with('failed', 'Gagal membuat data kategori');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $category = Category::find($id);
        return view('admin.category.edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'category_name' => 'required|min:3'
        ], [
            'category_name.required' => 'Nama Kategori wajib diisi',
            'category_name.min' => 'Nama wajib diisi minimal 3 karakter',
        ]);

        $updateCategory = Category::where('id', $id)->update ([
            'category_name' => $request->category_name,
        ]);

        // redirect / perpindahan halaman
        if ($updateCategory) {
            return redirect()->route('admin.categories.index')->with('success', 'Berhasil mengubah data kategori');
        } else {
            return redirect()->back()->with('failed', 'Gagal mengubah data kategori');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $deleteData = Category::where('id', $id)->delete();
        if ($deleteData) {
            return redirect()->route('admin.categories.index')->with('success','Berhasil menghapus data kategori    ');
        } else {
            return redirect()->back()->with('failed','Gagal menghapus data kategori ');
        }
    }

    public function export()
    {
        $fileName = 'data-kategori.xlsx';
        // proses unduh
        return Excel::download(new CategoryExport, $fileName);
    }

    public function trash()
    {
        $categoryTrash = Category::onlyTrashed()->get();
        return view('admin.category.trash', compact('categoryTrash'));
    }

    public function restore($id)
    {
        $category = Category::onlyTrashed()->find($id);
        $category->restore();
        return redirect()->route('admin.categories.index')->with('success', 'Berhasil memulihkan data!');
    }

    public function deletePermanent($id)
    {
        // menghapus data secara permanen
        $category = Category::onlyTrashed()->find($id);
        $category->forceDelete();
        return redirect()->back()->with('success', 'Berhasil menghapus data secara permanen!');
    }

    public function datatables()
    {
        $categories = Category::query();
        return DataTables::of($categories)
            ->addIndexColumn()
            ->addColumn('action', function ($category) {
                $btnEdit = '<a href="' . route('admin.categories.edit', $category->id) . '" class="btn btn-primary">Edit</a>';
                $btnDelete = '<form action="' . route('admin.categories.delete', $category->id) . '" method="POST" style="display:inline-block">
                            ' . csrf_field() . method_field('DELETE') . '
                            <button type="submit" class="btn btn-danger">Hapus</button>
                          </form>';
                return '<div class="d-flex justify-content-center align-items-center gap-2">' . $btnEdit . $btnDelete . '</div>';
            })
            ->rawColumns(['action'])
            ->make(true);
    }
}
