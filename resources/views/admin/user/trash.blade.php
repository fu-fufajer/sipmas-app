@extends('templates.app')

@section('admin')
    <div class="mt-4 mx-3">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="my-4">Data Sampah Laporan</h5>
            <div class="d-flex justify-content-end">
                <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </div>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th class="text-center">#</th>
                    <th class="text-center">Nama</th>
                    <th class="text-center">Email</th>
                    <th class="text-center">Role</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            @foreach ($userTrash as $key => $user)
                <tbody>
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>{{ $user['name'] }}</td>
                        <td>{{ $user['email'] }}</td>
                        <td>
                            @if ($user['role'] == 'admin')
                                <span class="badge bg-primary">{{ $user['role'] }}</span>
                            @elseif ($user['role'] == 'officer')
                                <span class="badge bg-success">{{ $user['role'] }}</span>
                            @else
                                <span class="badge bg-secondary">{{ $user['role'] }}</span>
                            @endif
                        </td>
                        <td class="d-flex align-items-center">
                            <form action="{{ route('admin.users.restore', $user['id']) }}" method="post">
                                @csrf
                                @method('PATCH')
                                <button class="btn btn-success ms-2" type="submit">Kembalikan</button>
                            </form>
                            <form action="{{ route('admin.users.delete_permanent', $user['id']) }}" method="post">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger ms-2" type="submit">Hapus Permanen</button>
                            </form>
                        </td>
                    </tr>
                </tbody>
            @endforeach
        </table>
    </div>
@endsection
