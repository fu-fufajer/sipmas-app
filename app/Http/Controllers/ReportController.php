<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ReportExport;
use Yajra\DataTables\Facades\DataTables;

class ReportController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::all();
        $reports = Report::with('admin')->get();

        return view('admin.report.index', compact('reports', 'users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.report.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'report_title' => 'required|min:3',
            'report_content' => 'required|min:10'
        ], [
            'report_title.required' => 'Judul harus diisi!',
            'report_title.min' => 'Judul harus diisi minimal 3 karakter!',
            'report_content.required' => 'Deskripsi harus diisi!',
            'report_content.min' => 'Deskripsi harus diisi minimal 10 karakter!'
        ]);

        $admin = Auth::user();

        $createReport = Report::updateOrCreate([
            'admin_id' => $admin->id,
        ],[
            'report_title' => $request->report_title,
            'report_content' => $request->report_content,
        ]);

        if ($createReport) {
            return redirect()->route('admin.reports.index')->with('success', 'Berhasil menambahkan data laporan');
        } else {
            return redirect()->back()->with('error', 'Gagal menambahkan data laporan');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Report $report)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Report $report, $id)
    {
        $report = Report::where('id', $id)->with('admin')->first();
        return view('admin.report.edit', compact('report'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Report $report, $id)
    {
        $request->validate([
            'report_title' => 'required|min:3',
            'report_content' => 'required|min:10'
        ], [
            'report_title.required' => 'Judul harus diisi!',
            'report_title.min' => 'Judul harus diisi minimal 3 karakter!',
            'report_content.required' => 'Deskripsi harus diisi!',
            'report_content.min' => 'Deskripsi harus diisi minimal 10 karakter!'
        ]);

        $updateReport = Report::where('id', $id)->update([
            'report_title' => $request->report_title,
            'report_content' => $request->report_content,
        ]);

        if ($updateReport) {
            return redirect()->route('admin.reports.index')->with('success', 'Berhasil mengubah data laporan');
        } else {
            return redirect()->back()->with('error', 'Gagal mengubah data laporan');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Report $report, $id)
    {
        Report::where('id', $id)->delete();
        return redirect()->route('admin.reports.index')->with('success', 'Berhasil menghapus data');
    }
    public function export()
    {
        $fileName = 'data-laporan.xlsx';
        return Excel::download(new ReportExport, $fileName);
    }

    public function trash()
    {
        $reportTrash = Report::with('admin')->onlyTrashed()->get();
        return view('admin.report.trash', compact('reportTrash'));
    }

    public function restore($id)
    {
        $report = Report::onlyTrashed()->findOrFail($id);
        $report->restore();
        return redirect()->route('admin.reports.index')->with('success', 'Berhasil memulihkan data!');
    }

    public function deletePermanent($id)
    {
        $report = Report::onlyTrashed()->findOrFail($id);
        $report->forceDelete();
        return redirect()->back()->with('success', 'Berhasil menghapus data secara permanen!');
    }

    public function datatables()
    {
        $reports = Report::with('admin');
        return DataTables::of($reports)
            ->addIndexColumn()
            ->addColumn('admin_name', function ($item) {
                return $item->admin->name;
            })
            ->addColumn('action', function ($item) {
                $btnDetail = '<button type="button" class="btn btn-secondary" onclick=\'showModal(' . json_encode($item) . ')\'>Detail</button>';
                $btnEdit = '<a href="' . route('admin.reports.edit', $item->id) . '" class="btn btn-primary">Edit</a>';
                $btnDelete = '<form action="' . route('admin.reports.delete', $item->id) . '" method="POST" style="display:inline-block">
                            ' . csrf_field() . method_field('DELETE') . '
                            <button type="submit" class="btn btn-danger">Hapus</button>
                          </form>';

                return '<div class="d-flex justify-content-center align-items-center gap-2">' . $btnDetail . $btnEdit . $btnDelete . '</div>';
            })
            ->rawColumns(['admin_name', 'action'])
            ->make(true);
    }
}
