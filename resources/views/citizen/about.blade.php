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
                        <h1 class="mb-4 fw-medium">Apa itu SIPMas?</h1>
                    </div>
                </div>
            </div>
        </div>
        <div class="container mx-auto d-flex flex-column align-items-center position-relative" style="top: -12rem; bottom; ">
            <img src="{{ asset('images/aspirasi.jpeg') }}" alt="Gambar SIPMas" class="img-fluid w-100">
            <p style="white-space: pre-line;" class="mt-4 mb-5">
                <span class="fw-semibold fs-5">Tentang SIPMas</span>

                SIPMas (Sistem Informasi Pengaduan Masyarakat) adalah sebuah platform digital yang dirancang untuk mempermudah
                masyarakat dalam menyampaikan aspirasi, keluhan, laporan, maupun pengaduan terkait pelayanan publik maupun
                permasalahan yang terjadi di lingkungan sekitar. SIPMas hadir sebagai bentuk komitmen untuk mewujudkan tata
                kelola pemerintahan yang transparan, responsif, akuntabel, dan partisipatif, dengan mengedepankan pemanfaatan
                teknologi informasi.
                Melalui SIPMas, masyarakat tidak lagi perlu datang langsung ke kantor instansi pemerintah untuk menyampaikan
                pengaduan. Semua proses dapat dilakukan secara online, cepat, mudah, dan terpantau. Setiap laporan yang masuk
                akan diterima, diproses, diverifikasi, hingga diberikan tindak lanjut oleh pihak yang berwenang sesuai kategori
                pengaduan. Dengan demikian, SIPMas menjadi jembatan antara masyarakat dan pemerintah untuk menciptakan
                komunikasi dua arah yang lebih efektif.
                Latar Belakang SIPMas
    
                Di era digital, kebutuhan akan sistem yang dapat menyalurkan suara masyarakat secara langsung semakin penting.
                Banyak pengaduan masyarakat yang sebelumnya tidak tersampaikan atau tidak mendapat tindak lanjut karena
                keterbatasan media penyampaian. Oleh karena itu, SIPMas dikembangkan sebagai solusi untuk:
    
                Meningkatkan aksesibilitas – mempermudah masyarakat dalam menyampaikan pengaduan kapan saja dan di mana saja.
                Mewujudkan keterbukaan informasi publik – memastikan laporan masyarakat dapat ditindaklanjuti secara transparan.
                Mendorong akuntabilitas instansi – setiap instansi atau lembaga terkait dapat memproses pengaduan sesuai
                kewenangannya.
                Meningkatkan kualitas pelayanan publik – sebagai bahan evaluasi pemerintah dari aspirasi dan kritik masyarakat.
    
                <span class="fw-semibold fs-5">Tujuan SIPMas</span>
    
                SIPMas dikembangkan dengan beberapa tujuan utama, antara lain:
                Menjadi wadah resmi untuk menampung segala bentuk pengaduan masyarakat.
                Memberikan kemudahan bagi masyarakat dalam menyampaikan laporan secara praktis, cepat, dan aman.
                Menjamin setiap laporan ditindaklanjuti dengan mekanisme yang jelas.
                Membantu instansi terkait dalam mengidentifikasi, menganalisis, dan menyelesaikan masalah di lapangan.
                Meningkatkan kepercayaan masyarakat terhadap pemerintah melalui pelayanan yang lebih baik.
    
                <span class="fw-semibold fs-5">Fitur Utama SIPMas</span>
    
                SIPMas dilengkapi dengan berbagai fitur yang memudahkan pengguna, di antaranya:
                Formulir Pengaduan Online – masyarakat dapat mengisi data laporan dengan detail beserta bukti pendukung (foto,
                video, atau dokumen).
                Tracking Laporan – pelapor dapat memantau status laporan apakah sedang diverifikasi, dalam proses, atau sudah
                selesai ditindaklanjuti.
                Kategori Pengaduan – laporan dapat dikategorikan sesuai bidang, misalnya pelayanan publik, infrastruktur,
                lingkungan, kesehatan, pendidikan, dan lain-lain.
                Notifikasi Otomatis – pelapor akan menerima pemberitahuan terkait perkembangan pengaduannya.
                Dashboard Statistik – menampilkan data dan grafik pengaduan sebagai bahan evaluasi.
                Keamanan Data – menjamin kerahasiaan identitas pelapor agar merasa aman dalam menyampaikan laporan.
    
                <span class="fw-semibold fs-5">Manfaat SIPMas</span>
    
                Keberadaan SIPMas memberikan manfaat bagi berbagai pihak:
                Bagi Masyarakat:
                Lebih mudah menyampaikan laporan dan aspirasi.
                Mendapat kepastian tindak lanjut dari instansi terkait.
                Ikut berpartisipasi dalam perbaikan kualitas pelayanan publik.
                Bagi Pemerintah/Instansi:
                Menjadi sarana monitoring dan evaluasi kinerja pelayanan.
                Membantu dalam mengambil kebijakan berbasis data pengaduan masyarakat.
                Membangun citra positif dengan menunjukkan keterbukaan dan kepedulian.
                Bagi Lingkungan Sosial:
                Menciptakan suasana yang lebih tertib, aman, dan nyaman.
                Mendorong budaya keterbukaan serta partisipasi aktif warga.
    
                <span class="fw-semibold fs-5">Visi dan Misi SIPMas</span>
    
                Visi: Mewujudkan layanan pengaduan masyarakat yang transparan, cepat, akurat, dan terpercaya berbasis teknologi
                informasi untuk meningkatkan kualitas pelayanan publik.
    
                Misi:
                Menyediakan sarana pengaduan yang mudah diakses oleh masyarakat luas.
                Menjamin setiap laporan mendapatkan tindak lanjut yang tepat.
                Membangun sistem pengaduan yang transparan dan akuntabel.
                Meningkatkan kolaborasi antara masyarakat dan pemerintah dalam menyelesaikan permasalahan publik.
                Mengoptimalkan teknologi informasi sebagai media komunikasi efektif antara masyarakat dan pemerintah.
            </p>
        </div>
    </section>
@endsection
