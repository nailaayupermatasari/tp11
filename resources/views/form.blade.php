
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Data Mahasiswa</title>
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
        }

        h2 {
            text-align: center;
            color: #283593;
            margin-top: 0;
        }

        p {
            text-align: center;
            color: #666;
        }

        label {
            display: block;
            margin: 18px 0 7px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 8px;
        }

        button {
            width: 100%;
            padding: 13px;
            margin-top: 24px;
            border: none;
            border-radius: 8px;
            background: #3949ab;
            color: white;
            font-size: 15px;
            cursor: pointer;
        }

        button:hover {
            background: #283593;
        }

        .error {
            color: red;
            font-size: 13px;
        }
    </style>
</head>
<body>
    <div class="card">
        <h2>Data Mahasiswa</h2>
        <p>Masukkan nama dan NIM kamu</p>

        <form action="{{ route('simpan') }}" method="POST">
            @csrf

            <label for="nama">Nama Lengkap</label>
            <input type="text" id="nama" name="nama"
                   placeholder="Masukkan nama"
                   value="{{ old('nama') }}" required>
            @error('nama')
                <div class="error">{{ $message }}</div>
            @enderror

            <label for="nim">NIM</label>
            <input type="text" id="nim" name="nim"
                   placeholder="Masukkan NIM"
                   value="{{ old('nim') }}" required>
            @error('nim')
                <div class="error">{{ $message }}</div>
            @enderror

            <button type="submit">Simpan ke Session</button>
        </form>
    </div>
</body>
</html>
