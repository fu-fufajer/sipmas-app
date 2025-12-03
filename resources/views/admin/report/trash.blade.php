@extends('templates.app')

@section('admin')
    <div class="mt-4 mx-3">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="my-4">Data Sampah Laporan</h5>
            <div class="d-flex justify-content-end">
                <a href="{{ route('admin.reports.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </div>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th class="text-center">#</th>
                    <th class="text-center">Nama Admin</th>
                    <th class="text-center">Judul</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            @foreach ($reportTrash as $key => $report)
                <tbody>
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>{{ $report['admin']['name'] }}</td>
                        <td>{{ $report['report_title'] }}</td>
                        <td class="d-flex align-items-center">
                            <form action="{{ route('admin.reports.restore', $report['id']) }}" method="post">
                                @csrf
                                @method('PATCH')
                                <button class="btn btn-success ms-2" type="submit">Kembalikan</button>
                            </form>
                            <form action="{{ route('admin.reports.delete_permanent', $report['id']) }}" method="post">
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
