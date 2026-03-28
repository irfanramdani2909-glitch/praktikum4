<?php
session_start();
include 'koneksi.php';

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $data = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
    $user = mysqli_fetch_assoc($data);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['username'] = $username;
        header("Location: dashboard.php");
    } else {
        echo "Login gagal!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<style>
.bg-hydrangea-purple { background-color: #E6E6FA; }
.bg-hydrangea-green { background-color: #F0FFF0; }
.text-hydrangea-purple { color: #9370DB; }

body {
    font-family: Arial;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}
.form-box {
    padding: 20px;
    border-radius: 10px;
    width: 300px;
}
</style>
</head>
<body class="bg-hydrangea-green">

<div class="form-box bg-hydrangea-purple">
    <h2 class="text-hydrangea-purple">Login</h2>
    <form method="POST">
        <input type="text" name="username" placeholder="Username"><br><br>
        <input type="password" name="password" placeholder="Password"><br><br>
        <button type="submit" name="login">Login</button>
    </form>
    <p>Belum punya akun? <a href="register.php">Daftar</a></p>
</div>

</body>
</html>