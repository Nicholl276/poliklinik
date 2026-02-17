<?php
session_start();
include "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $sql = "SELECT * FROM Login WHERE username='$username' AND password='$password'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $data = mysqli_fetch_assoc($result);
        $_SESSION['user'] = $data['username'];
        header("Location: index.php");
        exit;
    } else {
        $error = "❌ Login gagal! Username atau password salah.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Poliklinik</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'DM sans', sans-serif;
            background: linear-gradient(135deg, #002fffff, #6881ffff);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-card {
            background: white;
            padding: 40px 30px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            width: 350px;
            text-align: center;
        }

        .login-card h2 {
            margin-bottom: 30px;
            color: #333;
            font-weight: 700;
        }

        .form-control {
            border-radius: 10px;
            margin-bottom: 20px;
            padding: 10px 15px;
        }

        .btn-login {
            width: 100%;
            padding: 10px;
            border-radius: 10px;
            background: #002fffff;
            color: white;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-login:hover {
            background: #6d87fdff;
        }

        .error-msg {
            color: #e74c3c;
            margin-top: 15px;
            font-weight: 500;
        }

        .logo {
            width: 80px;
            height: 80px;
            margin-bottom: 15px;
            border-radius: 50%;
            object-fit: cover;
        }
    </style>
</head>

<body>

    <div class="login-card">
        <img src="img/poliklinik.png" alt="Logo Poliklinik" class="logo">
        <h2>Login</h2>
        <form method="POST" action="">
            <input type="text" name="username" placeholder="Username" class="form-control" required>
            <input type="password" name="password" placeholder="Password" class="form-control" required>
            <button type="submit" class="btn btn-login">Login</button>
        </form>
        <?php if (!empty($error)) echo "<p class='error-msg'>$error</p>"; ?>
    </div>

</body>

</html>
