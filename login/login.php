<?php
session_start();
include "koneksi.php";

$error = false;

if (isset($_POST['email'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email' AND password='$password'";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $_SESSION['login'] = true;
        header("Location: index.php");
        exit;
    } else {
        $error = true;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="login.css">
</head>
<body>

<div class="sign_in">
    <h1>Login</h1>

    <form method="post">
        <input type="email" name="email" placeholder="Email" class="input-text" required><br>
        <input type="password" name="password" placeholder="Password" class="input-text" required><br>

        <?php if ($error) echo "<small style='color:white'>Login gagal</small>"; ?>

        <br>
        <button class="tombol">Login</button>
    </form>

    <p style="color:white;">
        Belum punya akun? <a href="register.php" style="color:yellow;">Daftar</a>
    </p>
</div>

</body>
</html>