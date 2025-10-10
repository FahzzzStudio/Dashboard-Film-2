<?php
session_start();
require "../function/function.php";
if (isset($_POST['login'])) {
    if (login($conn, $_POST)) {
        // login berhasil
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Username atau password salah!";
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body class="body-login">
    <div class="container-login">
        <?php if (isset($error)): ?>
            <p style="color: red;"><?= $error; ?></p>
        <?php endif; ?>
        <form action="home.php" method="POST" class="form-login">
            <h1>Login Admin</h1>
            <p>Login sebagai admin</p>

            <label for="username">Username</label><br>
            <input type="text" name="username" id="username" placeholder="Masukkan username" required><br><br>

            <label for="password">Password</label><br>
            <input type="password" name="password" id="password" placeholder="Masukkan password" required><br><br>

            <button class="button-login" type="submit" name="login">Login</button>
        </form>
    </div>
</body>
</html>