@extends('templates.app')

@section('officer')
    <div class="card w-75 mx-auto my-5 p-4">
        <h5 class="text-center my-3">Edit Respon Keluhan</h5>
        <form action="{{ route('officer.responses.update', $response['id']) }}" method="post">
            @csrf
            @method('PUT')
            <input type="hidden" name="complaint_id" value="{{ $response['id'] }}">
            <div class="mb-3">
                <textarea name="response_text" id="response_text" class="p-3 w-100" rows="10"
                    placeholder="Masukan Isi Tanggapan">{{ $response['response_text'] }}</textarea>
                @error('response_text')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <button type="submit" class="btn btn-primary">Perbarui</button>
        </form>
    </div>
@endsection