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

    /* Main Content */
    .content {
      flex: 1;
      padding: 30px;
      background: #f4f6f9;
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

    /* Buku Card Grid */
    .grid-container {
      display: grid;
      grid-template-columns: repeat(5, 1fr);
      gap: 20px;
    }

    .card {
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.08);
      overflow: hidden;
      display: flex;
      flex-direction: column;
      transition: transform 0.2s ease-in-out;
    }

    .card:hover {
      transform: translateY(-5px);
    }

    .card img {
      width: 100%;
      height: 180px;
      object-fit: cover;
    }

    .card-body {
      padding: 15px;
      flex: 1;
      display: flex;
      flex-direction: column;
    }

    .card-body h3 {
      font-size: 18px;
      color: #222;
      margin: 0 0 10px;
    }

    .card-body p {
      font-size: 14px;
      color: #555;
      flex: 1;
    }

    .card-footer {
      padding: 10px 15px;
      background: #f9f9f9;
      border-top: 1px solid #eee;
      font-size: 13px;
      color: #333;
    }

    /* Pagination */
    .pagination {
      margin-top: 25px;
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
      padding: 8px 12px;
      border-radius: 6px;
      text-decoration: none;
      background: #fff;
      border: 1px solid #ddd;
      color: #007bff;
      transition: 0.2s;
    }

    .pagination a:hover {
      background: #007bff;
      color: white;
    }

    .pagination .active span {
      background: #007bff;
      color: white;
      border-radius: 6px;
      padding: 8px 12px;
    }
  </style>
</head>
<body>
  <div class="sidebar">
    <h1><i class="fa-solid fa-book" style="color:#003366;"></i>Perpustakaan PPLG</h1>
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
      <h2>Kelola Buku</h2>
      <a href="/dashboard/admin/addbuku" class="btn-add">
        <i class="fa-solid fa-plus"></i> Tambah Buku
      </a>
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
            <form method="GET" action="/dashboard/admin/hapusbuku/{{ $buku->id }}" style="display:inline;">
              <button type="submit" style="float:right; background:red; color:white; border:none; padding:5px 10px; border-radius:4px; cursor:pointer;" onclick="return confirm('Yakin ingin menghapus buku ini?')">Hapus</button>
            </form>
            <form method="GET" action="/dashboard/admin/editbuku/{{ $buku->id }}" style="display:inline;">
              <button type="submit" style="float:right; background:rgb(0, 4, 255); color:white; border:none; padding:5px 10px; border-radius:4px; cursor:pointer;" onclick="return confirm('Yakin ingin mengedit buku ini?')">Edit</button>
            </form>
          </div>
        </div>
      @endforeach
    </div>

    <!-- Pagination -->
    <!-- Removed pagination for single page display -->
  </div>
</body>
</html>
