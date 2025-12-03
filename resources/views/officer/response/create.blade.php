@extends('templates.app')

@section('officer')
    <div class="card w-75 mx-auto my-5 p-4">
        <h5 class="text-center my-3">Respon Keluhan</h5>
        <form action="{{ route('officer.responses.store') }}" method="post">
            @csrf
            <input type="hidden" name="complaint_id" value="{{ $complaint->id }}">
            <div class="mb-3">
                <textarea name="response_text" id="response_text" class="p-3 w-100" rows="10"
                    placeholder="Masukan Isi Tanggapan"></textarea>
                @error('response_text')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <button type="submit" class="btn btn-primary">Buat</button>
        </form>
    </div>
@endsection
