<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Lihat Buku</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: #f3f6fc;
      min-height: 100vh;
      display: flex;
    }

    /* Sidebar */
    .sidebar {
      width: 260px;
      background: linear-gradient(180deg, #3b82f6 0%, #60a5fa 100%);
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      box-shadow: 2px 0 15px rgba(0, 0, 0, 0.05);
      position: fixed;
      left: 0;
      top: 0;
    }

    .sidebar h1 {
      color: white;
      background: rgba(255,255,255,0.1);
      padding: 22px 20px;
      margin: 0;
      font-size: 22px;
      text-align: center;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
      border-bottom: 1px solid rgba(255,255,255,0.15);
    }

    .sidebar h1 i {
      color: #facc15;
    }

    .nav-links {
      flex: 1;
      padding-top: 15px;
    }

    .nav-links a {
      display: flex;
      align-items: center;
      gap: 12px;
      color: #e0f2fe;
      text-decoration: none;
      padding: 14px 25px;
      transition: all 0.3s ease;
      border-left: 3px solid transparent;
    }

    .nav-links a:hover {
      background: rgba(255,255,255,0.15);
      color: #fff;
      border-left-color: #facc15;
      transform: translateX(5px);
    }

    .logout-container {
      padding: 25px;
      margin-top: auto;
      border-top: 1px solid rgba(255,255,255,0.1);
    }

    .logout-container button {
      width: 100%;
      padding: 12px;
      background: white;
      color: #2563eb;
      font-weight: 600;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      transition: all 0.3s ease;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 6px;
    }

    .logout-container button:hover {
      background: #eff6ff;
      transform: translateY(-2px);
    }

    /* Content */
    .content {
      flex: 1;
      margin-left: 260px;
      padding: 30px;
    }

    .content-header {
      background: linear-gradient(135deg, #60a5fa 0%, #93c5fd 100%);
      color: white;
      padding: 28px;
      border-radius: 12px;
      margin-bottom: 25px;
      box-shadow: 0 8px 20px rgba(96,165,250,0.25);
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .content-header h2 {
      font-size: 28px;
      font-weight: 700;
      margin: 0;
    }

    /* Buku Grid */
    .grid-container {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
      gap: 25px;
    }

    .card {
      background: white;
      border-radius: 12px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.07);
      overflow: hidden;
      display: flex;
      flex-direction: column;
      transition: all 0.3s ease;
    }

    .card:hover {
      transform: translateY(-6px);
      box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }

    .card img {
      width: 100%;
      height: 200px;
      object-fit: cover;
      border-bottom: 1px solid #e5e7eb;
    }

    .card-body {
      padding: 18px;
      flex: 1;
    }

    .card-body h3 {
      font-size: 18px;
      color: #1e3a8a;
      margin-bottom: 8px;
    }

    .card-body p {
      font-size: 14px;
      color: #475569;
      line-height: 1.5;
    }

    .card-footer {
      padding: 12px 18px;
      background: #f9fafb;
      border-top: 1px solid #e5e7eb;
      font-size: 13px;
      color: #334155;
    }

    .card-actions {
      display: flex;
      gap: 8px;
      padding: 14px 18px;
      background: #f9fafb;
      border-top: 1px solid #e5e7eb;
    }

    .action-btn {
      flex: 1;
      padding: 10px;
      border: none;
      border-radius: 8px;
      font-size: 14px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s ease;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 6px;
    }

    .reserve-btn {
      background: linear-gradient(135deg, #38bdf8 0%, #0ea5e9 100%);
      color: white;
    }

    .reserve-btn:hover {
      background: linear-gradient(135deg, #0ea5e9 0%, #0369a1 100%);
    }

    .request-btn {
      background: linear-gradient(135deg, #3b82f6 0%, #60a5fa 100%);
      color: white;
    }

    .request-btn:hover {
      background: linear-gradient(135deg, #2563eb 0%, #3b82f6 100%);
    }

    /* Pagination */
    .pagination {
      margin-top: 35px;
      display: flex;
      justify-content: center;
      gap: 10px;
      list-style: none;
    }

    .pagination a, .pagination span {
      padding: 10px 16px;
      border-radius: 8px;
      text-decoration: none;
      border: 2px solid #e5e7eb;
      color: #3b82f6;
      background: white;
      font-weight: 500;
      transition: all 0.3s ease;
    }

    .pagination a:hover {
      background: #3b82f6;
      color: white;
      box-shadow: 0 4px 12px rgba(59,130,246,0.3);
    }

    .pagination .active span {
      background: linear-gradient(135deg, #3b82f6 0%, #60a5fa 100%);
      color: white;
      border: none;
    }
  </style>
</head>
<body>
  <div class="sidebar">
    <h1><i class="fas fa-book-open"></i>Siswa Panel</h1>
    <div class="nav-links">
      <a href="/dashboard/siswa"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
      <a href="/dashboard/siswa/kelolauser"><i class="fas fa-users"></i> Daftar Pengguna</a>
      <a href="/dashboard/siswa/kelolabuku"><i class="fas fa-book-open"></i> Daftar Buku</a>
      <a href="/dashboard/siswa/logpeminjaman"><i class="fas fa-history"></i> Log Peminjaman</a>
    </div>
    <div class="logout-container">
      <button onclick="confirmLogout()">
        <i class="fas fa-sign-out-alt"></i> Keluar
      </button>
    </div>
  </div>

  <div class="content">
    <div class="content-header">
      <i class="fas fa-book-open"></i>
      <h2>Daftar Buku</h2>
    </div>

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
                <i class="fas fa-calendar-check"></i> Reservasi
              </button>
            </form>
            <form method="POST" action="/dashboard/siswa/requestpinjam/{{ $buku->id }}" style="display: inline;">
              @csrf
              <button type="submit" class="action-btn request-btn">
                <i class="fas fa-paper-plane"></i> Pinjam
              </button>
            </form>
          </div>
        </div>
      @endforeach
    </div>

    <div class="pagination">
      {{ $bukus->links() }}
    </div>
  </div>

  @if (session('error'))
    <script>alert("{{ session('error') }}");</script>
  @endif

  <script>
    function confirmLogout() {
      if (confirm('Yakin ingin keluar?')) {
        document.querySelector('form[action="{{ route("logout") }}"]').submit();
      }
    }
  </script>

  <form method="POST" action="{{ route('logout') }}" style="display:none;">
    @csrf
  </form>
</body>
</html>
