<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Kelola User</title>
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
            padding: 40px;
            background: #f4f6f9;
        }

        .content h2 {
            margin-bottom: 30px;
            color: #003366;
            font-size: 26px;
        }

        /* Big Buttons */
        .button-container {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }

        .big-btn {
            flex: 1;
            min-width: 200px;
            background: #003366;
            color: #fff;
            text-decoration: none;
            font-size: 18px;
            font-weight: bold;
            padding: 20px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        .big-btn:hover {
            background: #0ff;
            color: #000;
            transform: translateY(-3px);
            box-shadow: 0 8px 16px rgba(0,0,0,0.2);
        }

        .big-btn i {
            font-size: 22px;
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
        <h2>Kelola User</h2>
        <div class="button-container">
            <a href="/dashboard/admin/kelolaadmin" class="big-btn">
                <i class="fa-solid fa-user-shield"></i> Admin
            </a>
            <a href="/dashboard/admin/kelolaguru" class="big-btn">
                <i class="fa-solid fa-chalkboard-teacher"></i> Guru
            </a>
            <a href="/dashboard/admin/kelolasiswa" class="big-btn">
                <i class="fa-solid fa-user-graduate"></i> Siswa
            </a>
        </div>
    </div>
    @if (session('success'))
        <script>
            alert('{{ session('success') }}');
        </script>
    @endif

</body>
</html>
