@extends('templates.app')

@push('styles')
    <style>
        .custom-file-upload {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border: 1px solid #cfcfcf;
            border-radius: 4px;
            padding: 0.75rem 1rem;
            cursor: pointer;
            color: #646c74 !important;
            font-size: 0.95rem;
        }

        .custom-file-upload span {
            color: #6c757d;
        }

        .custom-file-upload button {
            background-color: #fff;
            border: 1px solid #cfcfcf;
            border-radius: 4px;
            padding: 6px 12px;
            font-size: 0.9rem;
            color: #6c757d;
            display: flex;
            align-items: center;
            gap: 6px;
            cursor: pointer;
        }

        .custom-file-upload button:hover {
            background-color: #e9ecef;
        }

        .custom-file-upload input[type="file"] {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            cursor: pointer;
        }
    </style>
@endpush

@section('content')
    <section>
        <div class="p-5 text-center bg-image img-fluid"
            style="background-image: url('{{ asset('images/background-img.png') }}'); height: 40rem; background-size: cover; background-position: center;">
            <div class="mask" style="background-color: rgba(36, 36, 36, 0.8)">
                <div class="d-flex justify-content-center align-items-center h-100">
                    <div class="text-white" style="margin-bottom: 12rem">
                        <h1 class="mb-4 fw-medium">Layanan pengaduan dan aspirasi masyarakat online</h1>
                        <h4 class="fw-light">Sampaikan laporan Anda langsung kepada instansi pemerintah berwenang</h4>
                    </div>
                </div>
            </div>
        </div>
        <form action="{{ route('citizen.complaints.store') }}" method="post"
            class="container mx-auto border border-secondary shadow p-3 d-flex flex-column gap-4 position-relative bg-white" style="top: -12rem"
            enctype="multipart/form-data">
            @csrf
            <h5 class="fw-semibold p-4 text-white text-center" style="background-color: #009473">
                Sampaikan Laporan Disini
            </h5>
            <select name="category_id" id="category_id" class="form-select p-3 border text-secondary"
                style="color: #646c74 !important; border-color: #646c74 !important;">
                <option value="" disabled hidden selected>
                    Masukan Kategori Laporan Anda
                </option>
                @foreach ($category as $item)
                    <option value="{{ $item['id'] }}" class="p-4" style="color: #646c74 !important;">
                        {{ $item['category_name'] }}
                    </option>
                @endforeach
            </select>
            @error('category_id')
                <small class="text-danger">{{ $message }}</small>
            @enderror
            <input class="p-3 border" style="border-color: #646c74 !important;" type="text" name="title"
                id="title" placeholder="Masukan Judul Laporan Anda">
            @error('title')
                <small class="text-danger">{{ $message }}</small>
            @enderror
            <textarea name="description" id="description" class="p-3" style="border-color:  #646c74 !important;" cols="30"
                rows="10" placeholder="Masukan Isi Laporan Anda"></textarea>
            @error('description')
                <small class="text-danger">{{ $message }}</small>
            @enderror
            <div class="custom-file-upload">
                <span id="file-label">Masukan Foto (Opsional)</span>
                <button type="button">
                    <i class="ti ti-upload"></i> Tambah Foto
                </button>
                <input type="file" name="photo" id="photo"
                    onchange="document.getElementById('file-label').innerText = this.files.length ? this.files[0].name : 'Masukan Foto (Opsional)'">
            </div>
            @error('photo')
                <small class="text-danger">{{ $message }}</small>
            @enderror
            <button type="submit" class="btn text-white p-3" style="background-color: #009473">Kirim</button>
        </form>
    </section>
@endsection
