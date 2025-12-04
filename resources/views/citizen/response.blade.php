@extends('templates.app')

@section('content')
    @foreach ($response as $item)
        @if ($item['complaint']['status'] == 'resolved' && $item['complaint']['user']['id'] == Auth::id())
            <div class="card w-75 mx-auto my-5 p-4">
                <div>
                    <h5>Keluhan Anda</h5>
                    <img class="my-3" src="{{ asset('storage' . '/' . $item['complaint']['photo']) }}" alt="" height="300">
                    <p class="mb-0">Judul Keluhan: {{ $item['complaint']['title'] }}</p>
                    <p class="mb-0">Tanggal Keluhan {{ \Carbon\Carbon::parse($item['complaint']['created_at'])->format('d F, Y') }}</p>
                    <p class="mb-0">Pengeluh: {{ $item['complaint']['user']['name'] }}</p>
                    <p class="mb-0">Kategori: {{ $item['complaint']['category']['category_name'] }}</p>
                    <p class="mb-0">Isi Keluhan: <br>{{ $item['complaint']['description'] }}</p>
                </div>
                <hr>
                <div>
                    <h5>Respon Kami</h5>
                    <p class="mb-0">Penanggap: {{ $item['user']['name'] }}</p>
                    <p class="mb-0">Tanggal Ditanggapi: {{ \Carbon\Carbon::parse($item['response_date'])->format('d F, Y') }}</p>
                    <p class="mb-0">Balasan Kami: <br>{{ $item['response_text'] }}</p>
                </div>
            </div>
        @endif
    @endforeach
@endsection
