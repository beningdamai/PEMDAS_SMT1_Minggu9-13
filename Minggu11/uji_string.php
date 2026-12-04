<?php
function uji($nama, $aktual, $harapan) {
    return [
        "nama"    => $nama,
        "aktual"  => var_export($aktual, true),
        "harapan" => var_export($harapan, true),
        "lulus"   => $aktual === $harapan,
    ];
}
 
$hasil = [
    uji("strlen",     strlen("Pemrograman"),    11),
    uji("strtoupper", strtoupper("php dasar"),  "PHP DASAR"),
    uji("strtolower", strtolower("PHP DASAR"),  "php dasar"),
    uji("substr",     substr("Pemrograman", 0, 4), "Pemr"),
    uji("strlen UTF-8", strlen("Café"),         4),
    // ... 5 pengujian lain di file lengkap
];
