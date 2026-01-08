<?php
require 'config/koneksi.php';

$name = $_POST['name'];
$email = $_POST['email'];
$message = $_POST['message'];

mysqli_query($conn,
    "INSERT INTO messages (name, email, message)
     VALUES ('$name', '$email', '$message')"
);

header("Location: index.php?success=1");
exit;