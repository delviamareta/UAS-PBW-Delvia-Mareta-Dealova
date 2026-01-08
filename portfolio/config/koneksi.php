<?php
if ($_SERVER['HTTP_HOST'] == 'localhost' || $_SERVER['HTTP_HOST'] == '127.0.0.1') {
    $conn = mysqli_connect(
        "localhost",
        "root",
        "",
        "portfolio"
    );
} else {
    $conn = mysqli_connect(
        "sql211.infinityfree.com",
        "if0_40845450",
        "N1RwDtFwHu",
        "if0_40845450_portfolio"
    );
}

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}