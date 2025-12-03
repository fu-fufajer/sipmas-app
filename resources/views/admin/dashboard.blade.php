@extends('templates.app')

@section('admin')
    <h4 class="my-4">Dashboard Admin</h4>
    <div class="row g-3">
        <div class="col-3">
            <div class="card p-3">
                <i class="ti ti-user-square-rounded text-primary fs-1 bg-primary-subtle p-2 rounded-5"></i>
                <h5 class="mt-2">Jumlah Pengguna</h5>
                <h3>{{ $user }}</h3>
            </div>
        </div>
        <div class="col-3">
            <div class="card p-3">
                <i class="ti ti-report text-success fs-1 bg-success-subtle p-2 rounded-5 d-inline-flex"></i>
                <h5 class="mt-2">Jumlah Laporan</h5>
                <h3>{{ $totalReports }}</h3>
            </div>
        </div>
        <div class="col-3">
            <div class="card p-3">
                <i class="ti ti-category text-warning fs-1 bg-warning-subtle p-2 rounded-5 d-inline-flex"></i>
                <h5 class="mt-2">Jumlah Kategori</h5>
                <h3>{{ $category }}</h3>
            </div>
        </div>
        <div class="col-3">
            <div class="card p-3">
                <i class="ti ti-message text-danger fs-1 bg-danger-subtle p-2 rounded-5 d-inline-flex"></i>
                <h5 class="mt-2">Jumlah Keluhan</h5>
                <h3>{{ $complaint }}</h3>
            </div>
        </div>
    </div>
    <h4 class="my-4">Laporan Terbaru</h4>
    <div class="card p-3 pb-0">
        <div class="d-flex justify-content-between">
            <h6>{{ $latestReport['report_title'] }}</h6>
            <h6>{{ \Carbon\Carbon::parse($latestReport['created_at'])->format('d F, Y') }}</h6>
        </div>
        <p style="white-space: pre-line;">{{ $latestReport['report_content'] }}</p>
    </div>
@endsection
