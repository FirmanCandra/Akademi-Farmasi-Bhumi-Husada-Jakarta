<x-guest-layout>
    <style>
        :root {
            --brand: #041d33;
            --accent: #000000ff;
        }

        /* ===== Background polos (tanpa gradient hitam) ===== */
        .login-bg {
            position: fixed;
            inset: 0;
            z-index: -3;
            background: white;
        }


        /* ===== Kartu login utama ===== */
        .login-card-wrap {
            position: fixed;
            left: 50%;
            top: 50%;
            z-index: 1;
            transform: translate(-50%, -50%);
            width: min(92vw, 560px);
        }

        .glass-card {
            position: relative;
            border-radius: 18px;
            background: #041d33;
            /* warna utama sesuai permintaan */
            box-shadow: 0 24px 70px rgba(0, 0, 0, .35);
            color: #EAF2FF;
            padding: 2.5rem;
        }

        .glass-card h1 {
            color: #fff;
            letter-spacing: .2px;
        }

        /* Label & input */
        .glass-card .form-label {
            color: #EAF2FF;
            font-weight: 600;
        }

        .glass-card .form-control {
            background: rgba(255, 255, 255, .95);
            border: 1px solid rgba(0, 0, 0, .06);
            color: #0b2540;
            padding: 1rem 1.05rem;
            border-radius: 14px;
        }

        .glass-card .form-control:focus {
            outline: 0;
            border-color: #041d33;
            box-shadow: 0 0 0 .25rem rgba(4, 29, 51, 0.25);
        }

        /* Checkbox & link */
        .glass-card a {
            color: #fff;
            text-decoration: none;
            font-weight: 500;
        }

        .glass-card a:hover {
            text-decoration: underline;
        }

        /* Tombol */
        .btn-brand {
            background: #000;
            border: none;
            color: #fff;
            padding: 1rem;
            border-radius: 14px;
            font-weight: 700;
        }

        .btn-brand:hover {
            filter: brightness(1.2);
        }

        .glass-logo {
            height: 42px;
            width: auto;
        }

        /* Eye button */
        .round-left {
            border-right: 0 !important;
            border-radius: 14px 0 0 14px !important;
        }

        .btn-eye {
            background: rgba(255, 255, 255, .95);
            border: 1px solid rgba(0, 0, 0, .06);
            border-left: 0;
            color: #041d33;
            border-radius: 0 14px 14px 0 !important;
            padding: .5rem 1rem;
        }

        .btn-eye svg {
            display: block;
        }
    </style>

    <div class="login-bg"></div>
    <div class="login-panel"></div>

    <div class="login-card-wrap">
        <div class="glass-card">
            <div class="text-center mb-3">
                <img src="{{ asset('assets/img/AKFAR.png') }}" alt="Logo" class="glass-logo mb-2"
                    onerror="this.style.display='none'">
                <div class="small text-white-50 fw-medium">AKADEMI FARMASI BHUMI HUSADA</div>
            </div>

            <h1 class="h5 mb-4">Login</h1>

            @if (session('status'))
            <div class="alert alert-success small">{{ session('status') }}</div>
            @endif
            @if ($errors->any())
            <div class="alert alert-danger small">
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                </ul>
            </div>
            @endif

            <form method="POST" action="{{ route('login') }}" novalidate>
                @csrf
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}"
                        class="form-control form-control-lg" required autofocus
                        autocomplete="username" placeholder="you@example.com">
                </div>

                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <label for="password" class="form-label mb-0">Password</label>
                        @if (Route::has('password.request'))
                        <a class="small" href="{{ route('password.request') }}">Lupa password?</a>
                        @endif
                    </div>

                    <div class="input-group input-group-lg">
                        <input id="password" type="password" name="password"
                            class="form-control round-left"
                            required autocomplete="current-password" placeholder="••••••••">
                        <button class="btn btn-eye" type="button" id="togglePassword">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8" />
                                <circle cx="12" cy="12" r="3" />
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="form-check mb-4">
                    <input class="form-check-input" type="checkbox" id="remember" name="remember">
                    <label class="form-check-label" for="remember">Ingat saya</label>
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-brand btn-lg">SIGN IN</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const input = document.getElementById('password');
        const btn = document.getElementById('togglePassword');

        btn.addEventListener('click', () => {
            input.type = input.type === 'password' ? 'text' : 'password';
        });
    </script>
</x-guest-layout>