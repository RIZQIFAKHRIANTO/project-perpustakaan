<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Rating Buku</title>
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
            background: linear-gradient(180deg, #27ae60 0%, #2ecc71 100%);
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

        .nav-links a.highlight {
            background: rgba(243, 156, 18, 0.2);
            color: #fff;
            border-left-color: #f39c12;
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
            background: linear-gradient(45deg, #e74c3c, #c0392b);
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
            background: linear-gradient(45deg, #c0392b, #a93226);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(231, 76, 60, 0.4);
        }

        /* Content */
        .content {
            flex: 1;
            margin-left: 280px;
            padding: 30px;
            background: #f8f9fa;
        }

        .content-header {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            color: white;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 30px;
            box-shadow: 0 8px 25px rgba(79, 172, 254, 0.2);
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

        .rating-stars {
            display: flex;
            gap: 3px;
        }

        .star {
            color: #ddd;
            font-size: 18px;
        }

        .star.filled {
            color: #ffc107;
            filter: drop-shadow(0 1px 2px rgba(255, 193, 7, 0.3));
        }

        /* Pagination */
        .pagination {
            margin-top: 30px;
            display: flex;
            justify-content: center;
            list-style: none;
            gap: 8px;
            padding: 0;
        }

        .pagination li {
            display: inline;
        }

        .pagination a {
            padding: 12px 16px;
            border-radius: 8px;
            text-decoration: none;
            background: white;
            border: 2px solid #e1e8ed;
            color: #667eea;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .pagination a:hover {
            background: #667eea;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
        }

        .pagination .active span {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 8px;
            padding: 12px 16px;
            font-weight: 600;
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

            .pagination {
                flex-wrap: wrap;
            }
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h1><i class="fas fa-book-open"></i>Admin Panel</h1>
        <div class="nav-links">
            <a href="/dashboard/admin"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
            <a href="/dashboard/admin/kelolauser"><i class="fas fa-users"></i> Kelola User</a>
            <a href="/dashboard/admin/kelolabuku"><i class="fas fa-book-open"></i> Kelola Buku</a>
            <a href="/dashboard/admin/logpeminjaman"><i class="fas fa-history"></i> Approval Requests</a>
            <a href="/dashboard/admin/ratingbuku" class="highlight"><i class="fas fa-star"></i> Rating Buku</a>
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
            <h2><i class="fas fa-star"></i> Rating Buku</h2>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Buku</th>
                    <th>Peminjam</th>
                    <th>Rating</th>
                    <th>Review</th>
                    <th>ID Peminjaman</th>
                </tr>
            </thead>
            <tbody>
                @forelse($ratings as $rating)
                <tr>
                    <td>{{ $rating->buku ? $rating->buku->judul : 'Buku tidak ditemukan' }}</td>
                    <td>{{ $rating->user ? $rating->user->nama_lengkap : 'User tidak ditemukan' }}</td>
                    <td>
                        <div class="rating-stars">
                            @for($i = 1; $i <= 5; $i++)
                                <i class="fas fa-star star {{ $i <= $rating->rating ? 'filled' : '' }}"></i>
                            @endfor
                        </div>
                    </td>
                    <td>{{ $rating->review_text ?: '-' }}</td>
                    <td>{{ $rating->id }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5">Belum ada rating yang diberikan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <!-- Pagination -->
        <div class="pagination">
            {{ $ratings->links() }}
        </div>
    </div>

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
