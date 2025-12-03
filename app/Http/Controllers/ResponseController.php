<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Models\Response;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;

class ResponseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = User::all();
        $response = Response::with('user', 'complaint')->get();

        return view('officer.response.index', compact('response', 'user'));
    }

    public function response()
    {
        $complaint = Complaint::all();
        $user = User::all();
        $response = Response::with(['user', 'complaint'])->get();

        return view('citizen.response', compact('complaint', 'response', 'user'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create($complaint_id)
    {
        $complaint = Complaint::findOrFail($complaint_id);

        return view('officer.response.create', compact('complaint'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'complaint_id' => 'required|exists:complaints,id',
            'response_text' => 'required|min:10',
        ], [
            'response_text.required' => 'Respon wajib diisi',
            'response_text.min' => 'Respon diisi minimal 10 karakter',
        ]);

        $user = Auth::user();

        $response = Response::updateOrCreate([
                'complaint_id' => $request->complaint_id,
            ],[
                'officer_id' => $user->id,
                'response_text' => $request->response_text,
                'response_date' => now(),
            ]
        );

        Complaint::where('id', $request->complaint_id)->update([
            'status' => 'resolved',
        ]);

        if ($response) {
            return redirect()->route('officer.responses.index')->with('success', 'Berhasil membuat data respon');
        } else {
            return redirect()->back()->with('failed', 'Gagal mengirim pengaduan');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Response $response)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $response = Response::find($id);
        return view('officer.response.edit', compact('response'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'complaint_id' => 'required|exists:complaints,id',
            'response_text' => 'required|min:10',
        ], [
            'response_text.required' => 'Respon wajib diisi',
            'response_text.min' => 'Respon diisi minimal 10 karakter',
        ]);

        $user = Auth::user();

        $response = Response::where('id', $id)->update([
                'officer_id' => $user->id,
                'response_text' => $request->response_text,
                'response_date' => now()
            ]
        );

        if ($response) {
            return redirect()->route('officer.responses.index')->with('success', 'Berhasil mengubah data respon');
        } else {
            return redirect()->back()->with('failed', 'Gagal mengubah pengaduan');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $deleteResponse = Response::where('complaint_id', $id)->delete();
        $deleteComplaint = Complaint::where('id', $id)->delete();

        if ($deleteResponse && $deleteComplaint) {
            return redirect()->route('officer.responses.index')->with('success','Berhasil menghapus data respon');
        } else {
            return redirect()->back()->with('failed','Gagal menghapus data respon');
        }
    }

    public function datatables()
    {
        $responses = Response::with(['complaint', 'user'])->whereHas('complaint', function ($query) {
            $query->where('status', 'resolved');
        });

        return DataTables::of($responses)
            ->addIndexColumn()
            ->addColumn('user_complaint', function ($item) {
                return $item->user->name;
            })
            ->addColumn('complaint_title', function ($item) {
                return $item->complaint->title;
            })
            ->addColumn('response_date', function ($item) {
                return \Carbon\Carbon::parse($item->response_date)->format('d M Y');
            })
            ->addColumn('status_badge', function ($item) {
                return match ($item->complaint->status) {
                    'pending' => '<span class="badge badge-warning">Tertunda</span>',
                    'in_process' => '<span class="badge badge-primary">Dalam Proses</span>',
                    default => '<span class="badge badge-success">Selesai</span>',
                };
            })
            ->addColumn('action', function ($item) {
                $btnEdit = '<a href="'.route('officer.responses.edit', $item->id).'" class="btn btn-primary">Edit</a>';
                $btnDelete = '<form action="'.route('officer.responses.delete', $item->complaint_id).'" method="POST" style="display:inline-block"> 
                            '.csrf_field().method_field('DELETE').'
                            <button type="submit" class="btn btn-danger">Hapus</button>
                          </form>';

                return '<div class="d-flex justify-content-center gap-2">'.$btnEdit.$btnDelete.'</div>';
            })

            ->rawColumns(['user_complaint', 'complaint_title', 'status_badge', 'action'])
            ->make(true);
    }
}
