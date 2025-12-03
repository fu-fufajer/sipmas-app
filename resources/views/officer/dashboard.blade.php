@extends('templates.app')

@section('officer')
    <h4 class="my-4">Dashboard Petugas</h4>
    <div class="row g-3">
        <div class="col-4">
            <div class="card p-4">
                <h5>Data Status Keluhan</h5>
                <canvas id="chartPie"></canvas>
            </div>
        </div>
        <div class="col-7">
            <div class="card p-4">
                <h5>Data Jumlah Keluhan<h5>
                <canvas id="chartLine"></canvas>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script>
        let labelChartLine = null;
        let dataChartLine = null;
        let dataChartPie = null;

        $(function() {
            $.ajax({
                url: "{{ route('officer.chartPie') }}",
                method: 'GET',
                success: function(response) {
                    dataChartPie = response.data;
                    showChartPie();
                },
                error: function(err) {
                    alert('Gagal mengambil data untuk chart status!');
                }
            })
            $.ajax({
                url: "{{ route('officer.chartLine') }}",
                method: 'GET',
                success: function(response) {
                    labelChartLine = response.labels;
                    dataChartLine = response.data;
                    showChartLine();
                },
                error: function(err) {
                    alert('Gagal mengambil data untuk chart komplain!');
                }
            })
        });

        function showChartPie() {
            const ctx = document.getElementById('chartPie');

            new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: [
                        'Tertunda',
                        'Dalam Proses',
                        'Selesai'
                    ],
                    datasets: [{
                        label: 'Perbandingan Status Keluhan',
                        data: dataChartPie,
                        backgroundColor: [
                            'rgb(255, 99, 132)',
                            'rgb(54, 162, 235)',
                            'rgb(255, 205, 86)'
                        ],
                        hoverOffset: 4
                    }]
                }
            })
        }

        function showChartLine() {
            const ctx2 = document.getElementById('chartLine');

            new Chart(ctx2, {
                type: 'line',
                data: {
                    labels: labelChartLine,
                    datasets: [{
                        label: 'Masukan Bulan ini',
                        data: dataChartLine,
                        fill: false,
                        borderColor: 'rgb(75, 192, 192)',
                        tension: 0.1
                    }]
                }
            });
        }
    </script>
@endpush
