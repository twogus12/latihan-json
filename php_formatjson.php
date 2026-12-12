<?php

$buku = [
    "judul" => "Belajar PHP",
    "penulis" => "Andi",
    "tahun" => 2024,
    "tersedia" => true
];

$json = json_encode($buku, JSON_PRETTY_PRINT);

echo $json;

?>