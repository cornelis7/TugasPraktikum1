<?php
// Variabel JSON
$jsonString = '{"nama":"Johan","umur":21,"hobi":["ngoding","gaming","membaca"]}';

// Decode ke PHP Object
$obj = json_decode($jsonString);

// Decode ke PHP Array
$arr = json_decode($jsonString, true);

// Akses nilai dari PHP Object
echo "Nama (Object): " . $obj->nama . "<br>";
echo "Umur (Object): " . $obj->umur . "<br>";
echo "Hobi pertama (Object): " . $obj->hobi[0] . "<br><br>";

// Akses nilai dari PHP Array
echo "Nama (Array): " . $arr["nama"] . "<br>";
echo "Umur (Array): " . $arr["umur"] . "<br>";
echo "Hobi pertama (Array): " . $arr["hobi"][0] . "<br>";
?>
