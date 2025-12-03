@extends('templates.app')

@push('styles')
    <style>
        .login-form input::placeholder {
            color: #7D7D7D;
        }
    </style>
@endpush

@section('content')
    <section class="d-flex"
        style="background-image: url('{{ asset('images/background-img.png') }}'); height: 100vh; background-size: cover; background-position: center;">
        <div class="bg-white d-flex flex-column gap-5 align-items-center justify-content-center" style="width: 66%">
            <h1 class="fw-bold fs-1 text-center" style="color: #009473">Buat Akun</h1>
            <form action="{{ route('signup.add') }}" method="post" class="d-flex flex-column gap-4 w-75 login-form">
                @csrf
                <div class="d-flex flex-column gap-4">
                    <div class="input-group rounded-4">
                        <span class="input-group-text border-0 py-4 px-3" style="background-color: rgba(93, 128, 120, 0.1)">
                            <i style="font-size: 24px; color: #7D7D7D" class="ti ti-user-square-rounded"></i>
                        </span>
                        <input type="text" name="name" id="name" class="form-control py-4 border-0"
                            style="background-color: rgba(93, 128, 120, 0.1); box-shadow: none !important; border-color: rgba(93, 128, 120, 0.1); !important;"
                            placeholder="Nama">
                    </div>
                    @error('name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                    <div class="input-group rounded-4">
                        <span class="input-group-text border-0 py-4 px-3" style="background-color: rgba(93, 128, 120, 0.1)">
                            <i style="font-size: 24px; color: #7D7D7D" class="ti ti-mail"></i>
                        </span>
                        <input type="email" name="email" id="email" class="form-control py-4 border-0"
                            style="background-color: rgba(93, 128, 120, 0.1); box-shadow: none !important; border-color: rgba(93, 128, 120, 0.1); !important;"
                            placeholder="Email">
                    </div>
                    @error('email')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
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
                    @error('password')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror

                    <div class="mt-5">
                        <input class="btn text-white fw-semibold fs-6 py-3 input-group rounded-pill" type="submit"
                            style="background-color: #009473;">
                    </div>
                </div>

                <div class="mt-5">
                    <p class="text-center">atau registrasi dengan:</p>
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
        <div class="d-flex flex-column gap-3 align-items-center justify-content-center"
            style="width: 34%; background-color: rgba(36, 36, 36, 0.8);">
            <h4 class="text-white w-75 text-center lh-base">Jika sudah memiliki akun anda bisa masuk disini</h4>
            <a href="{{ route('login') }}" class="btn border border-4 shadow-none py-2 px-5 fs-5 text-white rounded-pill"
                style="text-transform: none !important ;border-color: #009473 !important;">Masuk</a>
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
    </script>
@endpush
