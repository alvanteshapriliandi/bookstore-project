<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up Form</title>
    <style>
        :root {
            --bg-start: #f7f8ff;
            --bg-end: #fff0f5;
            --primary: #e75480;
            --primary-dark: #cf3d69;
            --text-main: #1f2937;
            --text-soft: #6b7280;
            --card: #ffffff;
            --border: #e5e7eb;
        }

        * {
            box-sizing: border-box;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background: linear-gradient(135deg, var(--bg-start), var(--bg-end));
            color: var(--text-main);
            display: grid;
            place-items: center;
            padding: 24px;
        }

        .card {
            width: 100%;
            max-width: 720px;
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 32px;
            box-shadow: 0 16px 40px rgba(31, 41, 55, 0.08);
        }

        .title {
            margin: 0 0 8px;
            font-size: 2rem;
        }

        .subtitle {
            margin: 0 0 28px;
            color: var(--text-soft);
        }

        .grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        .full {
            grid-column: 1 / -1;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
        }

        input[type="text"],
        select,
        textarea {
            width: 100%;
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 12px 14px;
            font-size: 0.95rem;
            color: var(--text-main);
            background: #fff;
            outline: none;
        }

        input[type="text"]:focus,
        select:focus,
        textarea:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(231, 84, 128, 0.15);
        }

        .options {
            display: flex;
            gap: 18px;
            flex-wrap: wrap;
            padding-top: 6px;
        }

        .options label {
            margin: 0;
            display: flex;
            align-items: center;
            gap: 6px;
            font-weight: 500;
        }

        button {
            margin-top: 28px;
            border: none;
            background: var(--primary);
            color: #fff;
            border-radius: 12px;
            padding: 12px 22px;
            font-weight: 700;
            font-size: 0.95rem;
            cursor: pointer;
            transition: background 0.2s ease, transform 0.2s ease;
        }

        button:hover {
            background: var(--primary-dark);
            transform: translateY(-1px);
        }

        @media (max-width: 640px) {
            .card {
                padding: 22px;
            }

            .grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <main class="card">
        <h1 class="title">Buat Account Baru</h1>
        <p class="subtitle">Isi data di bawah untuk melanjutkan proses pendaftaran.</p>

        <form action="{{ route('form.register') }}" method="post">
            @csrf

            <div class="grid">
                <div>
                    <label for="first_name">First name</label>
                    <input id="first_name" type="text" name="first_name" required>
                </div>

                <div>
                    <label for="last_name">Last name</label>
                    <input id="last_name" type="text" name="last_name" required>
                </div>

                <div class="full">
                    <label>Gender</label>
                    <div class="options">
                        <label><input type="radio" name="gender" value="male" required> Male</label>
                        <label><input type="radio" name="gender" value="female"> Female</label>
                        <label><input type="radio" name="gender" value="other"> Other</label>
                    </div>
                </div>

                <div class="full">
                    <label for="nationality">Nationality</label>
                    <select id="nationality" name="nationality" required>
                        <option value="" disabled selected>Pilih nationality</option>
                        <option value="indonesian">Indonesian</option>
                        <option value="malaysian">Malaysian</option>
                        <option value="singaporean">Singaporean</option>
                    </select>
                </div>

                <div class="full">
                    <label>Language Spoken</label>
                    <div class="options">
                        <label><input type="checkbox" name="language[]" value="indonesia"> Bahasa Indonesia</label>
                        <label><input type="checkbox" name="language[]" value="english"> English</label>
                        <label><input type="checkbox" name="language[]" value="other"> Other</label>
                    </div>
                </div>

                <div class="full">
                    <label for="bio">Bio</label>
                    <textarea id="bio" name="bio" rows="5" placeholder="Ceritakan singkat tentang dirimu..."></textarea>
                </div>
            </div>

            <button type="submit">Sign Up</button>
        </form>
    </main>
</body>
</html>