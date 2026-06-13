<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} - SPK E-Label</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <style>
        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: linear-gradient(180deg, #f7f9ff 0%, #eef2ff 100%);
            color: #101828;
        }

        .wrap {
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 24px;
        }

        .card {
            width: min(100%, 720px);
            border: 1px solid #d7dff0;
            border-radius: 8px;
            background: #ffffff;
            padding: 28px;
            box-shadow: 0 16px 38px rgba(16, 24, 40, 0.06);
        }

        h1 {
            margin: 0 0 10px;
            font-size: 26px;
        }

        p {
            margin: 0 0 22px;
            color: #667085;
            line-height: 1.7;
        }

        a {
            min-height: 42px;
            border-radius: 8px;
            background: linear-gradient(135deg, #0b33ff, #0827c7);
            color: #ffffff;
            padding: 0 16px;
            display: inline-flex;
            align-items: center;
            font-weight: 800;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <main class="wrap">
        <section class="card">
            <h1>{{ $title }}</h1>
            <p>{{ $description }} Halaman ini sudah terhubung dari menu dan siap dikembangkan pada tahap berikutnya.</p>
            <a href="{{ route('dashboard') }}">Kembali ke Dashboard</a>
        </section>
    </main>
</body>
</html>
