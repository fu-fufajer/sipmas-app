@extends('templates.app')

@section('admin')
    <div class="mt-4 mx-3">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="my-4">Data Sampah Kategori</h5>
            <div class="d-flex justify-content-end">
                <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </div>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama Kategori</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            @foreach ($categoryTrash as $key => $category)
                <tbody>
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>{{ $category['category_name'] }}</td>
                        <td class="d-flex align-items-center">
                            <form action="{{ route('admin.categories.restore', $category['id']) }}" method="post">
                                @csrf
                                @method('PATCH')
                                <button class="btn btn-success ms-2" type="submit">Kembalikan</button>
                            </form>
                            <form action="{{ route('admin.categories.delete_permanent', $category['id']) }}" method="post">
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
