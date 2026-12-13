<?php
require_once __DIR__ . '/response.php';
require_once __DIR__ . '/Database.php';
try {
    $pdo=(new Database())->connect();
    $id=isset($_GET['id'])?(int)$_GET['id']:null;
    if ($_SERVER['REQUEST_METHOD'] !== 'GET') sendResponse(405,['error'=>'Method tidak diizinkan']);

    if (isset($_GET['anggota_id'])) {
        $st=$pdo->prepare(
            'SELECT p.id, b.judul, a.nama, p.tgl_pinjam
             FROM peminjaman p
             JOIN buku b ON p.buku_id=b.id
             JOIN anggota a ON p.anggota_id=a.id
             WHERE p.anggota_id=?'
        );
        $st->execute([(int)$_GET['anggota_id']]);
        sendResponse(200,$st->fetchAll());
    }
    if ($id) {
        $st=$pdo->prepare('SELECT * FROM peminjaman WHERE id=?');
        $st->execute([$id]); $row=$st->fetch();
        if (!$row) sendResponse(404,['error'=>'Peminjaman tidak ditemukan']);
        sendResponse(200,$row);
    }
    sendResponse(200,$pdo->query('SELECT * FROM peminjaman')->fetchAll());
} catch (PDOException $e) {
    sendResponse(500,['error'=>'Terjadi kesalahan basis data']);
}
