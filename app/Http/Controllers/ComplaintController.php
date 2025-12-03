<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Complaint;
use App\Models\Response;
use App\Models\User;
use Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class ComplaintController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $category = Category::all();
        $user = User::all();
        $complaint = Complaint::with(['user', 'category'])->get();

        return view('citizen.dashboard', compact('complaint', 'category', 'user'));
    }

    public function response() 
    {
        
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('citizen.dashboard');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required',
            'title' => 'required|min:3|max:255',
            'description' => 'required|min:10',
            'photo' => 'nullable|mimes:jpg,jpeg,png,webp,svg',
        ], [
            'category_id.required' => 'Kategori harus diisi',
            'title.required' => 'Judul harus diisi',
            'title.min' => 'Judul harus diisi minimal 3 karakter',
            'title.max' => 'Judul harus diisi maksimal 255 karakter',
            'description.required' => 'Deskripsi harus diisi',
            'description.min' => 'Deskripsi harus diisi minimal 10 karakter',
            'photo.mimes' => 'Foto harus berupa format yang valid',
        ]);

        $user = Auth::user();

        $path = null;
        if ($request->hasFile('photo')) {
            $gambar = $request->file('photo');
            $namaGambar = Str::random(10).'-image.'.$gambar->getClientOriginalExtension();
            $path = $gambar->storeAs('photo', $namaGambar, 'public');
        }

        $createComplaint = Complaint::create([
            'category_id' => $request->category_id,
            'user_id' => $user->id,
            'title' => $request->title,
            'description' => $request->description,
            'photo' => $path,
            'status' => 'pending',
        ]);

        if ($createComplaint) {
            return redirect()->route('citizen.dashboard')->with('success', 'Berhasil mengirim pengaduan');
        } else {
            return redirect()->back()->with('failed', 'Gagal mengirim pengaduan');
        }
    }

    public function edit($id)
    {
        //
    }

    public function status($id)
    {
        $complaint = Complaint::findOrFail($id);

        $complaint->update([
            'officer_id' => Auth::id(),
            'status' => 'in_process',
        ]);

        if ($complaint) {
            return redirect()->route('officer.complaints.index')->with('success', 'Berhasil memproses komplain');
        } else {
            return redirect()->back()->with('failed', 'Gagal memproses komplain');
        }
    }

    public function datatables()
    {
        $complaints = Complaint::with(['category', 'user', 'response'])->whereIn('status', ['in_process', 'pending']);

        return DataTables::of($complaints)
            ->addIndexColumn()
            ->addColumn('user_complaint', function ($item) {
                return $item->user->name;
            })
            ->addColumn('category_name', function ($item) {
                return $item->category->category_name;
            })
            ->addColumn('complaint_photo', function ($item) {
                $url = asset('storage/'.$item->photo);

                return '<img src="'.$url.'" height="90">';
            })
            ->addColumn('status_badge', function ($item) {
                return match ($item->status) {
                    'pending' => '<span class="badge badge-warning">Tertunda</span>',
                    'in_process' => '<span class="badge badge-primary">Dalam Proses</span>',
                    default => '<span class="badge badge-success">Selesai</span>',
                };
            })
            ->addColumn('action', function ($item) {
                $btnDetail = '<button type="button" class="btn btn-secondary" onclick=\'showModal('.json_encode($item).')\'>Detail</button>';
                $btnStatus = '';
                $btnResponse = '';
                if ($item->status == 'pending') {
                    $btnStatus = '
                    <form action="'.route('officer.complaints.status', $item->id).'" method="POST" style="display:inline-block">
                        '.csrf_field().method_field('PATCH').'
                        <button type="submit" class="btn btn-warning">Tanggapi</button>
                    </form>';
                } else {
                    $btnResponse = '<a href="'.route('officer.responses.create', $item->id).'" class="btn btn-primary">Respon</a>';
                }

                return '<div class="d-flex justify-content-center gap-2">'.$btnDetail.$btnStatus.$btnResponse.'</div>';
            })

            ->rawColumns(['complaint_photo', 'user_complaint', 'category_name', 'status_badge', 'action'])
            ->make(true);
    }

    public function complaintIndex()
    {
        $category = Category::all();
        $user = User::all();
        $response = Response::all();
        $complaint = Complaint::with('user', 'category', 'response')->get();

        return view('officer.complaint.index', compact('complaint', 'category', 'user', 'response'));
    }
}
