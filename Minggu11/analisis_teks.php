<?php
// 1. rapikan dan validasi
$teks = trim($_POST['teks'] ?? "");
if ($teks === "") {
    $errors[] = "Teks wajib diisi.";
} elseif (mb_strlen($teks) > 200) {
    $errors[] = "Teks maksimal 200 karakter.";
}
$m = filter_var($mulai, FILTER_VALIDATE_INT, $opsiMulai);
$p = filter_var($panjang, FILTER_VALIDATE_INT, $opsiPanjang);
 
// 2. bila tidak ada error, olah teks
$hasil = [
    "Jumlah byte (strlen)"        => strlen($teks),
    "Jumlah karakter (mb_strlen)" => mb_strlen($teks),
    "Huruf besar (strtoupper)"    => strtoupper($teks),
    "Huruf kecil (strtolower)"    => strtolower($teks),
    "Potongan (substr)"           => substr($teks, $m, $p),
];
