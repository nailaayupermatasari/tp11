
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Data Mahasiswa</title>
    <style>
        * { box-sizing: border-box; }

        body {
            font-family: Arial, sans-serif;
            background: #eef2ff;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
        }

        .card {
            background: white;
            width: 400px;
            padding: 32px;
            border-radius: 16px;
            box-shadow: 0 8px 30px #00000012;
            text-align: center;
        }

        h2 {
            color: #283593;
        }

        .info {
            background: #f5f7ff;
            padding: 18px;
            border-radius: 10px;
            margin: 20px 0;
            text-align: left;
        }

        .info p {
            margin: 10px 0;
        }

        .btn {
            display: block;
            width: 100%;
            padding: 12px;
            border-radius: 8px;
            background: #3949ab;
            color: white;
            text-decoration: none;
            border: none;
            font-size: 15px;
            cursor: pointer;
            margin-top: 12px;
        }

        .hapus {
            background: #d32f2f;
        }
    </style>
</head>
<body>
    <div class="card">
        <h2>Data Berhasil Disimpan!</h2>
        <p>Berikut data yang diambil dari session Laravel.</p>

        <div class="info">
            <p><strong>Nama:</strong> {{ $nama }}</p>
            <p><strong>NIM:</strong> {{ $nim }}</p>
        </div>

        <a href="{{ route('form') }}" class="btn">
            Kembali ke Form
        </a>

        <form action="{{ route('hapus') }}" method="POST">
            @csrf
            <button type="submit" class="btn hapus">
                Hapus Session
            </button>
        </form>
    </div>
</body>
</html>
