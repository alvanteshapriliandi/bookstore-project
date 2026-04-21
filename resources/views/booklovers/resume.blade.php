<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BookLovers - Resume</title>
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
            padding: 24px;
            background: linear-gradient(120deg, #ecfeff, #f8fafc);
            color: #0f172a;
        }

        .card {
            width: 100%;
            max-width: 700px;
            background: #ffffff;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 14px 34px rgba(15, 23, 42, 0.08);
            padding: 28px;
        }

        h1 {
            margin: 0 0 18px;
        }

        .label {
            margin: 0;
            font-size: 0.85rem;
            text-transform: uppercase;
            color: #64748b;
            letter-spacing: 0.04em;
        }

        .value {
            margin: 6px 0 16px;
            font-size: 1.1rem;
            font-weight: 700;
        }

        .summary {
            margin: 6px 0 18px;
            color: #334155;
            line-height: 1.6;
        }

        .message {
            background: #f0fdf4;
            color: #166534;
            border: 1px solid #bbf7d0;
            border-radius: 10px;
            padding: 10px 12px;
            font-weight: 700;
        }

        .actions {
            margin-top: 16px;
        }

        .back-btn {
            display: inline-block;
            text-decoration: none;
            background: #0f172a;
            color: #ffffff;
            padding: 10px 14px;
            border-radius: 10px;
            font-weight: 700;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <main class="card">
        <h1>Resume Buku</h1>

        <p class="label">Judul Buku</p>
        <p class="value">{{ $judul_buku }}</p>

        <p class="label">Ringkasan</p>
        <p class="summary">{{ $ringkasan }}</p>

        <p class="message">Selamat membaca.</p>
        <div class="actions">
            <a class="back-btn" href="{{ route('booklovers.daftar') }}">Back</a>
        </div>
    </main>
</body>
</html>
