<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Edit Buku</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        h1 {
            text-align: center;
            color: #333;
        }
        form {
            display: flex;
            flex-direction: column;
        }
        input[type="text"], input[type="file"], button {
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        button {
            background-color: #4CAF50;
            color: white;
            cursor: pointer;
        }
        button:hover {
            background-color: #45a049;
        }
        label {
            font-size: 14px;
            color: #555;
        }
    </style>
</head>
<body>
    <div class="container">
        <form method="POST" action="/dashboard/admin/updatebuku/{{ $buku->id }}" enctype="multipart/form-data">
            @csrf
            <h1>Edit Buku</h1>
            
            <label for="judul">Judul Buku</label>
            <input type="text" id="judul" name="judul" value="{{ $buku->judul }}" placeholder="Judul Buku" required>

            <label for="deskripsi">Deskripsi Buku</label>
            <input type="text" id="deskripsi" name="deskripsi" value="{{ $buku->deskripsi }}" placeholder="Deskripsi Buku" required>

            <label for="jenis_buku">Jenis Buku</label>
            <input type="text" id="jenis_buku" name="jenis_buku" value="{{ $buku->jenis_buku }}" placeholder="Jenis Buku" required>

            <label for="stok_buku">Stok Buku</label>
            <input type="text" id="stok_buku" name="stok_buku" value="{{ $buku->stok_buku }}" placeholder="Stok Buku" required>

            <label for="kondisi_buku">Kondisi Buku</label>
            <input type="text" id="kondisi_buku" name="kondisi_buku" value="{{ $buku->kondisi_buku }}" placeholder="Kondisi Buku" required>

            <label for="gambar">Gambar Buku</label>
            <input type="file" id="gambar" name="gambar" accept="image/*">

            <button type="submit">Edit Buku</button>
        </form>
    </div>
</body>
</html>
