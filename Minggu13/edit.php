<?php
require_once "koneksi.php";
$id = filter_var($_GET['id'] ?? $_POST['id'] ?? "", FILTER_VALIDATE_INT);
if ($id === false) {
    exit("ID tidak valid.");
}
 
// ambil data lama untuk mengisi form
$sql  = "SELECT nim, nama, jurusan FROM mahasiswa WHERE id = ?";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
 
if ($data === null) {
    exit("Data tidak ditemukan.");
}
