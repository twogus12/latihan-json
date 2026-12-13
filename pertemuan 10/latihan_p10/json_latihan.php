<?php
header('Content-Type: text/plain; charset=UTF-8');

$buku = [
    'judul' => 'The Litle Prince',
    'penulis' => 'Antoine Pe Saint Exupery',
    'tahun' => 2024,
    'tersedia' => true
];

$json = json_encode($buku, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
echo "Hasil json_encode:\n";
echo $json . "\n\n";

$data = json_decode($json, true);
echo "Judul buku dari hasil decode: " . $data['judul'] . "\n";

$daftarBuku = [
    $buku,
    ['judul'=>'Kios Pasar Sore', 'penulis'=>'Reda Quadiamo', 'tahun'=>2025, 'tersedia'=>true]
];

echo "\nJSON array dua buku:\n";
echo json_encode($daftarBuku, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
