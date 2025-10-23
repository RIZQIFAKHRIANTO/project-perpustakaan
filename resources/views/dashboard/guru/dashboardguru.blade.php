<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Guru - Perpustakaan Digital PPLG</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #e0f2fe 0%, #bfdbfe 100%);
            min-height: 100vh;
            display: flex;
            color: #1e3a8a;
        }

        /* Sidebar */
        .sidebar {
            width: 280px;
            background: linear-gradient(180deg, #1e3a8a 0%, #2563eb 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            box-shadow: 4px 0 20px rgba(0,0,0,0.15);
            position: fixed;
            left: 0;
            top: 0;
            z-index: 1000;
        }

        .sidebar h1 {
            color: #f8fafc;
            padding: 28px 24px;
            margin: 0;
            font-size: 22px;
            font-weight: 700;
            text-align: center;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            border-bottom: 1px solid rgba(255,255,255,0.2);
        }

        .sidebar h1 i {
            color: #93c5fd;
            filter: drop-shadow(0 2px 4px rgba(147,197,253,0.3));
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
            padding: 14px 24px;
            margin: 4px 12px;
            transition: all 0.3s ease;
            border-radius: 12px;
            font-weight: 500;
            position: relative;
        }

        .nav-links a:hover {
            background: rgba(255,255,255,0.15);
            color: #ffffff;
            transform: translateX(4px);
        }

        .nav-links a.active {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            color: white;
            box-shadow: 0 4px 12px rgba(37,99,235,0.4);
        }

        .nav-links a.active::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 4px;
            height: 60%;
            background: #f8fafc;
            border-radius: 2px;
        }

        .nav-links a i {
            width: 20px;
            text-align: center;
            font-size: 18px;
        }

        .logout-container {
            padding: 24px;
            margin-top: auto;
            border-top: 1px solid rgba(255,255,255,0.2);
        }

        .logout-container button {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
            border: none;
            color: white;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            border-radius: 12px;
            font-size: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .logout-container button:hover {
            background: linear-gradient(135deg, #b91c1c 0%, #991b1b 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(220,38,38,0.4);
        }

        /* Konten */
        .content {
            flex: 1;
            margin-left: 280px;
            padding: 32px;
            background: #eff6ff;
        }

        .header {
            background: white;
            color: #1e3a8a;
            padding: 32px;
            border-radius: 20px;
            margin-bottom: 32px;
            border: 1px solid #dbeafe;
            box-shadow: 0 8px 25px rgba(37,99,235,0.08);
            position: relative;
            overflow: hidden;
        }

        .header h1 {
            position: relative;
            z-index: 1;
            font-size: 30px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .header h1 i {
            color: #2563eb;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 24px;
            margin-bottom: 32px;
        }

        .stat-card {
            background: white;
            padding: 28px;
            border-radius: 20px;
            border: 1px solid #dbeafe;
            text-align: center;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(37,99,235,0.05);
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #1e3a8a, #2563eb);
        }

        .stat-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 30px rgba(37,99,235,0.15);
        }

        .stat-card i {
            font-size: 36px;
            margin-bottom: 20px;
            color: #2563eb;
        }

        .stat-card h3 {
            margin: 0 0 10px 0;
            font-size: 34px;
            font-weight: 700;
            color: #1e293b;
        }

        .stat-card p {
            margin: 0;
            color: #64748b;
            font-size: 15px;
            font-weight: 500;
        }

        .top-rated-books {
            background: white;
            padding: 28px;
            border-radius: 20px;
            border: 1px solid #dbeafe;
            box-shadow: 0 4px 15px rgba(37,99,235,0.08);
        }

        .top-rated-books h3 {
            margin: 0 0 24px 0;
            color: #1e3a8a;
            font-size: 20px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .top-rated-books h3 i {
            color: #2563eb;
        }

        .book-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 14px 0;
            border-bottom: 1px solid #e2e8f0;
            transition: all 0.2s ease;
        }

        .book-item:hover {
            background: #eff6ff;
            border-radius: 8px;
            padding-left: 12px;
            padding-right: 12px;
            margin: 0 -12px;
        }

        .book-item:last-child {
            border-bottom: none;
        }

        .book-title {
            font-weight: 500;
            color: #1e3a8a;
            font-size: 15px;
        }

        .rating-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .rating-stars {
            display: flex;
            gap: 3px;
        }

        .star {
            color: #cbd5e1;
            font-size: 16px;
        }

        .star.filled {
            color: #fbbf24;
        }

        .rating-text {
            font-size: 14px;
            color: #64748b;
            font-weight: 500;
        }

        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); transition: transform 0.3s ease; }
            .sidebar.show { transform: translateX(0); }
            .content { margin-left: 0; padding: 20px; }
            .stats-grid { grid-template-columns: 1fr; }
        }

        .notification {
            position: fixed;
            top: 24px;
            right: 24px;
            background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
            color: white;
            padding: 16px 20px;
            border-radius: 12px;
            box-shadow: 0 8px 25px rgba(220,38,38,0.3);
            z-index: 1001;
            display: none;
            font-weight: 500;
            font-size: 15px;
            backdrop-filter: blur(10px);
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h1><i class="fas fa-chalkboard-teacher"></i> Guru</h1>
        <div class="nav-links">
            <a href="/dashboard/guru" class="active"><i class="fas fa-tachometer-alt"></i> Beranda</a>
            <a href="/dashboard/guru/kelolauser"><i class="fas fa-users"></i> Daftar Pengguna</a>
            <a href="/dashboard/guru/kelolabuku"><i class="fas fa-book-open"></i> Daftar Buku</a>
            <a href="/dashboard/guru/logpeminjaman"><i class="fas fa-history"></i> Riwayat Persetujuan</a>
        </div>
        <div class="logout-container">
            <button onclick="confirmLogout()">
                <i class="fas fa-sign-out-alt"></i> Keluar
            </button>
        </div>
    </div>

    <div class="content">
        <div class="header">
            <h1><i class="fas fa-graduation-cap"></i> Selamat datang kembali, {{ Auth::user()->nama_lengkap }}!</h1>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <i class="fas fa-users"></i>
                <h3>{{ $totalUsers }}</h3>
                <p>Total Pengguna</p>
            </div>
            <div class="stat-card">
                <i class="fas fa-book"></i>
                <h3>{{ $totalBuku }}</h3>
                <p>Buku Tersedia</p>
            </div>
            <div class="stat-card">
                <i class="fas fa-hand-holding-heart"></i>
                <h3>{{ $peminjamanAktif }}</h3>
                <p>Peminjaman Aktif</p>
            </div>
        </div>

        <div class="top-rated-books">
            <h3><i class="fas fa-star"></i> Buku Terbaik</h3>
            @forelse($topRatedBooks as $book)
            <div class="book-item">
                <div class="book-title">{{ $book['judul'] }}</div>
                <div class="rating-info">
                    <div class="rating-stars">
                        @for($i = 1; $i <= 5; $i++)
                        <i class="fas fa-star star {{ $i <= $book['avg_rating'] ? 'filled' : '' }}"></i>
                        @endfor
                    </div>
                    <span class="rating-text">{{ $book['avg_rating'] }} ({{ $book['total_ratings'] }} ulasan)</span>
                </div>
            </div>
            @empty
            <p style="color: #94a3b8; font-style: italic;">Belum ada buku yang diberi ulasan</p>
            @endforelse
        </div>
    </div>

    <div class="notification" id="notification"></div>

    <script>
        function confirmLogout() {
            if (confirm('Apakah Anda yakin ingin keluar?')) {
                document.querySelector('form[action="{{ route("logout") }}"]').submit();
            }
        }

        @if(session('error'))
            document.getElementById('notification').textContent = '{{ session("error") }}';
            document.getElementById('notification').style.display = 'block';
            setTimeout(() => {
                document.getElementById('notification').style.display = 'none';
            }, 5000);
        @endif
    </script>

    <form method="POST" action="{{ route('logout') }}" style="display: none;">
        @csrf
    </form>
</body>
</html>
