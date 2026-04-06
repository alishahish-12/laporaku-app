<?php
include "config.php";

$judul = $_POST['judul'];
$deskripsi = $_POST['deskripsi'];
$tanggal = date("Y-m-d");

mysqli_query($conn,
"INSERT INTO laporan VALUES(NULL,'$judul','$deskripsi','$tanggal')"
);

header("Location: dashboard.html");
?>