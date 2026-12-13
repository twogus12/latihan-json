<?php
require_once __DIR__ . '/response.php';
require_once __DIR__ . '/Database.php';
try {
    $pdo = (new Database())->connect();
    $method = $_SERVER['REQUEST_METHOD'];
    $id = isset($_GET['id']) ? (int)$_GET['id'] : null;
    if ($method === 'GET') {
        if ($id) {
            $st = $pdo->prepare('SELECT * FROM anggota WHERE id=?');
            $st->execute([$id]);
            $row = $st->fetch();
            if (!$row) sendResponse(404, ['error'=>'Anggota tidak ditemukan']);
            sendResponse(200, $row);
        }
        sendResponse(200, $pdo->query('SELECT * FROM anggota')->fetchAll());
    }
    $b = readBody();
    if ($method === 'POST') {
        if (empty($b['nama']) || empty($b['email'])) sendResponse(400, ['error'=>'Nama dan email wajib diisi']);
        $st=$pdo->prepare('INSERT INTO anggota(nama,email) VALUES(?,?)');
        $st->execute([$b['nama'],$b['email']]);
        sendResponse(201,['id'=>(int)$pdo->lastInsertId(),'pesan'=>'Anggota ditambahkan']);
    }
    if ($method === 'PUT') {
        if (!$id) sendResponse(404,['error'=>'ID anggota tidak ditemukan']);
        $st=$pdo->prepare('UPDATE anggota SET nama=?,email=? WHERE id=?');
        $st->execute([$b['nama']??'',$b['email']??'',$id]);
        if (!$st->rowCount()) {
            $check=$pdo->prepare('SELECT id FROM anggota WHERE id=?'); $check->execute([$id]);
            if (!$check->fetch()) sendResponse(404,['error'=>'Anggota tidak ditemukan']);
        }
        sendResponse(200,['pesan'=>'Anggota diubah']);
    }
    if ($method === 'DELETE') {
        $st=$pdo->prepare('DELETE FROM anggota WHERE id=?'); $st->execute([$id]);
        if (!$st->rowCount()) sendResponse(404,['error'=>'Anggota tidak ditemukan']);
        sendResponse(200,['pesan'=>'Anggota dihapus']);
    }
    sendResponse(405,['error'=>'Method tidak diizinkan']);
} catch (PDOException $e) {
    sendResponse(500,['error'=>'Terjadi kesalahan basis data']);
}
