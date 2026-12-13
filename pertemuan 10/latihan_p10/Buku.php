<?php
class Buku {
    public function __construct(private PDO $db) {}

    public function semua(): array {
        return $this->db->query('SELECT * FROM buku ORDER BY id')
                        ->fetchAll();
    }

    public function cari(int $id): array|false {
        $stmt = $this->db->prepare('SELECT * FROM buku WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function tambah(array $data): int {
        $stmt = $this->db->prepare(
            'INSERT INTO buku (judul, penulis, tahun, tersedia) VALUES (?, ?, ?, ?)'
        );
        $stmt->execute([
            $data['judul'], $data['penulis'], $data['tahun'],
            isset($data['tersedia']) ? (int)$data['tersedia'] : 1
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function ubah(int $id, array $data): bool {
        $stmt = $this->db->prepare(
            'UPDATE buku SET judul = ?, penulis = ?, tahun = ?, tersedia = ? WHERE id = ?'
        );
        return $stmt->execute([
            $data['judul'], $data['penulis'], $data['tahun'],
            isset($data['tersedia']) ? (int)$data['tersedia'] : 1, $id
        ]);
    }

    public function hapus(int $id): bool {
        $stmt = $this->db->prepare('DELETE FROM buku WHERE id = ?');
        return $stmt->execute([$id]);
    }
}
