<?php
session_start();
require '../config/koneksi.php';

if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}

$projectCount = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM projects"));
$messageCount = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM messages"));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen">

<nav class="bg-red-900 text-white px-6 py-4 flex justify-between items-center">
    <h1 class="text-lg font-semibold">Admin Dashboard</h1>
    <a href="/portfolio/auth/logout.php" 
        class="bg-white text-red-900 px-4 py-1 rounded hover:bg-gray-200">
        Logout
    </a>
</nav>

<div class="max-w-6xl mx-auto px-6 py-10">

    <div class="mb-10">
        <h2 class="text-2xl font-bold mb-2">Selamat Datang!</h2>
        <p class="text-gray-600">
            Kelola data project dan pesan dari website portofolio.
        </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-10">

        <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
            <h3 class="text-gray-500 text-sm">Total Project</h3>
            <p class="text-4xl font-bold text-red-900 mt-2">
                <?= $projectCount; ?>
            </p>
        </div>

        <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
            <h3 class="text-gray-500 text-sm">Pesan Masuk</h3>
            <p class="text-4xl font-bold text-red-900 mt-2">
                <?= $messageCount; ?>
            </p>
        </div>

    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        <a href="project.php"
           class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition block">
            <h3 class="text-xl font-semibold mb-2">Kelola Project</h3>
            <p class="text-gray-600 text-sm">
                Tambah, edit, dan hapus project portofolio.
            </p>
        </a>

        <a href="message.php"
           class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition block">
            <h3 class="text-xl font-semibold mb-2">Pesan Masuk</h3>
            <p class="text-gray-600 text-sm">
                Lihat pesan dari pengunjung website.
            </p>
        </a>

    </div>
</div>

</body>
</html>