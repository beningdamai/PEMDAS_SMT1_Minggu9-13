<?php
require_once "koneksi.php";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // ... ambil dan validasi input seperti tambah.php ...
 
    if (empty($errors)) {
        // di berkas lengkap dibungkus try/catch seperti tambah.php
        $sql  = "UPDATE mahasiswa SET nim = ?, nama = ?, jurusan = ? WHERE id = ?";
        $stmt = mysqli_prepare($koneksi, $sql);
        mysqli_stmt_bind_param($stmt, "sssi", $nim, $nama, $jurusan, $id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
 
        header("Location: index.php?pesan=ubah");
        exit;
    }
}
