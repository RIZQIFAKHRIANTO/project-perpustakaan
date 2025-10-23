<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Edit User</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        form {
            background: #fff;
            padding: 30px 40px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 400px;
        }

        form h1 {
            text-align: center;
            color: #003366;
            margin-bottom: 25px;
            font-size: 24px;
        }

        form input, 
        form select {
            width: 100%;
            padding: 12px 14px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 14px;
            outline: none;
            transition: border-color 0.3s, box-shadow 0.3s;
        }

        form input:focus, 
        form select:focus {
            border-color: #007bff;
            box-shadow: 0 0 6px rgba(0,123,255,0.3);
        }

        button {
            width: 100%;
            padding: 14px;
            background: #007bff;
            border: none;
            border-radius: 8px;
            color: #fff;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background: #0056b3;
        }
    </style>
</head>
<body>
    <form method="POST" action="/dashboard/admin/updateuser/{{ $user->id }}">
        @csrf
        <h1>Edit User</h1>
        <input type="text" name="nama_lengkap" value="{{ $user->nama_lengkap }}" placeholder="Nama Lengkap" required>
        <input type="email" name="email" value="{{ $user->email }}" placeholder="Email" required>
        <input type="text" name="telephone" value="{{ $user->telephone }}" placeholder="Nomor Telepon" required>
        <input type="password" name="password" placeholder="Password (leave blank to keep current)">
        <select name="role" required>
            <option value="" disabled>Pilih Role</option>
            <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
            <option value="guru" {{ $user->role == 'guru' ? 'selected' : '' }}>Guru</option>
            <option value="siswa" {{ $user->role == 'siswa' ? 'selected' : '' }}>Siswa</option>
        </select>
        <select name="kelas">
            <option value="" disabled>Pilih Kelas</option>
            <option value="X PPLG" {{ $user->kelas == 'X PPLG' ? 'selected' : '' }}>X PPLG</option>
            <option value="XI PPLG" {{ $user->kelas == 'XI PPLG' ? 'selected' : '' }}>XI PPLG</option>
            <option value="XII PPLG" {{ $user->kelas == 'XII PPLG' ? 'selected' : '' }}>XII PPLG</option>
        </select>
        <button type="submit">Edit User</button>
    </form>
</body>
</html>
