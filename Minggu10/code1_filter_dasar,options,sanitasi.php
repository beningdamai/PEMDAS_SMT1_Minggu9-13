<?php
//filter email untuk email
var_dump(filter_var("bening@kampus.ac.id", FILTER_VALIDATE_EMAIL));
echo "<br>";
var_dump(filter_var("bening@", FILTER_VALIDATE_EMAIL));
echo "<br>";

//filter int untuk bilangan bulat
var_dump(filter_var("25", FILTER_VALIDATE_INT));
echo "<br>";
var_dump(filter_var("25.5", FILTER_VALIDATE_INT)); 
echo "<br>";
var_dump(filter_var("0", FILTER_VALIDATE_INT));

//filter float untuk bilangan desimal
var_dump(filter_var("258.5", FILTER_VALIDATE_FLOAT));
echo "<br>";

//filterr validate URL untuk url
var_dump(filter_var("http://php.net", FILTER_VALIDATE_URL));
echo "<br>";
var_dump(filter_var("php.net", FILTER_VALIDATE_URL));
echo "<br>";

//filter validate boolean untuk boolean true/false
$opsi = ["options" => [
  "default" => "tidak valid",
  "flags" => FILTER_NULL_ON_FAILURE,
]];
var_dump(filter_var("true", FILTER_VALIDATE_BOOLEAN, $opsi));
echo "<br>";
var_dump(filter_var("false", FILTER_VALIDATE_BOOLEAN, $opsi));
echo "<br>";

//filter validate IP untuk ip address
var_dump(filter_var("192.168.1.1", FILTER_VALIDATE_IP));
echo "<br>";
var_dump(filter_var("invalid_ip", FILTER_VALIDATE_IP));
echo "<br>";

//filter validate regexp ntuk pola tertentu
var_dump(filter_var("08123456789", FILTER_VALIDATE_REGEXP, [
  "options" => ["regexp" => "/^[0-9]+$/"]
]));
echo "<br>";

//filter validate sanitize untuk bilangan bulat dengan range tertentu
var_dump(filter_var("Rp 25.000", FILTER_SANITIZE_NUMBER_INT));
echo "<br>";

//filter sanitize email untuk email
var_dump(filter_var("bening @kampus.ac.id", FILTER_SANITIZE_EMAIL));
echo "<br>";

//filter sanitize URL untuk url
var_dump(filter_var("http://php. net", FILTER_SANITIZE_URL));
echo "<br>";

//filter sanitize full special chars Meng-encode karakter HTML
var_dump(filter_var("<h1>Belajar PHP</h1>", FILTER_SANITIZE_FULL_SPECIAL_CHARS));
echo "<br>";

// filter options(array) 
$opsi = ["options" => [
  "min_range" => 17,
  "max_range" => 60,
]];
var_dump(filter_var("20", FILTER_VALIDATE_INT, $opsi));
echo "<br>";

//filter flags (konstanta)
var_dump(filter_var("yes", FILTER_VALIDATE_BOOLEAN,
  FILTER_NULL_ON_FAILURE));
echo "<br>";
// true
var_dump(filter_var("abc", FILTER_VALIDATE_BOOLEAN,
  FILTER_NULL_ON_FAILURE));
echo "<br>";
// NULL

//===(strict comparison)===
var_dump(filter_var("0", FILTER_VALIDATE_INT) === false);
$n = filter_var("0", FILTER_VALIDATE_INT);
if ($n === false) {
    echo "Tidak valid";
}

?>

