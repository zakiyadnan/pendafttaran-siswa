<?php
session_start();
require_once '../config/db.php';

// Cek apakah sudah login
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header("Location: data.php");
    exit;
}

// Registrasi admin
if (isset($_POST['register'])) {
    $username = trim($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("SELECT id FROM admin WHERE username=?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $error = "Username sudah digunakan.";
    } else {
        $stmt = $conn->prepare("INSERT INTO admin (username, password) VALUES (?, ?)");
        $stmt->bind_param("ss", $username, $password);
        if ($stmt->execute()) {
            $success = "Registrasi berhasil, silakan login.";
        } else {
            $error = "Gagal registrasi.";
        }
    }
}

// Login admin
if (isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM admin WHERE username=?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $admin = $stmt->get_result()->fetch_assoc();

    if ($admin && password_verify($password, $admin['password'])) {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_username'] = $admin['username'];
        header("Location: data.php");
        exit;
    } else {
        $error = "Username atau password salah.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login / Registrasi Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(to right, #6a11cb, #2575fc);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .box {
            background: white;
            padding: 30px;
            border-radius: 10px;
            width: 350px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }
        input[type=text], input[type=password] {
            width: 100%;
            padding: 12px;
            margin: 8px 0 15px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }
        button {
            width: 100%;
            padding: 12px;
            background: #2575fc;
            border: none;
            border-radius: 6px;
            color: white;
            font-size: 16px;
            cursor: pointer;
        }
        button:hover {
            background: #1a5ed6;
        }
        .msg {
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 5px;
            text-align: center;
        }
        .error { background: #f8d7da; color: #721c24; }
        .success { background: #d4edda; color: #155724; }
        .tab {
            display: flex;
            justify-content: center;
            margin-bottom: 15px;
        }
        .tab button {
            flex: 1;
            background: #f1f1f1;
            border: none;
            padding: 10px;
            cursor: pointer;
            font-weight: bold;
        }
        .tab button.active {
            background: #2575fc;
            color: white;
        }
        .form-box { display: none; }
        .form-box.active { display: block; }
    </style>
    <script>
        function showForm(formId) {
            document.querySelectorAll(".form-box").forEach(f => f.classList.remove("active"));
            document.querySelectorAll(".tab button").forEach(b => b.classList.remove("active"));
            document.getElementById(formId).classList.add("active");
            document.getElementById("btn-" + formId).classList.add("active");
        }
    </script>
</head>
<body>
<div class="box">
    <?php if (!empty($error)): ?>
        <div class="msg error"><?= $error ?></div>
    <?php endif; ?>
    <?php if (!empty($success)): ?>
        <div class="msg success"><?= $success ?></div>
    <?php endif; ?>

    <div class="tab">
        <button id="btn-loginForm" class="active" onclick="showForm('loginForm')">Login</button>
        <button id="btn-registerForm" onclick="showForm('registerForm')">Registrasi</button>
    </div>

    <div id="loginForm" class="form-box active">
        <h2>Login Admin</h2>
        <form method="post">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="login">Login</button>
        </form>
    </div>

    <div id="registerForm" class="form-box">
        <h2>Registrasi Admin</h2>
        <form method="post">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="register">Daftar Admin</button>
        </form>
    </div>
</div>
</body>
</html>
