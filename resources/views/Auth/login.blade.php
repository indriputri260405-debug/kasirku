<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kasirku - Login</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Nunito:wght@400;600;700&display=swap');

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #1a0a08;
            font-family: 'Nunito', sans-serif;
        }

        .card {
            display: flex;
            width: 860px;
            min-height: 480px;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 30px 80px rgba(0,0,0,0.6);
            animation: fadeIn 0.6s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* LEFT PANEL */
        .left-panel {
            flex: 1;
            background: #fff;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 48px 40px;
            clip-path: polygon(0 0, 85% 0, 100% 100%, 0 100%);
        }

        .logo-icon { width: 90px; height: 90px; margin-bottom: 16px; }

        .brand-name {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            color: #5c1e0e;
            font-weight: 700;
        }

        .brand-sub {
            font-size: 0.8rem;
            font-weight: 700;
            color: #333;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-top: 4px;
        }

        /* RIGHT PANEL */
        .right-panel {
            flex: 1.1;
            background: #5c1a0e;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 48px 50px;
        }

        .form-group { margin-bottom: 22px; }

        .form-group label {
            display: block;
            color: #fff;
            font-weight: 700;
            font-size: 1rem;
            margin-bottom: 8px;
        }

        .form-group input {
            width: 100%;
            padding: 14px 18px;
            border-radius: 10px;
            border: 2px solid transparent;
            font-size: 0.95rem;
            font-family: 'Nunito', sans-serif;
            background: #fff;
            color: #333;
            outline: none;
            transition: border-color 0.2s;
        }

        .form-group input:focus { border-color: #4a90d9; }
        .form-group input.is-invalid { border-color: #e74c3c; }

        .invalid-feedback {
            color: #ffaaaa;
            font-size: 0.8rem;
            margin-top: 5px;
            display: block;
        }

        .remember-row {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 28px;
        }

        .remember-row input[type="checkbox"] {
            width: 18px; height: 18px;
            cursor: pointer;
            accent-color: #4a90d9;
        }

        .remember-row label { color: #fff; font-size: 0.95rem; cursor: pointer; }

        .btn-login {
            width: 100%;
            padding: 15px;
            background: #4a90d9;
            color: #fff;
            font-family: 'Nunito', sans-serif;
            font-size: 1rem;
            font-weight: 700;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            letter-spacing: 1px;
            transition: background 0.2s, transform 0.1s;
        }

        .btn-login:hover { background: #357abd; transform: translateY(-1px); }
        .btn-login:active { transform: translateY(0); }

        .alert-error {
            background: rgba(231,76,60,0.2);
            border: 1px solid #e74c3c;
            color: #ffcccc;
            padding: 12px 16px;
            border-radius: 8px;
            font-size: 0.88rem;
            margin-bottom: 20px;
        }

        @media (max-width: 640px) {
            .card { flex-direction: column; width: 95%; }
            .left-panel { clip-path: none; padding: 30px; }
            .right-panel { padding: 30px 24px; }
        }
    </style>
</head>
<body>

<div class="card">
    <!-- KIRI: Logo -->
    <div class="left-panel">
        <svg class="logo-icon" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
            <ellipse cx="38" cy="62" rx="22" ry="28" fill="#7B3F2A" transform="rotate(-20,38,62)"/>
            <path d="M28 55 Q38 75 48 55" stroke="#fff" stroke-width="2.5" fill="none" stroke-linecap="round"/>
            <ellipse cx="62" cy="42" rx="18" ry="24" fill="#5C1E0E" transform="rotate(15,62,42)"/>
            <path d="M53 36 Q62 54 71 36" stroke="#fff" stroke-width="2.2" fill="none" stroke-linecap="round"/>
        </svg>
        <div class="brand-name">Kasirku</div>
        <div class="brand-sub">Point Of Sales Application</div>
    </div>

    <!-- KANAN: Form Login -->
    <div class="right-panel">

        {{-- Tampilkan error jika login gagal --}}
        @if($errors->any())
            <div class="alert-error">
                @foreach($errors->all() as $error)
                    <div>• {{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="form-group">
                <label for="username">Username</label>
                <input
                    type="text"
                    id="username"
                    name="username"
                    placeholder="Enter your username"
                    value="{{ old('username') }}"
                    class="{{ $errors->has('username') ? 'is-invalid' : '' }}"
                    autofocus
                >
                @error('username')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Enter your password"
                    class="{{ $errors->has('password') ? 'is-invalid' : '' }}"
                >
                @error('password')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="remember-row">
                <input type="checkbox" id="remember" name="remember" {{ old('remember') ? 'checked' : '' }}>
                <label for="remember">Remember me</label>
            </div>

            <button type="submit" class="btn-login">Login</button>
        </form>

    </div>
</div>

</body>
</html>
