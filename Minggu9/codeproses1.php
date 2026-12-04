<?php
// Proses data dari form   
$nama = $_POST['nama'];
$umur = $_POST['umur'];
$email = $_POST['email'];

echo "<h2>Data yang Dikirim:</h2>";
echo "Nama: " . $nama . "<br>";
echo "Umur: " . $umur . "<br>";
echo "Email: " . $email . "<br>";

if ($umur >= 17) {
    echo "Status: Dewasa";
} else {
    echo "Status: Belum Dewasa";
}