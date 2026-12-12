<?php

$json = '{"judul":"Belajar PHP","penulis":"Andi","tahun":2024}';

$data = json_decode($json);

echo "Judul Buku: " . $data->judul;

?>