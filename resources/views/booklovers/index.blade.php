<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BookLovers - Index</title>
    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            background: linear-gradient(135deg, #eff6ff, #fdf2f8);
            color: #1f2937;
            padding: 20px;
        }

        .card {
            width: 100%;
            max-width: 640px;
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 16px;
            box-shadow: 0 12px 30px rgba(15, 23, 42, 0.1);
            padding: 32px;
            text-align: center;
        }

        h1 {
            margin-top: 0;
        }

        p {
            color: #4b5563;
            margin-bottom: 24px;
        }

        a {
            text-decoration: none;
            display: inline-block;
            background: #2563eb;
            color: #ffffff;
            padding: 12px 18px;
            border-radius: 10px;
            font-weight: 700;
        }
    </style>
</head>
<body>
    <main class="card">
        <h1>BookLovers</h1>
        <p>Selamat datang di aplikasi sederhana pencatatan data buku.</p>
        <a href="{{ route('booklovers.daftar') }}">Isi Data Buku</a>
    </main>
</body>
</html>
