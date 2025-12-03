@extends('templates.app')

@section('admin')
    <div class="card w-75 mx-auto my-5 p-4">
        <h5 class="text-center my-3">Ubah Data Kategori</h5>
        <form action="{{ route('admin.categories.update', $category['id']) }}" method="post">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="category_name" class="form-label">Nama Kategori</label>
                <input type="text" class="form-control @error('category_name') is-invalid @enderror" id="category_name"
                    name="category_name" value="{{ $category['category_name'] }}">
                @error('category_name')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <button type="submit" class="btn btn-primary">Perbarui</button>
        </form>
    </div>
@endsection
