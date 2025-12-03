@extends('templates.app')

@section('officer')
    @if (Session::get('success'))
        <div id="autoAlert" class="alert alert-success fade show" role="alert">
            {{ Session::get('success') }}
        </div>
    @endif
    <div class="mt-4 mx-3">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-3">Data Keluhan</h5>
            <div class="d-flex gap-2">
                <a href="{{ route('officer.responses.export') }}" class="btn btn-success">Export (.xlsx)</a>
            </div>
        </div>
        <table class="table my-3 table-bordered align-middle text-center" id="complaintsTable">
            <thead>
                <tr>
                    <th class="text-center">#</th>
                    <th class="text-center">Gambar</th>
                    <th class="text-center">Nama Pengguna</th>
                    <th class="text-center">Kategori</th>
                    <th class="text-center">Judul</th>
                    <th class="text-center">Status</th>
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
                    <td></td>
                    <td></td>
                </tr>
            </tbody>
        </table>

        <div class="modal fade" id="modalDetail" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Detail Keluhan</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body" id="modalDetailBody">
                        ...
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script>
        function showModal(item) {
            // console.log(item);
            // menghubungkan fungsi pgp asset, digabungkan dengan data yg diambil js (item)
            let image = "{{ asset('storage') }}" + "/" + item.photo;
            // backtip (``) : membuat string yang bisa di enter
            let content = `
                <div class="d-block mx-auto my-2">
                    <img src="${image}" width="120">
                </div>
                <ol>
                    <li>Judul: ${item.title}</li>
                    <li>Pengeluh: ${item.user}</li>
                    <li>Kategori: ${item.category}</li>
                    <li>Status: ${item.status}</li>
                    <li>Deskripsi: ${item.description}</li>
                </ol>
            `;
            // memanggil variabel pada tanda `` pake ${}
            // memanggil element HTML yang akan disimpan konten diatas -> document.querySelector
            // innerHTML -> mengisi konten html
            document.querySelector("#modalDetailBody").innerHTML = content;
            // munculkan modal
            new bootstrap.Modal(document.querySelector("#modalDetail")).show()
        }

        $(function() {
            $('#complaintsTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('officer.complaints.datatables') }}",
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'complaint_photo',
                        name: 'complaint_photo',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'user_complaint',
                        name: 'user_complaint',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'category_name',
                        name: 'category_name',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'title',
                        name: 'title'
                    },
                    {
                        data: 'status_badge',
                        name: 'status_badge'
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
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
                        next: ">",
                        previous: "<"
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
