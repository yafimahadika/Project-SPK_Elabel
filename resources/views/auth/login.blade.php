<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - SPK E-Label</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <style>
        :root {
            --brand: #0b33ff;
            --brand-dark: #0827c7;
            --ink: #111827;
            --muted: #64748b;
            --line: rgba(255, 255, 255, 0.38);
            --field: rgba(255, 255, 255, 0.92);
        }

        * {
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            color: var(--ink);
            display: grid;
            place-items: center;
            padding: 24px;
            background:
                radial-gradient(circle at 18% 16%, rgba(255, 255, 255, 0.82), transparent 24%),
                radial-gradient(circle at 80% 18%, rgba(197, 225, 255, 0.82), transparent 28%),
                radial-gradient(circle at 82% 82%, rgba(11, 51, 255, 0.34), transparent 32%),
                linear-gradient(135deg, #f6fbff 0%, #cfe0ff 34%, #0b33ff 100%);
            overflow-x: hidden;
        }

        body::before {
            content: "";
            position: fixed;
            inset: 0;
            background:
                linear-gradient(120deg, rgba(255, 255, 255, 0.3), transparent 42%),
                radial-gradient(circle at 28% 76%, rgba(255, 255, 255, 0.34), transparent 30%);
            backdrop-filter: blur(12px);
            pointer-events: none;
        }

        .login-card {
            position: relative;
            width: min(100%, 340px);
            padding: 58px 34px 26px;
            border: 1px solid var(--line);
            border-radius: 18px;
            background: rgba(255, 255, 255, 0.3);
            box-shadow: 0 28px 70px rgba(4, 18, 91, 0.22);
            backdrop-filter: blur(22px);
        }

        .logo-wrap {
            position: absolute;
            top: -38px;
            left: 50%;
            width: 76px;
            height: 76px;
            transform: translateX(-50%);
            border-radius: 50%;
            background: var(--brand);
            border: 4px solid rgba(255, 255, 255, 0.58);
            display: grid;
            place-items: center;
            box-shadow: 0 18px 40px rgba(11, 51, 255, 0.28);
            overflow: hidden;
        }

        .logo-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .title {
            margin: 0 0 22px;
            text-align: center;
            color: #ffffff;
            font-size: 28px;
            font-weight: 700;
            text-shadow: 0 2px 12px rgba(4, 18, 91, 0.28);
        }

        .field-group {
            margin-bottom: 15px;
        }

        .input-shell {
            height: 48px;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 14px;
            border-radius: 8px;
            background: var(--field);
            border: 1px solid rgba(255, 255, 255, 0.78);
            box-shadow: inset 0 0 0 1px rgba(11, 51, 255, 0.04);
        }

        .input-shell:focus-within {
            border-color: rgba(11, 51, 255, 0.8);
            box-shadow: 0 0 0 3px rgba(11, 51, 255, 0.16);
        }

        .input-shell svg {
            width: 21px;
            height: 21px;
            color: #7b8494;
            flex: 0 0 auto;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            height: 100%;
            border: 0;
            outline: 0;
            background: transparent;
            color: var(--ink);
            font-size: 14px;
        }

        input::placeholder {
            color: #8a94a6;
        }

        .error-text {
            margin-top: 7px;
            color: #ffffff;
            font-size: 13px;
            line-height: 1.5;
            text-shadow: 0 1px 8px rgba(127, 29, 29, 0.36);
        }

        .submit-button {
            width: 100%;
            height: 48px;
            margin-top: 3px;
            border: 0;
            border-radius: 8px;
            background: linear-gradient(135deg, var(--brand), var(--brand-dark));
            color: #ffffff;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 16px 34px rgba(11, 51, 255, 0.24);
        }

        .submit-button:hover {
            filter: brightness(1.04);
        }

        .form-options {
            display: flex;
            align-items: center;
            justify-content: flex-start;
            gap: 14px;
            margin-top: 14px;
            color: rgba(255, 255, 255, 0.88);
            font-size: 13px;
        }

        .remember {
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .remember input {
            width: 17px;
            height: 17px;
            accent-color: var(--brand);
        }

        .system-note {
            margin: 24px 0 0;
            padding-top: 17px;
            border-top: 1px solid rgba(255, 255, 255, 0.72);
            color: rgba(255, 255, 255, 0.9);
            text-align: center;
            font-size: 13px;
            line-height: 1.6;
        }

        @media (max-width: 520px) {
            body {
                padding: 18px;
            }

            .login-card {
                padding: 58px 24px 26px;
            }

            .title {
                font-size: 26px;
            }
        }
    </style>
</head>
<body>
    <main class="login-card">
        <div class="logo-wrap">
            <img src="{{ asset('logo-elbl.svg') }}" alt="Logo E-Label">
        </div>

        <h1 class="title">Sign In</h1>

        <form method="POST" action="{{ route('login.process') }}">
            @csrf

            <div class="field-group">
                <label class="input-shell" for="username">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                        <circle cx="12" cy="7" r="4"/>
                    </svg>
                    <input
                        id="username"
                        type="text"
                        name="username"
                        value="{{ old('username') }}"
                        placeholder="Username"
                        autocomplete="username"
                        autofocus
                    >
                </label>
                @error('username')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="field-group">
                <label class="input-shell" for="password">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="3" y="11" width="18" height="11" rx="2"/>
                        <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                    </svg>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        placeholder="Password"
                        autocomplete="current-password"
                    >
                </label>
                @error('password')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <button class="submit-button" type="submit">Login</button>

            <div class="form-options">
                <label class="remember">
                    <input type="checkbox" name="remember" value="1">
                    Remember me
                </label>
            </div>
        </form>

        <p class="system-note">
            SPK E-Label untuk pemilihan talent live streaming terbaik.
        </p>
    </main>
</body>
</html>
