@extends('templates.app')

@push('styles')
@endpush

@section('content')
    <div class="p-5 text-center bg-image img-fluid"
        style="background-image: url('{{ asset('images/background-img.png') }}'); height: 100vh; background-size: cover; background-position: center;">
        <div class="mask" style="background-color: rgba(36, 36, 36, 0.8)">
            <div class="d-flex justify-content-center align-items-center h-100">
                <div class="text-white">
                    <h1 class="mb-3 fw-bold" style="font-size: 3rem !important">Suara Anda, Perubahan Kami</h1>
                    <h4 class="mb-3 fw-medium">Layanan pengaduan online untuk masyarakat, cepat, mudah, dan transparan.</h4>
                </div>
            </div>
        </div>
    </div>
@endsection
