<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Kelola Buku</title>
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
      background: linear-gradient(180deg, #8e44ad 0%, #9b59b6 100%);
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

    /* Main Content */
    .content {
      flex: 1;
      margin-left: 280px;
      padding: 30px;
      background: #f8f9fa;
    }

    .content-header {
      background: linear-gradient(135deg, #ff9a9e 0%, #fecfef 100%);
      color: white;
      padding: 30px;
      border-radius: 15px;
      margin-bottom: 30px;
      box-shadow: 0 8px 25px rgba(255, 154, 158, 0.2);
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

    /* Buku Card Grid */
    .grid-container {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
      gap: 25px;
    }

    .card {
      background: white;
      border-radius: 15px;
      box-shadow: 0 8px 25px rgba(0,0,0,0.1);
      overflow: hidden;
      display: flex;
      flex-direction: column;
      transition: all 0.3s ease;
      position: relative;
    }

    .card:hover {
      transform: translateY(-8px);
      box-shadow: 0 15px 35px rgba(0,0,0,0.15);
    }

    .card img {
      width: 100%;
      height: 200px;
      object-fit: cover;
      transition: transform 0.3s ease;
    }

    .card:hover img {
      transform: scale(1.05);
    }

    .card-body {
      padding: 20px;
      flex: 1;
      display: flex;
      flex-direction: column;
    }

    .card-body h3 {
      font-size: 20px;
      color: #2c3e50;
      margin: 0 0 12px;
      font-weight: 600;
    }

    .card-body p {
      font-size: 15px;
      color: #7f8c8d;
      flex: 1;
      line-height: 1.5;
    }

    .card-footer {
      padding: 15px 20px;
      background: #f8f9fa;
      border-top: 1px solid #ecf0f1;
      font-size: 14px;
      color: #34495e;
      font-weight: 500;
    }

    .card-actions {
      display: flex;
      gap: 10px;
      padding: 15px 20px;
      background: #f8f9fa;
      border-top: 1px solid #ecf0f1;
    }

    .action-btn {
      flex: 1;
      padding: 12px;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      font-size: 14px;
      font-weight: 600;
      transition: all 0.3s ease;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 6px;
      text-decoration: none;
    }

    .reserve-btn {
      background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
      color: white;
    }

    .reserve-btn:hover {
      background: linear-gradient(135deg, #d97706 0%, #b45309 100%);
      transform: translateY(-2px);
    }

    .request-btn {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
    }

    .request-btn:hover {
      background: linear-gradient(135deg, #5a6fd8 0%, #6a5fb8 100%);
      transform: translateY(-2px);
    }

    /* Pagination */
    .pagination {
      margin-top: 40px;
      display: flex;
      justify-content: center;
      list-style: none;
      gap: 10px;
      padding: 0;
    }

    .pagination li {
      display: inline;
    }

    .pagination a {
      padding: 14px 18px;
      border-radius: 10px;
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
      border-radius: 10px;
      padding: 14px 18px;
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

      .grid-container {
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 20px;
      }

      .pagination {
        flex-wrap: wrap;
      }
    }
  </style>
</head>
<body>
  <div class="sidebar">
    <h1><i class="fas fa-book-open"></i>Guru Panel</h1>
    <div class="nav-links">
    <a href="/dashboard/guru"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
      <a href="/dashboard/guru/kelolauser"><i class="fas fa-users"></i> List User</a>
      <a href="/dashboard/guru/kelolabuku"><i class="fas fa-book-open"></i> Daftar Buku</a>
      <a href="/dashboard/guru/logpeminjaman"><i class="fas fa-history"></i> Log Peminjaman</a>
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
      <h2><i class="fas fa-book-open"></i> List Buku</h2>
    </div>

    <!-- Card Grid Buku -->
    <div class="grid-container">
      @foreach($bukus as $buku)
        <div class="card">
          <img src="{{ asset('storage/' . $buku->gambar) }}" alt="cover buku">

          <div class="card-body">
            <h3>{{ $buku->judul }}</h3>
            <p>{{ Str::limit($buku->deskripsi, 80) }}</p>
          </div>
          <div class="card-footer">
            <strong>Jenis:</strong> {{ $buku->jenis_buku }} |
            <strong>Stok:</strong> {{ $buku->stok_buku }} |
            <strong>Kondisi:</strong> {{ $buku->kondisi_buku }}
          </div>
          <div class="card-actions">
            <form method="POST" action="{{ route('reservations.store') }}" style="display: inline;">
              @csrf
              <input type="hidden" name="buku_id" value="{{ $buku->id }}">
              <button type="submit" class="action-btn reserve-btn">
                <i class="fas fa-calendar-check"></i> Reserve Book
              </button>
            </form>
            <form method="POST" action="/dashboard/guru/requestpinjam/{{ $buku->id }}" style="display: inline;">
              @csrf
              <button type="submit" class="action-btn request-btn">
                <i class="fas fa-paper-plane"></i> Request Pinjam
              </button>
            </form>
          </div>
        </div>
      @endforeach
    </div>

    <!-- Pagination -->
    <div class="pagination">
      {{ $bukus->links() }}
    </div>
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
