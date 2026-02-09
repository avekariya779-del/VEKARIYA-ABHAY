<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login Page</title>
    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            height: 100vh;
            background: url("pexels-rickyrecap-1907784.jpg") center/cover no-repeat;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-box {
            background: rgba(0,0,0,0.7);
            padding: 30px;
            width: 320px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(241, 235, 235, 0.7);
            }

        .login-box h2 {
            text-align: center;
            margin-bottom: 20px;
            color: coral;
        }

        .login-box input {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #050505;
            border-radius: 5px;
        }

        .login-box button {
            width: 100%;
            padding: 10px;
            background: #ec4806;
            border: none;
            color: white;
            font-size: 16px;
            border-radius: 5px;
            cursor: pointer;
        }

        .login-box button:hover {
            background: #f88a4b;
        }

        .login-box p {
            text-align: center;
            margin-top: 15px;
            font-size: 14px;
            color: white;
        }

        .login-box a {
            color: #667eea;
            text-decoration: none;
        }
    </style>
</head>
<body>

    <div class="login-box">
        <h2>Login</h2>
        <form>
            <input type="text" placeholder="Username" required>
            <input type="password" placeholder="Password" required>
            <button type="submit">Login</button>
        </form>
        <p>Don't have an account? <a href="register.php">Sign up</a></p>
    </div>

</body>
</html>
