<?php
function bersihkan ($data) {
    return htmlspecialchars(trim($data));
}

$error = [] ;
$nama = $email == "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = bersihkan($_POST['nama']);
    $email = bersihkan($_POST['email']);

    if (empty($nama)) {
        $error[] = "Nama harus diisi";
    }

    if (empty($email)) {
        $error[] = "Email harus diisi";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error[] = "Format email tidak valid";
    }
}