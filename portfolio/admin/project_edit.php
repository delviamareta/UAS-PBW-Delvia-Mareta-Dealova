<?php
session_start();
require '../config/koneksi.php';

if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}

$id = $_GET['id'] ?? 0;

$data = mysqli_query($conn, "SELECT * FROM projects WHERE id = $id");
$project = mysqli_fetch_assoc($data);

if (!$project) {
    echo "Project tidak ditemukan";
    exit;
}

if (isset($_POST['update'])) {
    $title = htmlspecialchars($_POST['title']);
    $desc  = htmlspecialchars($_POST['description']);

    if ($_FILES['image']['name']) {
        $imageName = time() . "_" . $_FILES['image']['name'];
        move_uploaded_file(
            $_FILES['image']['tmp_name'],
            "../img/" . $imageName
        );

        if ($project['image'] && file_exists("../img/" . $project['image'])) {
            unlink("../img/" . $project['image']);
        }

    } else {
        $imageName = $project['image'];
    }

    mysqli_query($conn,
        "UPDATE projects SET
            title='$title',
            description='$desc',
            image='$imageName'
         WHERE id=$id"
    );

    header("Location: project.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Project</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen">

<nav class="bg-red-900 text-white px-6 py-4 flex justify-between">
    <h1 class="font-semibold">Edit Project</h1>
    <a href="project.php" class="bg-white text-red-900 px-4 py-1 rounded">
        Kembali
    </a>
</nav>

<div class="max-w-xl mx-auto px-6 py-10">

    <div class="bg-white p-6 rounded-xl shadow">

        <form method="POST" enctype="multipart/form-data">

            <div class="mb-4">
                <label class="block text-sm mb-1">Judul Project</label>
                <input type="text" name="title"
                       value="<?= $project['title']; ?>"
                       class="w-full border px-3 py-2 rounded" required>
            </div>

            <div class="mb-4">
                <label class="block text-sm mb-1">Deskripsi</label>
                <input type="text" name="description"
                       value="<?= $project['description']; ?>"
                       class="w-full border px-3 py-2 rounded" required>
            </div>

            <div class="mb-4">
                <label class="block text-sm mb-1">Gambar</label>
                <img src="../img/<?= $project['image']; ?>"
                     class="w-32 mb-2 rounded">
                <input type="file" name="image" class="w-full">
                <small class="text-gray-500">
                    Kosongkan jika tidak ingin mengganti gambar
                </small>
            </div>

            <button type="submit" name="update"
                    class="bg-red-900 text-white px-4 py-2 rounded w-full">
                Update Project
            </button>

        </form>

    </div>

</div>

</body>
</html>