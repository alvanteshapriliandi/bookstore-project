<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resume</title>
    <style>
        :root {
            --bg: #f8fafc;
            --card: #ffffff;
            --text-main: #1f2937;
            --text-soft: #6b7280;
            --accent: #e75480;
            --border: #e5e7eb;
        }

        * {
            box-sizing: border-box;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 24px;
            background: radial-gradient(circle at top, #fff0f5, var(--bg));
            color: var(--text-main);
        }

        .card {
            width: 100%;
            max-width: 680px;
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 20px;
            box-shadow: 0 18px 40px rgba(15, 23, 42, 0.08);
            overflow: hidden;
        }

        .header {
            padding: 24px 28px;
            background: linear-gradient(100deg, #fdf2f8, #fff7ed);
            border-bottom: 1px solid var(--border);
        }

        h1 {
            margin: 0;
            font-size: 1.8rem;
        }

        .subtitle {
            margin: 6px 0 0;
            color: var(--text-soft);
            font-size: 0.95rem;
        }

        .content {
            padding: 10px 28px 24px;
        }

        .item {
            padding: 14px 0;
            border-bottom: 1px dashed var(--border);
        }

        .item:last-child {
            border-bottom: none;
        }

        .label {
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: var(--text-soft);
            margin-bottom: 4px;
        }

        .value {
            font-size: 1rem;
            font-weight: 600;
            word-break: break-word;
        }

        .chip {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 999px;
            background: #fdf2f8;
            color: #9d174d;
            font-size: 0.85rem;
            margin: 2px 6px 2px 0;
            border: 1px solid #fbcfe8;
        }

        .back {
            display: inline-block;
            margin-top: 18px;
            color: var(--accent);
            font-weight: 700;
            text-decoration: none;
        }
    </style>
</head>
<body>
    @php
        $languages = is_array($language) ? $language : (empty($language) ? [] : [$language]);
    @endphp

    <main class="card">
        <div class="header">
            <h1>Resume</h1>
            <p class="subtitle">Data berhasil dikirim. Berikut detail profil kamu.</p>
        </div>

        <div class="content">
            <div class="item">
                <div class="label">First Name</div>
                <div class="value">{{ $first_name }}</div>
            </div>

            <div class="item">
                <div class="label">Last Name</div>
                <div class="value">{{ $last_name }}</div>
            </div>

            <div class="item">
                <div class="label">Gender</div>
                <div class="value">{{ ucfirst($gender) }}</div>
            </div>

            <div class="item">
                <div class="label">Nationality</div>
                <div class="value">{{ ucfirst($nationality) }}</div>
            </div>

            <div class="item">
                <div class="label">Language</div>
                <div class="value">
                    @forelse ($languages as $item)
                        <span class="chip">{{ ucfirst($item) }}</span>
                    @empty
                        <span class="chip">-</span>
                    @endforelse
                </div>
            </div>

            <div class="item">
                <div class="label">Bio</div>
                <div class="value">{{ $bio ?: '-' }}</div>
            </div>

            <a class="back" href="/form">Kembali ke Form</a>
        </div>
    </main>
</body>
</html>