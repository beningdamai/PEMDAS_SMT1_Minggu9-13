<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama   = trim($_POST['nama'] ?? "");
    $email  = trim($_POST['email'] ?? "");
    $umur   = trim($_POST['umur'] ?? "");
    $web    = trim($_POST['web'] ?? "");
    $gender = $_POST['gender'] ?? "";
    $sesi   = $_POST['sesi'] ?? "";
    $setuju = isset($_POST['setuju']);
    // ... aturan validasi di slide berikut
}
 ?>