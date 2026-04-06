<?php
include "koneksi.php";

$error = false;

if (isset($_POST['email'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $cek = $conn->query("SELECT * FROM users WHERE email='$email'");

    if ($cek->num_rows > 0) {
        $error = true;
    } else {
        $conn->query("INSERT INTO users (email, password) VALUES ('$email', '$password')");
        header("Location: login.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="login.css">
</head>
<body>

<div class="sign_in">
    <h1>Register</h1>

    <form method="post">
        <input type="email" name="email" placeholder="Email" class="input-text" required><br>
        <input type="password" name="password" placeholder="Password" class="input-text" required><br>

        <?php if ($error) echo "<small style='color:white'>Email sudah ada</small>"; ?>

        <br>
        <button class="tombol">Daftar</button>
    </form>

    <p style="color:white;">
        Sudah punya akun? <a href="login.php" style="color:yellow;">Login</a>
    </p>
</div>

</body>
</html>