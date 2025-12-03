@extends('templates.app')

@section('admin')
    @if (Session::get('success'))
        <div id="autoAlert" class="alert alert-success fade show" role="alert">
            {{ Session::get('success') }}
        </div>
    @endif
    <div class="mt-4 mx-3">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-3">Data Pengguna</h5>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.users.trash') }}" class="btn btn-secondary">Data Sampah</a>
                <a href="{{ route('admin.users.export') }}" class="btn btn-secondary">Export (.xlsx)</a>
                <a href="{{ route('admin.users.create') }}" class="btn btn-success">Tambah Data</a>
            </div>
        </div>
        <table class="table my-3 table-bordered align-middle text-center" id="usersTable">
            <thead>
                <tr>
                    <th class="text-center">#</th>
                    <th class="text-center">Nama</th>
                    <th class="text-center">Email</th>
                    <th class="text-center">Role</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>
            </tbody>
        </table>
    </div>
@endsection

@push('script')
    <script>
        $(function() {
            $('#usersTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('admin.users.datatables') }}",
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'name',
                        name: 'name'
                    },
                    {
                        data: 'email',
                        name: 'email'
                    },
                    {
                        data: 'role',
                        name: 'role'
                    },
                    {
                        data: 'action',
                        name: 'action'
                    },
                ],
                language: {
                    search: "Cari:",
                    lengthMenu: "Tampilkan<br> _MENU_ data per halaman",
                    info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                    infoEmpty: "Tidak ada data tersedia",
                    zeroRecords: "Tidak ditemukan data yang sesuai",
                    paginate: {
                        first: "Awal",
                        last: "Akhir",
                        next: "›",
                        previous: "‹"
                    },
                }
            });
        })

        document.addEventListener('DOMContentLoaded', function() {
            // pilih semua alert yang ingin auto-dismiss (di contoh hanya #autoAlert)
            const alerts = document.querySelectorAll('#autoAlert, .auto-dismiss-alert');

            alerts.forEach(function(alert) {
                // jika ada tombol close yang tidak sengaja tersisa, hapus supaya user tidak bisa menutup manual
                alert.querySelectorAll('[data-bs-dismiss="alert"], .btn-close').forEach(btn => btn
                    .remove());

                // auto close setelah 5000ms (5 detik)
                setTimeout(function() {
                    // jika Bootstrap tersedia, gunakan instance untuk mendapatkan animasi bawaan
                    if (typeof bootstrap !== 'undefined' && bootstrap.Alert) {
                        const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
                        bsAlert.close();
                    } else {
                        // fallback: hapus element dengan transisi sederhana
                        alert.classList.remove('show');
                        alert.style.transition = 'opacity 200ms linear';
                        alert.style.opacity = '0';
                        setTimeout(() => alert.remove(), 220);
                    }
                }, 5000);
            });
        });
    </script>
@endpush
