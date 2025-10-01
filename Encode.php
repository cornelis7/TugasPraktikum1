<?php
// Variabel array
$data = array("nama" => "Johan", "umur" => 21, "hobi" => ["ngoding", "gaming", "membaca"]);

// Encode ke format JSON
$jsonData = json_encode($data);

// Menampilkan hasil encode
echo "Hasil JSON Encode: " . $jsonData;
?>
