<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Landing Page Perpus</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            text-align: center;
        }

        h1 {
            font-size: 3rem;
            margin-bottom: 30px;
        }

        a {
            text-decoration: none;
            background-color: white;
            color: #764ba2;
            padding: 15px 30px;
            border-radius: 8px;
            font-size: 1.2rem;
            font-weight: bold;
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        a:hover {
            background-color: #764ba2;
            color: white;
        }
    </style>
</head>
<body>
    <h1>Hai, Selamat Datang di <br>Perpus Pepeelge 📚</h1>
    <a href="{{ route('login') }}">Login Dulu Ya</a>
</body>
</html>
