<?php
$nama   = "Budi Santoso";
$kota   = 'Jakarta';
$kosong = "";
 
var_dump($nama);
// string(12) "Budi Santoso"
 
var_dump($kosong);
// string(0) ""

//kutip tunggal
$nama = "Budi";
echo 'Halo $nama\n';
// Halo $nama\n

//kutip ganda
$nama = "Budi";
echo "Halo $nama!";
// Halo Budi!

$p = "Pemrograman";
echo $p[0];        // P   (karakter pertama)
echo $p[-1];       // n   (karakter terakhir)
echo strlen($p);   // 11  (jumlah byte)

$nama = "budi";
$nama = strtoupper($nama);
echo $nama;
// BUDI
