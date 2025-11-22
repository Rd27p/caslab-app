<!DOCTYPE html>
<html>
<head>
    <title>Login Sederhana</title>

    <style>
        body {
            background: #222;
            font-family: Arial;
            color: white;
            padding-top: 100px;
            text-align: center;
        }
        .box {
            width: 300px;
            padding: 20px;
            margin: auto;
            background: rgba(255,255,255,0.1);
            border-radius: 10px;
            backdrop-filter: blur(10px);
        }
        input {
            width: 90%;
            padding: 8px;
            margin: 10px 0;
            border-radius: 6px;
            border: none;
        }
        button {
            padding: 8px 20px;
            border: none;
            border-radius: 6px;
            background: #4CAF50;
            color: white;
            cursor: pointer;
        }
    </style>
</head>
<body>

<div class="box">
    <h2>Login</h2>

    @if (session('error'))
        <p style="color: red;">{{ session('error') }}</p>
    @endif

    <form action="{{ route('login.process') }}" method="POST">
        @csrf
        
        <input type="text" name="username" placeholder="Username">
        <input type="password" name="password" placeholder="Password">

        <button type="submit">Login</button>
    </form>
</div>

</body>
</html>
