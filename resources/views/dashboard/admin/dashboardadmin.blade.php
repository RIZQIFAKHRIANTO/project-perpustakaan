<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Perpustakaan Digital PPLG</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            min-height: 100vh;
            display: flex;
            color: #334155;
        }

        /* Sidebar */
        .sidebar {
            width: 270px;
            background: linear-gradient(180deg, #1e293b 0%, #334155 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            position: fixed;
            left: 0;
            top: 0;
            box-shadow: 4px 0 20px rgba(0,0,0,0.1);
        }

        .sidebar h1 {
            color: #f8fafc;
            padding: 28px 20px;
            font-size: 20px;
            font-weight: 700;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .sidebar h1 i { color: #667eea; }

        .nav-links { flex: 1; padding: 20px 0; }

        .nav-links a {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #cbd5e1;
            text-decoration: none;
            padding: 12px 20px;
            margin: 4px 12px;
            transition: all 0.3s ease;
            border-radius: 10px;
            font-weight: 500;
        }

        .nav-links a:hover {
            background: rgba(102, 126, 234, 0.2);
            color: #f8fafc;
            transform: translateX(4px);
        }

        .nav-links a.active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
        }

        .logout-container {
            padding: 20px;
            border-top: 1px solid rgba(255,255,255,0.1);
        }

        .logout-container button {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
            border: none;
            color: white;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .logout-container button:hover {
            background: linear-gradient(135deg, #b91c1c 0%, #991b1b 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(220, 38, 38, 0.4);
        }

        /* Konten utama */
        .content {
            flex: 1;
            margin-left: 270px;
            padding: 32px;
        }

        .header {
            background: white;
            padding: 28px;
            border-radius: 18px;
            margin-bottom: 32px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.05);
            border: 1px solid #e2e8f0;
        }

        .header h1 {
            font-size: 28px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 8px;
        }

        .header h1 i { color: #667eea; }

        .header p { color: #64748b; font-size: 16px; }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 24px;
            margin-bottom: 32px;
        }

        .stat-card {
            background: white;
            padding: 28px;
            border-radius: 18px;
            border: 1px solid #e2e8f0;
            text-align: center;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }

        .stat-card:hover { transform: translateY(-5px); box-shadow: 0 8px 25px rgba(0,0,0,0.1); }

        .stat-card i {
            font-size: 34px;
            color: #667eea;
            margin-bottom: 16px;
        }

        .stat-card h3 { font-size: 34px; margin-bottom: 8px; color: #1e293b; }

        .stat-card p { color: #64748b; text-transform: uppercase; font-size: 14px; }

        .charts-section {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 24px;
        }

        .chart-container {
            background: white;
            padding: 24px;
            border-radius: 18px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
        }

        .chart-container:hover { transform: translateY(-4px); }

        .chart-container h3 {
            margin-bottom: 20px;
            font-size: 18px;
            color: #1e293b;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .book-list {
            background: white;
            padding: 24px;
            border-radius: 18px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }

        .book-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 0;
            border-bottom: 1px solid #f1f5f9;
        }

        .book-item:last-child { border-bottom: none; }

        .book-title { font-weight: 500; color: #334155; }

        .book-count {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
        }

        @media (max-width: 768px) {
            .charts-section { grid-template-columns: 1fr; }
            .content { margin-left: 0; padding: 20px; }
        }

        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
            color: white;
            padding: 14px 18px;
            border-radius: 10px;
            display: none;
            box-shadow: 0 8px 25px rgba(220, 38, 38, 0.3);
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h1><i class="fas fa-crown"></i> Panel Admin</h1>
        <div class="nav-links">
            <a href="/dashboard/admin" class="active"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
            <a href="/dashboard/admin/kelolauser"><i class="fas fa-users-cog"></i> Kelola Pengguna</a>
            <a href="/dashboard/admin/kelolabuku"><i class="fas fa-book-medical"></i> Kelola Buku</a>
            <a href="/dashboard/admin/logpeminjaman"><i class="fas fa-clipboard-check"></i> Persetujuan Peminjaman</a>
            <a href="/dashboard/admin/ratingbuku"><i class="fas fa-star-half-alt"></i> Penilaian Buku</a>
            <a href="/dashboard/admin/reservations"><i class="fas fa-calendar-check"></i> Reservasi Buku</a>
        </div>
        <div class="logout-container">
            <button onclick="confirmLogout()">
                <i class="fas fa-sign-out-alt"></i> Keluar
            </button>
        </div>
    </div>

    <div class="content">
        <div class="header">
            <h1><i class="fas fa-chart-line"></i> Selamat datang kembali, {{ Auth::user()->nama_lengkap }}!</h1>
            <p>Kelola sistem perpustakaan digital dengan mudah dan efisien.</p>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <i class="fas fa-users"></i>
                <h3>{{ $totalUsers }}</h3>
                <p>Pengguna Terdaftar</p>
            </div>
            <div class="stat-card">
                <i class="fas fa-book"></i>
                <h3>{{ $totalBuku }}</h3>
                <p>Jumlah Buku</p>
            </div>
            <div class="stat-card">
                <i class="fas fa-hand-holding-heart"></i>
                <h3>{{ $peminjamanAktif }}</h3>
                <p>Peminjaman Aktif</p>
            </div>
        </div>

        <div class="charts-section">
            <div class="chart-container">
                <h3><i class="fas fa-chart-bar"></i> Buku Paling Sering Dipinjam</h3>
                <canvas id="bookChart"></canvas>
            </div>

            <div class="chart-container">
                <h3><i class="fas fa-chart-pie"></i> Sebaran Kelas Siswa</h3>
                <canvas id="classChart"></canvas>
            </div>

            <div class="book-list">
                <h3><i class="fas fa-list-ol"></i> Daftar Buku Terpopuler</h3>
                @forelse($topBooks as $book)
                <div class="book-item">
                    <span class="book-title">{{ $book['judul'] }}</span>
                    <span class="book-count">{{ $book['count'] }} kali</span>
                </div>
                @empty
                <p style="color:#94a3b8; font-style:italic;">Belum ada data peminjaman buku.</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="notification" id="notification"></div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const bookCtx = document.getElementById('bookChart').getContext('2d');
            new Chart(bookCtx, {
                type: 'bar',
                data: {
                    labels: @json($bookTitles),
                    datasets: [{
                        label: 'Jumlah Peminjaman',
                        data: @json($bookCounts),
                        backgroundColor: 'rgba(102, 126, 234, 0.8)',
                        borderColor: 'rgba(102, 126, 234, 1)',
                        borderWidth: 2,
                        borderRadius: 8
                    }]
                },
                options: { responsive: true, plugins: { legend: { display: false } } }
            });

            const classCtx = document.getElementById('classChart').getContext('2d');
            new Chart(classCtx, {
                type: 'pie',
                data: {
                    labels: @json($classLabels),
                    datasets: [{
                        data: @json($classCounts),
                        backgroundColor: [
                            'rgba(102, 126, 234, 0.9)',
                            'rgba(168, 85, 247, 0.9)',
                            'rgba(34, 197, 94, 0.9)',
                            'rgba(251, 191, 36, 0.9)',
                            'rgba(239, 68, 68, 0.9)'
                        ]
                    }]
                },
                options: { responsive: true, plugins: { legend: { position: 'bottom' } } }
            });
        });

        function confirmLogout() {
            if (confirm('Apakah Anda yakin ingin keluar?')) {
                document.querySelector('form[action="{{ route("logout") }}"]').submit();
            }
        }

        @if(session('error'))
        document.addEventListener('DOMContentLoaded', function() {
            const notif = document.getElementById('notification');
            notif.textContent = '{{ session("error") }}';
            notif.style.display = 'block';
            setTimeout(() => notif.style.display = 'none', 4000);
        });
        @endif
    </script>

    <form method="POST" action="{{ route('logout') }}" style="display:none;">@csrf</form>
</body>
</html>
