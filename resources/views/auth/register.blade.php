<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - TaskMate</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 25px 20px;
            background: #f1f5f9;
        }

        .register-container {
            width: 100%;
            max-width: 420px;
            background: white;
            padding: 35px;
            border-radius: 18px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        }

        .logo {
            text-align: center;
            color: #4f46e5;
            font-size: 30px;
            font-weight: 700;
            letter-spacing: 1px;
            margin: 0 auto 18px;
        }

        .heading {
            text-align: center;
            margin-bottom: 25px;
        }

        .heading h2 {
            color: #1e293b;
            font-size: 24px;
            margin-bottom: 7px;
        }

        .heading p {
            color: #64748b;
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            margin-bottom: 7px;
            color: #334155;
            font-size: 14px;
            font-weight: 600;
        }

        .form-group input {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 9px;
            outline: none;
            font-size: 14px;
            transition: 0.3s;
        }

        .form-group input:focus {
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
        }

        .password-wrapper {
            position: relative;
        }

        .password-wrapper input {
            padding-right: 45px;
        }

        .toggle-password {
            position: absolute;
            right: 13px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #64748b;
            display: flex;
            align-items: center;
        }

        .toggle-password svg {
            width: 20px;
            height: 20px;
        }

        .form-info {
            color: #64748b;
            font-size: 12px;
            margin-top: 6px;
        }

        .error-message {
            background: #fef2f2;
            color: #dc2626;
            padding: 12px;
            border-radius: 9px;
            font-size: 13px;
            margin-bottom: 18px;
        }

        .btn-register {
            width: 100%;
            padding: 13px;
            border: none;
            border-radius: 9px;
            background: #4f46e5;
            color: white;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-register:hover {
            background: #4338ca;
            transform: translateY(-1px);
        }

        .login-link {
            text-align: center;
            margin-top: 22px;
            color: #64748b;
            font-size: 14px;
        }

        .login-link a {
            color: #4f46e5;
            text-decoration: none;
            font-weight: 600;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        .footer {
            text-align: center;
            margin-top: 23px;
            color: #94a3b8;
            font-size: 12px;
        }

        @media (max-width: 480px) {
            .register-container {
                padding: 30px 23px;
            }
        }
    </style>
</head>

<body>

    <div class="register-container">

        <div class="logo">TaskMate</div>

        <div class="heading">
            <p>Daftar untuk mulai mengatur tugas kuliahmu.</p>
        </div>

        @if ($errors->any())
            <div class="error-message">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('register.store') }}" method="POST">
            @csrf

            <!-- NAMA PENGGUNA -->
            <div class="form-group">
                <label for="nama_pengguna">Nama Pengguna</label>
                <input
                    type="text"
                    id="nama_pengguna"
                    name="nama_pengguna"
                    placeholder="Masukkan nama lengkap"
                    value="{{ old('nama_pengguna') }}"
                    required
                >
            </div>

            <!-- EMAIL -->
            <div class="form-group">
                <label for="email">Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Masukkan email"
                    value="{{ old('email') }}"
                    required
                >
            </div>

            <!-- PIN PEMULIHAN -->
            <div class="form-group">
                <label for="recovery_pin">PIN Pemulihan</label>

                <div class="password-wrapper">
                    <input
                        type="password"
                        id="recovery_pin"
                        name="recovery_pin"
                        placeholder="Masukkan PIN 6 digit"
                        maxlength="6"
                        inputmode="numeric"
                        pattern="[0-9]{6}"
                        autocomplete="off"
                        required
                    >

                    <span class="toggle-password"
                          onclick="togglePassword('recovery_pin', 'eye3')">
                        <svg id="eye3" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2"
                             stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 3l18 18"/>
                            <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/>
                            <path d="M9.9 5.2A10.8 10.8 0 0 1 12 5c5 0 9 7 9 7a15 15 0 0 1-3 3.8"/>
                            <path d="M6.2 6.2C4.2 7.5 3 12 3 12s4 7 9 7a9.8 9.8 0 0 0 3.5-.7"/>
                        </svg>
                    </span>
                </div>

                <p class="form-info">
                    Buat PIN sebanyak 6 digit untuk pemulihan akun.
                </p>
            </div>

            <!-- KONFIRMASI PIN -->
            <div class="form-group">
                <label for="recovery_pin_confirmation">
                    Konfirmasi PIN Pemulihan
                </label>

                <div class="password-wrapper">
                    <input
                        type="password"
                        id="recovery_pin_confirmation"
                        name="recovery_pin_confirmation"
                        placeholder="Ulangi PIN pemulihan"
                        maxlength="6"
                        inputmode="numeric"
                        pattern="[0-9]{6}"
                        autocomplete="off"
                        required
                    >

                    <span class="toggle-password"
                          onclick="togglePassword('recovery_pin_confirmation', 'eye4')">
                        <svg id="eye4" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2"
                             stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 3l18 18"/>
                            <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/>
                            <path d="M9.9 5.2A10.8 10.8 0 0 1 12 5c5 0 9 7 9 7a15 15 0 0 1-3 3.8"/>
                            <path d="M6.2 6.2C4.2 7.5 3 12 3 12s4 7 9 7a9.8 9.8 0 0 0 3.5-.7"/>
                        </svg>
                    </span>
                </div>
            </div>

            <!-- PASSWORD -->
            <div class="form-group">
                <label for="password">Password</label>

                <div class="password-wrapper">
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Minimal 8 karakter"
                        autocomplete="new-password"
                        required
                    >

                    <span class="toggle-password"
                          onclick="togglePassword('password', 'eye1')">
                        <svg id="eye1" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2"
                             stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 3l18 18"/>
                            <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/>
                            <path d="M9.9 5.2A10.8 10.8 0 0 1 12 5c5 0 9 7 9 7a15 15 0 0 1-3 3.8"/>
                            <path d="M6.2 6.2C4.2 7.5 3 12 3 12s4 7 9 7a9.8 9.8 0 0 0 3.5-.7"/>
                        </svg>
                    </span>
                </div>
            </div>

            <!-- KONFIRMASI PASSWORD -->
            <div class="form-group">
                <label for="password_confirmation">
                    Konfirmasi Password
                </label>

                <div class="password-wrapper">
                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        placeholder="Ulangi password"
                        autocomplete="new-password"
                        required
                    >

                    <span class="toggle-password"
                          onclick="togglePassword('password_confirmation', 'eye2')">
                        <svg id="eye2" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2"
                             stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 3l18 18"/>
                            <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/>
                            <path d="M9.9 5.2A10.8 10.8 0 0 1 12 5c5 0 9 7 9 7a15 15 0 0 1-3 3.8"/>
                            <path d="M6.2 6.2C4.2 7.5 3 12 3 12s4 7 9 7a9.8 9.8 0 0 0 3.5-.7"/>
                        </svg>
                    </span>
                </div>
            </div>

            <button type="submit" class="btn-register">
                Daftar Sekarang
            </button>

        </form>

        <div class="login-link">
            Sudah punya akun?
            <a href="{{ route('login') }}">Login di sini</a>
        </div>

        <div class="footer">
            TaskMate &copy; {{ date('Y') }}
        </div>

    </div>

    <script>
        function togglePassword(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);

            if (input.type === 'password') {
                input.type = 'text';

                icon.innerHTML = `
                    <path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7-10-7-10-7z"/>
                    <circle cx="12" cy="12" r="3"/>
                `;
            } else {
                input.type = 'password';

                icon.innerHTML = `
                    <path d="M3 3l18 18"/>
                    <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/>
                    <path d="M9.9 5.2A10.8 10.8 0 0 1 12 5c5 0 9 7 9 7a15 15 0 0 1-3 3.8"/>
                    <path d="M6.2 6.2C4.2 7.5 3 12 3 12s4 7 9 7a9.8 9.8 0 0 0 3.5-.7"/>
                `;
            }
        }
    </script>

</body>
</html>