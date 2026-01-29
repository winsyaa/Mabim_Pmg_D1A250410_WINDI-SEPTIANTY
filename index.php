<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Database</title>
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

        .login-box {
            width: 320px;
            padding: 32px;
            background: #111;
            border-radius: 14px;
            border: 1px solid rgba(255, 105, 180, 0.25);
            box-shadow: 0 0 30px rgba(255, 105, 180, 0.15);
        }

        .login-box h2 {
            text-align: center;
            margin-bottom: 28px;
            font-weight: 600;
            letter-spacing: 1px;
            color: #ff69b4; /* pink */
        }

        .login-box label {
            font-size: 12px;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: #bbb;
            margin-bottom: 6px;
            display: block;
        }

        .login-box input {
            width: 100%;
            padding: 10px 12px;
            margin-bottom: 20px;
            background: #0b0b0b;
            border: 1px solid #333;
            border-radius: 8px;
            color: #fff;
            font-size: 14px;
            transition: 0.3s;
        }

        .login-box input:focus {
            outline: none;
            border-color: #ff69b4;
            box-shadow: 0 0 8px rgba(255, 105, 180, 0.6);
        }

        .login-box button {
            width: 100%;
            padding: 10px;
            background: #ff69b4;
            border: none;
            border-radius: 8px;
            color: #0b0b0b;
            font-weight: 600;
            letter-spacing: 1px;
            cursor: pointer;
            transition: 0.3s;
        }

        .login-box button:hover {
            opacity: 0.9;
            box-shadow: 0 0 15px rgba(255, 105, 180, 0.7);
        }
    </style>
</head>
<body>

    <div class="login-box">
        <h2>LOGIN 👩🏻‍💻</h2>

        <form action="proses.php" method="POST">
            <label>Username👤</label>
            <input type="text" name="username" required>

            <label>Password🔐</label>
            <input type="password" name="password" required>

            <button type="submit" name="login">ENTER</button>
        </form>
    </div>

</body>
</html>
