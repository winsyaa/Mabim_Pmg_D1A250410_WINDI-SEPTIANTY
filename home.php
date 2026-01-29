<?php
session_start();

if(!isset($_SESSION['username'])){
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Home</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', system-ui, sans-serif;
        }

        body {
            height: 100vh;
            background: #0b0b0b; /* black */
            display: flex;
            justify-content: center;
            align-items: center;
            color: #fff;
        }

        .home-box {
            width: 360px;
            padding: 36px;
            background: #111;
            border-radius: 14px;
            border: 1px solid rgba(255, 105, 180, 0.25);
            box-shadow: 0 0 30px rgba(255, 105, 180, 0.15);
            text-align: center;
            animation: fadeIn 0.8s ease;
        }

        .home-box h2 {
            margin-bottom: 16px;
            font-weight: 600;
            letter-spacing: 1px;
            color: #ff69b4; /* pink */
        }

        .home-box p {
            font-size: 14px;
            color: #ccc;
            margin-bottom: 30px;
            line-height: 1.6;
        }

        .username {
            color: #ff69b4;
            font-weight: 600;
        }

        .btn-logout {
            display: inline-block;
            padding: 10px 26px;
            background: #ff69b4;
            color: #0b0b0b;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            letter-spacing: 1px;
            transition: 0.3s;
        }

        .btn-logout:hover {
            opacity: 0.9;
            box-shadow: 0 0 15px rgba(255, 105, 180, 0.7);
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(18px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body>

    <div class="home-box">
        <h2>WELCOME</h2>
        <p>
            Selamat datang,  
            <span class="username"><?php echo $_SESSION['username']; ?></span>
            <br>
            Kamu berhasil login ke sistem
        </p>

        <a href="logout.php" class="btn-logout">LOGOUT</a>
    </div>

</body>
</html>
