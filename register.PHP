<?php
include 'koneksi.php';

if (isset($_POST['register'])) {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    mysqli_query($conn, "INSERT INTO users (username, password) VALUES ('$username', '$password')");
    header("Location: login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register</title>
<style>
/* CSS dari kamu */
.bg-hydrangea-purple { background-color: #E6E6FA; }
.bg-hydrangea-green { background-color: #F0FFF0; }
.text-hydrangea-purple { color: #9370DB; }
.border-hydrangea-purple { border: 1px solid #9370DB; }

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
    <h2 class="text-hydrangea-purple">Register</h2>
    <form method="POST">
        <input type="text" name="username" placeholder="Username" required><br><br>
        <input type="password" name="password" placeholder="Password" required><br><br>
        <button type="submit" name="register">Daftar</button>
    </form>
    <p>Sudah punya akun? <a href="login.php">Login</a></p>
</div>

</body>
</html>