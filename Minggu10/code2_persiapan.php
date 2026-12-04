<?php
function err($errors, $k) {
    if (isset($errors[$k])) {
        return "<small style='color:red'>" . $errors[$k] . "</small>";

    }
    return "";
}

$daftarGender = ["Laki-laki", "Perempuan"];
$daftarSesi = ["pagi", "siang", "malam"];

$errors = [];
$sukses = false;
$nama = $email = $web =$gender = $sesi = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama']);
    $email = trim($_POST['email']);
    $web = trim($_POST['web']);
    $gender = $_POST['gender'] ?? "";
    $sesi = $_POST['sesi'] ?? "";

    if (empty($nama)) {
        $errors['nama'] = "Nama harus diisi";
    }

    if (empty($email)) {
        $errors['email'] = "Email harus diisi";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Format email tidak valid";
    }

    if (empty($web)) {
        $errors['web'] = "Website harus diisi";
    } elseif (!filter_var($web, FILTER_VALIDATE_URL)) {
        $errors['web'] = "Format website tidak valid";
    }

    if (empty($gender)) {
        $errors['gender'] = "Gender harus dipilih";
    }

    if (empty($sesi)) {
        $errors['sesi'] = "Sesi harus dipilih";
    }

    if (count($errors) === 0) {
        $sukses = true;
    }
}
echo "<pre>";
var_dump($errors);
echo "</pre>";
var_dump($sukses);

?>
