<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Log Peminjaman</title>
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
            width: 280px;
            background: linear-gradient(180deg, #e74c3c 0%, #c0392b 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            box-shadow: 2px 0 20px rgba(0,0,0,0.1);
            position: fixed;
            left: 0;
            top: 0;
            z-index: 1000;
        }

        .sidebar h1 {
            color: #ecf0f1;
            background: rgba(255,255,255,0.1);
            padding: 25px 20px;
            margin: 0;
            font-size: 24px;
            text-align: center;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .sidebar h1 i {
            color: #f39c12;
            filter: drop-shadow(0 2px 4px rgba(243, 156, 18, 0.3));
        }

        .nav-links {
            flex: 1;
            padding-top: 20px;
        }

        .nav-links a {
            display: flex;
            align-items: center;
            gap: 15px;
            color: #bdc3c7;
            text-decoration: none;
            padding: 16px 25px;
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
            position: relative;
        }

        .nav-links a:hover {
            background: rgba(255,255,255,0.1);
            color: #fff;
            border-left-color: #f39c12;
            transform: translateX(5px);
        }

        .nav-links a i {
            width: 20px;
            text-align: center;
            font-size: 18px;
        }

        .logout-container {
            padding: 25px;
            margin-top: auto;
            border-top: 1px solid rgba(255,255,255,0.1);
        }

        .logout-container button {
            width: 100%;
            padding: 14px;
            background: linear-gradient(45deg, #34495e, #2c3e50);
            border: none;
            color: white;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            border-radius: 10px;
            font-size: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .logout-container button:hover {
            background: linear-gradient(45deg, #2c3e50, #1a252f);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(52, 73, 94, 0.4);
        }

        /* Content */
        .content {
            flex: 1;
            margin-left: 280px;
            padding: 30px;
            background: #f8f9fa;
        }

        .content-header {
            background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);
            color: white;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 30px;
            box-shadow: 0 8px 25px rgba(168, 237, 234, 0.2);
            position: relative;
            overflow: hidden;
        }

        .content-header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="50" cy="50" r="2" fill="rgba(255,255,255,0.1)"/></svg>');
            animation: rotate 20s linear infinite;
        }

        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        .content-header h2 {
            position: relative;
            z-index: 1;
            font-size: 32px;
            font-weight: 700;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .content-header h2 i {
            color: #f39c12;
        }

        /* Table */
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
            margin-top: 20px;
        }

        thead {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #fff;
        }

        thead th {
            padding: 20px;
            text-align: left;
            font-size: 16px;
            font-weight: 600;
        }

        tbody td {
            padding: 18px 20px;
            border-bottom: 1px solid #ecf0f1;
            font-size: 15px;
            color: #34495e;
        }

        tbody tr:hover {
            background: rgba(102, 126, 234, 0.05);
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        /* Status Styles */
        .status-pending {
            color: #f39c12;
            font-weight: 500;
        }

        .status-approved {
            color: #27ae60;
            font-weight: 500;
        }

        .status-returned {
            color: #3498db;
            font-weight: 500;
        }

        .status-rejected {
            color: #e74c3c;
            font-weight: 500;
        }

        /* Action Buttons */
        .btn-return {
            padding: 8px 16px;
            background: linear-gradient(135deg, #27ae60, #2ecc71);
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .btn-return:hover {
            background: linear-gradient(135deg, #229954, #27ae60);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(39, 174, 96, 0.3);
        }

        .btn-rate {
            padding: 6px 12px;
            background: linear-gradient(135deg, #f39c12, #e67e22);
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 12px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-rate:hover {
            background: linear-gradient(135deg, #e67e22, #d35400);
            transform: translateY(-1px);
        }

        /* Rating Form */
        .rating-form {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-left: 10px;
        }

        .rating-form select,
        .rating-form input {
            padding: 4px 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 12px;
        }

        .rating-form input {
            width: 120px;
        }

        /* Rating Display */
        .rating-display {
            margin-left: 10px;
            display: inline-flex;
            flex-direction: column;
            gap: 2px;
        }

        .rating-stars {
            display: flex;
            gap: 2px;
        }

        .rating-stars .fa-star {
            color: #ddd;
            font-size: 14px;
        }

        .rating-stars .fa-star.filled {
            color: #ffc107;
        }

        .rating-review {
            font-size: 12px;
            color: #7f8c8d;
            font-style: italic;
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s ease;
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .content {
                margin-left: 0;
            }

            .content-header h2 {
                font-size: 24px;
            }

            .rating-form {
                flex-direction: column;
                align-items: flex-start;
                gap: 4px;
            }

            .rating-form input {
                width: 100px;
            }
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h1><i class="fas fa-book-open"></i>Siswa Panel</h1>
        <div class="nav-links">
           <a href="/dashboard/siswa"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
      <a href="/dashboard/siswa/kelolauser"><i class="fas fa-users"></i> List User</a>
      <a href="/dashboard/siswa/kelolabuku"><i class="fas fa-book-open"></i> Daftar Buku</a>
      <a href="/dashboard/siswa/logpeminjaman"><i class="fas fa-history"></i> Log Peminjaman</a>
        </div>
        <div class="logout-container">
            <button onclick="confirmLogout()">
                <i class="fas fa-sign-out-alt"></i>
                Logout
            </button>
        </div>
    </div>

    <div class="content">
        <div class="content-header">
            <h2><i class="fas fa-history"></i> Log Peminjamanmu</h2>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Peminjam</th>
                    <th>BukuId</th>
                    <th>Tanggal Pinjam</th>
                    <th>Tanggal Kembali</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pinjams as $pinjam)
                <tr>
                    <td>{{ Auth::user()->nama_lengkap}}</td>
                    <td>{{ $pinjam->buku_id }}</td>
                    <td>{{ $pinjam->tanggal_pinjam }}</td>
                    <td>{{ $pinjam->tanggal_kembali }}</td>
                    <td>
                        @if($pinjam->status === 'belum dikembalikan' && $pinjam->status_approval === 'approved')
                            <span class="status-approved">Dipinjam</span>
                        @elseif($pinjam->status === 'request kembali')
                            <span class="status-pending">Menunggu Approval</span>
                        @elseif($pinjam->status === 'sudah dikembalikan')
                            <span class="status-returned">Sudah Dikembalikan</span>
                        @else
                            <span class="status-rejected">Belum Disetujui</span>
                        @endif
                    </td>
                    <td>
                        @if($pinjam->status === 'belum dikembalikan' && $pinjam->status_approval === 'approved')
                            <form method="POST" action="/dashboard/siswa/requestkembali/{{ $pinjam->id }}">
                                @csrf
                                <button type="submit" class="btn-return">
                                    <i class="fas fa-undo"></i> Request Kembali
                                </button>
                            </form>
                        @elseif($pinjam->status === 'request kembali')
                            <span class="status-pending">Menunggu Approval</span>
                        @elseif($pinjam->status === 'sudah dikembalikan')
                            @if(is_null($pinjam->rating))
                                <form method="POST" action="/dashboard/siswa/rate/{{ $pinjam->id }}" class="rating-form">
                                    @csrf
                                    <select name="rating" required>
                                        <option value="">Rate 1-5</option>
                                        <option value="1">1</option>
                                        <option value="2">2</option>
                                        <option value="3">3</option>
                                        <option value="4">4</option>
                                        <option value="5">5</option>
                                    </select>
                                    <input type="text" name="review" placeholder="Review (opsional)" maxlength="500">
                                    <button type="submit" class="btn-rate">Rate</button>
                                </form>
                            @else
                                <div class="rating-display">
                                    <div class="rating-stars">
                                        @for($i = 1; $i <= 5; $i++)
                                            <i class="fas fa-star {{ $i <= $pinjam->rating ? 'filled' : '' }}"></i>
                                        @endfor
                                    </div>
                                    @if($pinjam->review_text)
                                        <div class="rating-review">{{ $pinjam->review_text }}</div>
                                    @endif
                                </div>
                            @endif
                        @else
                            <span class="status-rejected">Belum Disetujui</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6">Tidak ada data peminjaman.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if (session('error'))
    <script>
        alert("{{ session('error') }}");
    </script>
    @endif

    <script>
        function confirmLogout() {
            if (confirm('Are you sure you want to logout?')) {
                document.querySelector('form[action="{{ route("logout") }}"]').submit();
            }
        }
    </script>

    <form method="POST" action="{{ route('logout') }}" style="display: none;">
        @csrf
    </form>
</body>
</html>
