<?php
require_once "koneksi.php";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nim     = trim($_POST['nim'] ?? "");
    $nama    = trim($_POST['nama'] ?? "");
    $jurusan = $_POST['jurusan'] ?? "";
    // ... validasi NIM, nama, jurusan (Pertemuan 10) ...
    if (empty($errors)) {
        try {
            $sql  = "INSERT INTO mahasiswa (nim, nama, jurusan) VALUES (?, ?, ?)";
            $stmt = mysqli_prepare($koneksi, $sql);
            mysqli_stmt_bind_param($stmt, "sss", $nim, $nama, $jurusan);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            header("Location: index.php?pesan=tambah");
            exit;
        } catch (mysqli_sql_exception $e) {
            if ($e->getCode() === 1062) {
                $errors[] = "NIM sudah terdaftar.";
            } else {
                error_log($e->getMessage());
                $errors[] = "Data gagal disimpan.";
            }
        }
    }
}
