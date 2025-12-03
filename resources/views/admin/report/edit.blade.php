@extends('templates.app')

@section('admin')
    <div class="card w-75 mx-auto my-5 p-4">
        <h5 class="text-center my-3">Buat Data Laporan</h5>
        <form action="{{ route('admin.reports.update', $report['id']) }}" method="post">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="report_title" class="form-label">Judul Laporan</label>
                <input type="text"class="form-control @error('report_title') is-invalid
                @enderror"
                    id="report_title" name="report_title" value="{{ $report['report_title'] }}">
                @error('report_title')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <div class="mb-3">
                <label for="report_content" class="form-label">Deksripsi Laporan</label>
                <textarea type="text" class="form-control @error('report_content') is-invalid @enderror" id="report_content"
                    name="report_content" cols="30" rows="10">{{ $report['report_content'] }}</textarea>
                @error('report_content')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <button type="submit" class="btn btn-primary">Buat</button>
        </form>
    </div>
@endsection
