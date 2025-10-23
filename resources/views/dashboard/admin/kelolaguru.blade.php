<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Guru - Digital Library PPLG</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            min-height: 100vh;
            display: flex;
            color: #334155;
        }

        /* Sidebar */
        .sidebar {
            width: 260px;
            background: linear-gradient(180deg, #2563eb 0%, #1d4ed8 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            box-shadow: 4px 0 20px rgba(0,0,0,0.1);
        }

        .sidebar h1 {
            color: #f8fafc;
            padding: 28px 20px;
            font-size: 20px;
            font-weight: 700;
            text-align: center;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            border-bottom: 1px solid rgba(255,255,255,0.15);
        }

        .sidebar h1 i {
            color: #93c5fd;
        }

        .nav-links {
            flex: 1;
            padding: 20px 0;
        }

        .nav-links a {
            display: flex;
            align-items: center;
            gap: 14px;
            color: #e0f2fe;
            text-decoration: none;
            padding: 12px 24px;
            margin: 4px 12px;
            border-radius: 12px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .nav-links a:hover {
            background: rgba(255,255,255,0.15);
            color: #fff;
            transform: translateX(4px);
        }

        .nav-links a.active {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            color: white;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
        }

        .logout-container {
            padding: 24px;
            margin-top: auto;
            border-top: 1px solid rgba(255,255,255,0.15);
        }

        .logout-container button {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
            border: none;
            color: white;
            font-weight: 600;
            cursor: pointer;
            border-radius: 10px;
            transition: 0.3s;
        }

        .logout-container button:hover {
            background: linear-gradient(135deg, #b91c1c 0%, #991b1b 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(220, 38, 38, 0.4);
        }

        /* Content */
        .content {
            flex: 1;
            padding: 32px;
            background: #f8fafc;
        }

        .content-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 28px;
        }

        .content-header h2 {
            font-size: 24px;
            font-weight: 700;
            color: #1e293b;
        }

        .btn-add {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            color: #fff;
            padding: 12px 20px;
            border-radius: 10px;
            font-weight: 600;
            text-decoration: none;
            transition: 0.3s ease;
            border: none;
        }

        .btn-add:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(37, 99, 235, 0.3);
        }

        /* Table */
        table {
            width: 100%;
            border-collapse: collapse;
            background: #ffffff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 8px 25px rgba(0,0,0,0.05);
        }

        thead {
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            color: #fff;
        }

        thead th {
            padding: 14px;
            text-align: left;
            font-size: 15px;
            font-weight: 600;
        }

        tbody td {
            padding: 14px;
            border-bottom: 1px solid #e2e8f0;
            color: #475569;
        }

        tbody tr:hover {
            background: #f0f9ff;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        button {
            border-radius: 6px;
            padding: 6px 12px;
            border: none;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            transform: translateY(-2px);
        }

        button[style*="background:red"] {
            background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%) !important;
        }

        button[style*="background:red"]:hover {
            background: linear-gradient(135deg, #b91c1c 0%, #991b1b 100%) !important;
            box-shadow: 0 6px 18px rgba(220, 38, 38, 0.3);
        }

        button[style*="background:rgb(0, 4, 255)"] {
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%) !important;
        }

        button[style*="background:rgb(0, 4, 255)"]:hover {
            box-shadow: 0 6px 18px rgba(37, 99, 235, 0.3);
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h1><i class="fa-solid fa-book"></i> Perpustakaan PPLG</h1>
        <div class="nav-links">
            <a href="/dashboard/admin"><i class="fa-solid fa-gauge"></i> Dashboard</a>
            <a href="/dashboard/admin/kelolauser" class="active"><i class="fa-solid fa-users"></i> Kelola User</a>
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
                <i class="fa-solid fa-plus"></i> Tambah Guru
            </a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Telephone</th>
                    <th>Role</th>
                    <th>Aksi</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                <tr>
                    <td>{{ $user->nama_lengkap }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->telephone }}</td>
                    <td>{{ $user->role }}</td>
                    <td>
                        <form method="GET" action="/dashboard/admin/hapususer/{{ $user->id }}" style="display:inline;">
                            <button type="submit" style="background:red; color:white;" onclick="return confirm('Yakin ingin menghapus admin ini?')">Hapus</button>
                        </form>
                        <form method="GET" action="/dashboard/admin/edituser/{{ $user->id }}" style="display:inline;">
                            <button type="submit" style="background:rgb(0, 4, 255); color:white;" onclick="return confirm('Yakin ingin mengedit admin ini?')">Edit</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="text-align:center; color:#94a3b8; padding:20px;">Tidak ada data guru.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>
