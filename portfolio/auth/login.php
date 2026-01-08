<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);   
session_start();    

require '../config/koneksi.php';

if (isset($_POST['login'])) {
    $username = $_POST['username'];     
    $password = $_POST['password'];

    $query = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
    $data = mysqli_fetch_assoc($query); 

    if ($data && password_verify($password, $data['password'])) {   
        $_SESSION['login'] = true;
        header("Location: ../admin/dashboard.php");     
        exit;
    } else {
        $error = "Username atau password salah";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex justify-center items-center min-h-screen">

    <form method="POST" class="bg-white p-8 rounded shadow-md w-80">
        <h2 class="text-xl font-bold mb-4 text-center">Login Admin</h2>

        <?php if (isset($error)) : ?>
            <p class="text-red-500 text-sm mb-3"><?= $error; ?></p>
        <?php endif; ?>

        <input type="text" name="username" placeholder="Username"
               class="w-full mb-3 p-2 border rounded" required>

        <input type="password" name="password" placeholder="Password"
               class="w-full mb-3 p-2 border rounded" required>

        <button type="submit" name="login"
                class="w-full bg-red-900 text-white py-2 rounded">
            Login
        </button>
    </form>

</body>
</html>