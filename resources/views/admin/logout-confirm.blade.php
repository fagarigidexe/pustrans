<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logout - Pusat Transportasi Andalas</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-color: #f5f5f5;
            font-family: Arial, sans-serif;
        }

        .logout-container {
            text-align: center;
            padding: 40px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .logout-container h2 {
            color: #333;
            margin-bottom: 20px;
        }

        .logout-container p {
            color: #666;
            margin-bottom: 20px;
        }

        .logout-form {
            display: none;
        }
    </style>
</head>

<body>
    <div class="logout-container">
        <h2>Sedang melakukan logout...</h2>
        <p>Anda akan dialihkan ke halaman login.</p>
    </div>

    <form action="{{ route('logout') }}" method="POST" class="logout-form" id="logoutForm">
        @csrf
    </form>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('logoutForm').submit();
        });
    </script>
</body>

</html>
