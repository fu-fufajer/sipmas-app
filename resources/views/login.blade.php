@extends('templates.app')

@push('styles')
    <style>
        .signup-form input::placeholder {
            color: #7D7D7D;
        }
    </style>
@endpush

@section('content')
    <section class="d-flex"
        style="background-image: url('{{ asset('images/background-img.png') }}'); height: 100vh; background-size: cover; background-position: center;">
        <div class="d-flex flex-column gap-3 align-items-center justify-content-center"
            style="width: 34%; background-color: rgba(36, 36, 36, 0.8);">
            <h4 class="text-white w-75 text-center lh-base">Jika belum memiliki akun anda bisa daftar disini</h5>
            <a href="{{ route('signup') }}" class="btn border border-4 shadow-none py-2 px-5 fs-5 text-white rounded-pill"
                style="border-color: #009473 !important; text-transform: none !important">Daftar</a>
        </div>
        <div class="bg-white d-flex flex-column gap-5 align-items-center justify-content-center" style="width: 66%">
            <h1 class="fw-bold fs-1 text-center" style="color: #009473">Masuk ke Akun</h1>
            <form action="{{ route('login.auth') }}" method="post" class="d-flex flex-column gap-4 w-75 signup-form">
                @csrf
                <div class="d-flex flex-column gap-4">
                    <div class="input-group rounded-4">
                        <span class="input-group-text border-0 py-4 px-3" style="background-color: rgba(93, 128, 120, 0.1)">
                            <i style="font-size: 24px; color: #7D7D7D" class="ti ti-mail"></i>
                        </span>
                        <input type="email" name="email" id="email" class="form-control py-4 border-0"
                            style="background-color: rgba(93, 128, 120, 0.1); box-shadow: none !important; border-color: rgba(93, 128, 120, 0.1); !important;"
                            placeholder="Email">
                    </div>
                    <div class="input-group rounded-4">
                        <span class="input-group-text border-0 py-4 px-3" style="background-color: rgba(93, 128, 120, 0.1)">
                            <i style="font-size: 24px; color: #7D7D7D" class="ti ti-lock"></i>
                        </span>

                        <input type="password" name="password" id="password" class="form-control py-4 border-0"
                            style="background-color: rgba(93, 128, 120, 0.1); box-shadow: none !important; border-color: rgba(93, 128, 120, 0.1); !important;"
                            placeholder="Password">

                        <span class="input-group-text border-0 py-4 px-3" id="togglePassword"
                            style="cursor: pointer; background-color: rgba(93, 128, 120, 0.1)">
                            <i style="font-size: 24px; color: #7D7D7D" class="ti ti-eye-off" id="eyeIcon"></i>
                        </span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="d-flex gap-2 align-items-center" id="rememberToggle" style="cursor: pointer;">
                            <i id="rememberIcon" class="ti ti-circle-check" style="font-size: 24px; color: #009473;"></i>
                            <span>Ingatkan saya</span>
                        </div>

                        <div>
                            <a href="#" style="color: #009473">Lupa kata sandi?</a>
                        </div>
                    </div>
                    <input type="checkbox" name="remember" id="remember" hidden>

                    <div class="mt-5">
                        <input class="btn text-white fw-semibold fs-6 py-3 input-group rounded-pill" type="submit"
                            style="background-color: #009473;">
                    </div>
                </div>

                <div class="mt-5">
                    <p class="text-center">atau masuk dengan:</p>
                    <a href="{{ route('google.redirect') }}"
                        class="btn fw-semibold fs-6 py-3 rounded-pill gap-2 d-flex align-items-center justify-content-center"
                        style="background-color: white; text-decoration: none;">
                        <img src="https://www.google.com/images/branding/product/ico/googleg_lodp.ico" alt="Google G Logo"
                            height="20">
                        <span>Google</span>
                    </a>
                </div>

            </form>
        </div>
    </section>
@endsection

@push('script')
    <script>
        const togglePassword = document.querySelector("#togglePassword");
        const password = document.querySelector("#password");
        const eyeIcon = document.querySelector("#eyeIcon");

        togglePassword.addEventListener("click", function() {
            const type = password.getAttribute("type") === "password" ? "text" : "password";
            password.setAttribute("type", type);
            eyeIcon.classList.toggle("ti-eye");
            eyeIcon.classList.toggle("ti-eye-off");
        });

        document.addEventListener('DOMContentLoaded', function() {
            const rememberToggle = document.getElementById('rememberToggle');
            const rememberIcon = document.getElementById('rememberIcon');
            const rememberInput = document.getElementById('remember');

            rememberToggle.addEventListener('click', function() {
                const isChecked = rememberInput.checked;

                if (isChecked) {
                    rememberInput.checked = false;
                    rememberIcon.classList.remove('ti-circle-check-filled');
                    rememberIcon.classList.add('ti-circle-check');
                } else {
                    rememberInput.checked = true;
                    rememberIcon.classList.remove('ti-circle-check');
                    rememberIcon.classList.add('ti-circle-check-filled');
                }
            });
        });
    </script>
@endpush
