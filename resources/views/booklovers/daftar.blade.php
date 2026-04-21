<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BookLovers - Daftar Buku</title>
    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background: #f8fafc;
            display: grid;
            place-items: center;
            padding: 24px;
            color: #1f2937;
        }

        .card {
            width: 100%;
            max-width: 760px;
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 16px;
            box-shadow: 0 14px 32px rgba(15, 23, 42, 0.08);
            padding: 28px;
        }

        h1 {
            margin: 0 0 8px;
        }

        .subtitle {
            margin: 0 0 22px;
            color: #6b7280;
        }

        .grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }

        .full {
            grid-column: 1 / -1;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
        }

        input,
        textarea {
            width: 100%;
            padding: 10px 12px;
            border-radius: 10px;
            border: 1px solid #d1d5db;
            outline: none;
        }

        input:focus,
        textarea:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
        }

        button {
            margin-top: 20px;
            border: none;
            background: #2563eb;
            color: #ffffff;
            padding: 11px 18px;
            border-radius: 10px;
            font-weight: 700;
            cursor: pointer;
        }

        @media (max-width: 640px) {
            .grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <main class="card">
        <h1>Daftar Data Buku</h1>
        <p class="subtitle">Isi seluruh data koleksi buku BookLovers.</p>

        <form action="{{ route('booklovers.resume') }}" method="post">
            @csrf

            <div class="grid">
                <div>
                    <label for="kode_buku">Kode Buku</label>
                    <input id="kode_buku" type="text" name="kode_buku" required>
                </div>

                <div>
                    <label for="judul_buku">Judul Buku</label>
                    <input id="judul_buku" type="text" name="judul_buku" required>
                </div>

                <div>
                    <label for="pengarang">Pengarang</label>
                    <input id="pengarang" type="text" name="pengarang" required>
                </div>

                <div>
                    <label for="cover">Cover (URL)</label>
                    <input id="cover" type="text" name="cover" placeholder="https://contoh.com/cover.jpg">
                </div>

                <div>
                    <label for="harga">Harga</label>
                    <input id="harga" type="number" name="harga" min="0" required>
                </div>

                <div>
                    <label for="stok">Stok</label>
                    <input id="stok" type="number" name="stok" min="0" required>
                </div>

                <div class="full">
                    <label for="ringkasan">Ringkasan</label>
                    <textarea id="ringkasan" name="ringkasan" rows="6" required></textarea>
                </div>
            </div>

            <button type="submit">Simpan dan Tampilkan Resume</button>
        </form>
    </main>
</body>
</html>
