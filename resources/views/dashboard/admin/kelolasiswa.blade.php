<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Siswa</title>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
        }

        /* Sidebar */
        .sidebar {
            width: 220px;
            background-color: #000;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .sidebar h1 {
            color: #003366; /* biru gelap */
            background: #fff;
            padding: 15px;
            margin: 0;
            font-size: 20px;
            text-align: center;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .nav-links {
            flex: 1;
            padding-top: 10px;
        }

        .nav-links a {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #fff;
            text-decoration: none;
            padding: 12px 20px;
            transition: 0.3s;
        }

        .nav-links a:hover {
            background-color: #0ff; /* cyan */
            color: #000;
            cursor: pointer;
        }

        .nav-links a i {
            width: 50px;
            text-align: center;
        }

        .logout-container {
            padding: 20px;
            margin-top: 30px;
        }

        .logout-container button {
            width: 100%;
            padding: 10px;
            background: red;
            border: none;
            color: white;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
            border-radius: 4px;
        }

        .logout-container button:hover {
            background: darkred;
        }

        /* Content */
        .content {
            flex: 1;
            padding: 30px;
        }

        .content-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .content-header h2 {
            margin: 0;
            color: #003366;
        }

        .btn-add {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #007bff;
            color: #fff;
            padding: 12px 20px;
            border: none;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
            text-decoration: none;
        }

        .btn-add:hover {
            background: #0056b3;
        }

        /* Table */
        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 3px 6px rgba(0,0,0,0.1);
        }

        thead {
            background: #003366;
            color: #fff;
        }

        thead th {
            padding: 15px;
            text-align: left;
            font-size: 15px;
        }

        tbody td {
            padding: 14px;
            border-bottom: 1px solid #ddd;
            font-size: 14px;
            color: #333;
        }

        tbody tr:hover {
            background: #f1f9ff;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h1>
            <i class="fa-solid fa-book" style="color:#003366;"></i>
            Perpustakaan PPLG
        </h1>
        <div class="nav-links">
            <a href="/dashboard/admin"><i class="fa-solid fa-gauge"></i> Dashboard</a>
            <a href="/dashboard/admin/kelolauser"><i class="fa-solid fa-users"></i> Kelola User</a>
            <a href="/dashboard/admin/kelolabuku"><i class="fa-solid fa-book"></i> Kelola Buku</a>
            <a href="/dashboard/admin/logpeminjaman"><i class="fa-solid fa-clock-rotate-left"></i> Approval Requests</a>
        </div>
        <div class="logout-container">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"><i class="fa-solid fa-right-from-bracket"></i> Logout</button>
            </form>
        </div>
    </div>

    <div class="content">
        <div class="content-header">
            <h2>Kelola Guru</h2>
            <a href="/dashboard/admin/adduser" class="btn-add">
                <i class="fa-solid fa-plus"></i> Tambah Siswa
            </a>
        </div>
        <table>
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Kelas</th>
                    <th>Email</th>
                    <th>Telephone</th>
                    <th>Role</th>
                    <th>Aksi</th>
                    
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                <tr>
                    <td>{{ $user->nama_lengkap }}</td>
                    <td>{{ $user->kelas }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->telephone }}</td>
                    <td>{{ $user->role }}</td>
                    <td>
                        <form method="GET" action="/dashboard/admin/hapususer/{{ $user->id }}" style="display:inline;">
                            <button type="submit" style="background:red; color:white; border:none; padding:5px 10px; border-radius:4px; cursor:pointer;" onclick="return confirm('Yakin ingin menghapus admin ini?')">Hapus</button>
                        </form>
                        <form method="GET" action="/dashboard/admin/edituser/{{ $user->id }}" style="display:inline;">
                            <button type="submit" style="background:rgb(0, 4, 255); color:white; border:none; padding:5px 10px; border-radius:4px; cursor:pointer;" onclick="return confirm('Yakin ingin mengedit admin ini?')">Edit</button>
                        </form>
                    </td>
                    
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="empty-row">Tidak ada data siswa.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>
