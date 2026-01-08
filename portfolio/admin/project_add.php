<?php
session_start();
require '../config/koneksi.php';

if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}

if (isset($_POST['submit'])) {
    $title = $_POST['title'];
    $description = $_POST['description'];

    $imageName = $_FILES['image']['name'];
    $tmpName   = $_FILES['image']['tmp_name'];

    $folder = "../img/";
    move_uploaded_file($tmpName, $folder . $imageName);

    mysqli_query($conn, "
        INSERT INTO projects (title, description, image)
        VALUES ('$title', '$description', '$imageName')
    ");

    header("Location: project.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tambah Project</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

<div class="max-w-xl mx-auto mt-10 bg-white p-8 rounded shadow">
    <h1 class="text-2xl font-bold mb-6 text-center">Tambah Project</h1>

    <form method="POST" enctype="multipart/form-data">
        <div class="mb-4">
            <label class="block mb-1">Judul Project</label>
            <input type="text" name="title" class="w-full border p-2 rounded" required>
        </div>

        <div class="mb-4">
            <label class="block mb-1">Deskripsi</label>
            <input type="text" name="description" class="w-full border p-2 rounded" required>
        </div>

        <div class="mb-6">
            <label class="block mb-1">Gambar Project</label>
            <input type="file" name="image" required>
        </div>

        <div class="flex justify-between">
            <a href="project.php"
               class="px-4 py-2 bg-gray-400 text-white rounded">
                Kembali
            </a>

            <button type="submit" name="submit"
                    class="px-6 py-2 bg-red-900 text-white rounded">
                Simpan
            </button>
        </div>
    </form>
</div>

</body>
</html>