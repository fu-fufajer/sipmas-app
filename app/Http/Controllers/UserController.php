<?php


namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\UserExport;
use Yajra\DataTables\Facades\DataTables;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::all(); // eloquent
        return view('admin.user.index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.user.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            "name" => "required|min:3",
            "email" => "required|email:dns",
            "password" => "required|min:8",
        ], [
            "name.required" => "Nama wajib diisi!",
            "name.min" => "Nama wajib diisi minimal 3 karakter",
            "email.required" => "Email wajib diisi",
            "email.email" => "Email wajib diisi dengan nama yang valid",
            "password.required" => "Password wajib diisi!",
            "password.min" => "Password wajib diisi minimal 8 karakter",
        ]);

        $createUser = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password'=> Hash::make($request->password),
            'role' => 'officer'
        ]);

        // redirect / perpindahan halaman
        if ($createUser) {
            return redirect()->route('admin.users.index')->with('success', 'Berhasil membuat data petugas');
        } else {
            return redirect()->back()->with('failed', 'Gagal membuat data petugas');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(user $user)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $user = User::find($id);
        return view('admin.user.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            "name" => "required|min:3",
            "email" => "required|email:dns",
            "password" => "required|min:8",
        ], [
            "name.required" => "Nama wajib diisi!",
            "name.min" => "Nama wajib diisi minimal 3 karakter",
            "email.required" => "Email wajib diisi",
            "email.email" => "Email wajib diisi dengan nama yang valid",
            "password.required" => "Password wajib diisi!",
            "password.min" => "Password wajib diisi minimal 8 karakter",
        ]);

        $updateUser = User::where('id', $id)->update([
            'name' => $request->name,
            'email' => $request->email,
            'password'=> Hash::make($request->password),
            'role' => 'officer'
        ]);

        // redirect / perpindahan halaman
        if ($updateUser) {
            return redirect()->route('admin.users.index')->with('success', 'Berhasil mengubah data pengguna');
        } else {
            return redirect()->back()->with('failed', 'Gagal mengubah data pengguna');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $deleteUser = User::where('id', $id)->delete();

        if ($deleteUser) {
            return redirect()->route('admin.users.index')->with('success','Berhasil menghapus data pengguna');
        } else {
            return redirect()->back()->with('failed','Gagal menghapus data pengguna');
        }
    }

    public function export()
    {
        $fileName = 'data-pengguna.xlsx';
        // proses unduh
        return Excel::download(new userExport, $fileName);
    }

    public function trash()
    {
        $userTrash = User::onlyTrashed()->get();
        return view('admin.user.trash', compact('userTrash'));
    }

    public function restore($id)
    {
        $user = User::onlyTrashed()->find($id);
        $user->restore();
        return redirect()->route('admin.users.index')->with('success', 'Berhasil memulihkan data!');
    }

    public function deletePermanent($id)
    {
        // menghapus data secara permanen
        $user = User::onlyTrashed()->find($id);
        $user->forceDelete();
        return redirect()->back()->with('success', 'Berhasil menghapus data secara permanen!');
    }

    public function datatables()
    {
        $users = User::query();
        return DataTables::of($users)
            ->addIndexColumn()
            ->addColumn('role', function ($item) {
                if ($item->role == 'admin') {
                    return '<span class="badge bg-primary">' . $item->role . '</span>';
                } elseif ($item->role == 'officer') {
                    return '<span class="badge bg-success">' . $item->role . '</span>';
                } else {
                    return '<span class="badge bg-secondary">' . $item->role . '</span>';
                }
            })
            ->addColumn('action', function ($item) {
                $btnEdit = '<a href="' . route('admin.users.edit', $item->id) . '" class="btn btn-primary">Edit</a>';
                $btnDelete = '<form action="' . route('admin.users.delete', $item->id) . '" method="POST" style="display:inline-block">
                            ' . csrf_field() . method_field('DELETE') . '
                            <button type="submit" class="btn btn-danger">Hapus</button>
                          </form>';
                return '<div class="d-flex justify-content-center align-items-center gap-2">' . $btnEdit . $btnDelete . '</div>';
            })
            ->rawColumns(['role', 'action'])
            ->make(true);
    }
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();
            $user = User::where('email', $googleUser->getEmail())->first();

            if (!$user) {
                $user = User::create([
                    'name' => $googleUser->getName(),
                    'email' => $googleUser->getEmail(),
                    'password' => Hash::make(Str::random(16)), // password acak
                ]);
            }

            Auth::login($user, true);
            if ($user->role === 'admin') {
                return redirect()->route('admin.dashboard')->with('success', 'Berhasil login dengan Google');
            } elseif ($user->role === 'officer') {
                return redirect()->route('officer.dashboard')->with('success', 'Berhasil login dengan Google');
            } else {
                return redirect()->route('dashboard')->with('success', 'Berhasil login dengan Google');
            }
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal daftar dengan google');
        }
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ], [
            'email.required' => 'Email harus diisi',
            'email.email' => 'Format email tidak valid',
            'password.required' => 'Password harus diisi',
        ]);

        $credentials = $request->only('email', 'password');
        $remember = $request->has('remember'); // true kalau user centang "ingatkan saya"

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate(); // keamanan tambahan

            // Arahkan berdasarkan role
            if (Auth::user()->role === 'admin') {
                return redirect()->route('admin.dashboard')->with('success', 'Berhasil login');
            } elseif (Auth::user()->role === 'officer') {
                return redirect()->route('officer.dashboard')->with('success', 'Berhasil login');
            } else {
                return redirect()->route('citizen.dashboard')->with('success', 'Berhasil login');
            }
        } else {
            return back()->with('error', 'Email atau password salah');
        }
    }

    public function signup(Request $request)
    {
        $request->validate([
            "name" => "required|min:3",
            "email" => "required|email:dns",
            "password" => "required|min:8",
        ], [
            "name.required" => "Nama wajib diisi!",
            "name.min" => "Nama wajib diisi minimal 3 karakter",
            "email.required" => "Email wajib diisi",
            "email.email" => "Email wajib diisi dengan nama yang valid",
            "password.required" => "Password wajib diisi!",
            "password.min" => "Password wajib diisi minimal 8 karakter",
        ]);

        $createUser = User::create([
            "name" => $request->name,
            "email" => $request->email,
            "password" => Hash::make($request->password),
            "role" => "citizen"
        ]);

        if ($createUser) {
            return redirect()->route('login')->with('success', 'Silahkan login!');
        } else {
            // back : kembali ke halaman sebelumnya
            return redirect()->back()->with('error', 'Gagal! Silahkan coba lagi!');
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();
        return redirect()->route('home')->with('logout','Berhasil logout! silahkan login kembali untuk akses lengkap');
    }
}
