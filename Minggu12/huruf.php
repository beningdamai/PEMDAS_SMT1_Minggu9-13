<?php
$f = fopen("huruf.txt", "r");   // isi file: ABCDEF
echo fread($f, 3);              // ABC
echo fread($f, 2);              // DE
echo ftell($f);                 // 5 (posisi pointer)
rewind($f);                     // pointer kembali ke awal
echo fread($f, 3);              // ABC
fclose($f);                     // tutup file
?>