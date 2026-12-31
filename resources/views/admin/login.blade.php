<!DOCTYPE html>
<html>

<head>
    <title>Login Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        body {
            font-family: Arial;
            background: #0f172a;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .box {
            background: white;
            padding: 30px;
            width: 320px;
            border-radius: 10px;
        }

        input {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
        }

        button {
            width: 100%;
            padding: 10px;
            background: #2563eb;
            color: white;
            border: none;
        }
    </style>

</head>

<body>

    <div class="box">

        <h2>LOGIN ADMIN</h2>

        @if (session('error'))
            <p style="color:red">{{ session('error') }}</p>
        @endif

        <form method="POST" action="{{ route('login.proses') }}">
            @csrf

            <input type="text" name="username" placeholder="Username">
            <input type="password" name="password" placeholder="Password">

            <button type="submit">LOGIN</button>

        </form>
        <br>
        <a href="{{ route('home') }}">kembali</a>
    </div>

</body>

</html>
