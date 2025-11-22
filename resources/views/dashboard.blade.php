<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>

    <style>
        body {
            margin: 0;
            font-family: Arial;
            background: #eee;
            padding-top: 90px; /* Agar konten tidak tertutup navbar */
        }

        /* NAVBAR GLASSMORPHISM */
        .navbar {
            width: 100%;
            padding: 20px 50px;   /* <-- sama dengan content agar sejajar */

            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);

            border-bottom: 1px solid rgba(255, 255, 255, 0.3);

            display: flex;
            justify-content: space-between;
            align-items: center;

            position: fixed;
            top: 0;
            left: 0;
            box-sizing: border-box;
        }

        .navbar .logo {
            font-size: 24px;
            font-weight: bold;
            color: #333;
        }

        .navbar a {
            text-decoration: none;
            color: #333;
            margin-left: 20px;
            font-size: 18px;
            font-weight: 500;
            transition: 0.3s;
            padding: 6px 12px;
            border-radius: 10px;
        }

        .navbar a:hover {
            background: rgba(255, 255, 255, 0.3);
        }

        /* CONTENT */
        .content {
            padding: 20px 50px;  /* <-- disamakan 50px dengan navbar */
        }

    </style>
</head>
<body>

    <!-- NAVBAR -->
    <div class="navbar">
        <div class="logo">MyApp</div>

        <div>
            <a href="/dashboard">Dashboard</a>
            <a href="#">Menu1</a>
            <a href="#">Menu2</a>
            <a href="/logout" style="color:red; font-weight:bold;">Logout</a>
        </div>
    </div>

    <!-- CONTENT -->
    <div class="content">
        <h1>Halo, {{ $username }}</h1>
        <p>Selamat datang di dashboard sederhana!</p>
    </div>

</body>
</html>
