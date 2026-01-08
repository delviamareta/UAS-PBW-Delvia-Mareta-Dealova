<?php
session_start();
require '../config/koneksi.php';

if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}

$messages = mysqli_query($conn, "SELECT * FROM messages ORDER BY id DESC");

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Pesan Masuk</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

<nav class="bg-red-900 text-white px-6 py-4 flex justify-between">
    <h1 class="font-semibold">Pesan Masuk</h1>
    <a href="dashboard.php" class="bg-white text-red-900 px-4 py-1 rounded">
        Dashboard
    </a>
</nav>

<div class="max-w-6xl mx-auto px-6 py-10">

    <h2 class="text-2xl font-bold mb-6">Daftar Pesan</h2>

    <div class="bg-white rounded shadow overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-200">
                <tr>
                    <th class="p-3 text-left">Nama</th>
                    <th class="p-3 text-left">Email</th>
                    <th class="p-3 text-left">Pesan</th>
                    <th class="p-3 text-left">Tanggal</th>
                </tr>
            </thead>
            <tbody>
            <?php while ($m = mysqli_fetch_assoc($messages)) : ?>
                <tr class="border-b">
                    <td class="p-3"><?= $m['name']; ?></td>
                    <td class="p-3"><?= $m['email']; ?></td>
                    <td class="p-3"><?= $m['message']; ?></td>
                    <td class="p-3 text-sm text-gray-500">
                        <?= date('d M Y', strtotime($m['created_at'])); ?>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>

</div>

</body>
</html>