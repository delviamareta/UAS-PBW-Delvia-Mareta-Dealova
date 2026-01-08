<?php
session_start();
require '../config/koneksi.php';

if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}

$projects = mysqli_query($conn, "SELECT * FROM projects ORDER BY id DESC");

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];

    $img = mysqli_fetch_assoc(
        mysqli_query($conn, "SELECT image FROM projects WHERE id=$id")
    );

    if ($img['image'] && file_exists("../img/" . $img['image'])) {
        unlink("../img/" . $img['image']);
    }

    mysqli_query($conn, "DELETE FROM projects WHERE id=$id");
    header("Location: project.php");
    exit;
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Kelola Project</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

<nav class="bg-red-900 text-white px-6 py-4 flex justify-between">
    <h1 class="font-semibold">Kelola Project</h1>
    <a href="dashboard.php" class="bg-white text-red-900 px-4 py-1 rounded">
        Dashboard
    </a>
</nav>

<div class="max-w-6xl mx-auto px-6 py-10">

    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold">Daftar Project</h2>
        <a href="project_add.php"
           class="bg-red-900 text-white px-4 py-2 rounded">
            + Tambah Project
        </a>
    </div>

    <div class="bg-white rounded shadow overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-200">
                <tr>
                    <th class="p-3 text-left">Gambar</th>
                    <th class="p-3 text-left">Judul</th>
                    <th class="p-3 text-left">Deskripsi</th>
                    <th class="p-3 text-left">Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php while ($p = mysqli_fetch_assoc($projects)) : ?>
                <tr class="border-b">
                    <td class="p-3">
                        <img src="../img/<?= $p['image']; ?>"
                             class="w-20 rounded">
                    </td>
                    <td class="p-3"><?= $p['title']; ?></td>
                    <td class="p-3"><?= $p['description']; ?></td>
                    <td class="p-3">
                        <a href="project_edit.php?id=<?= $p['id']; ?>"
                           class="text-blue-600 mr-3">Edit</a>
                        <a href="?delete=<?= $p['id']; ?>"
                           onclick="return confirm('Hapus project?')"
                           class="text-red-600">Hapus</a>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>

</div>

</body>
</html>