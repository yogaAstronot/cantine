<?php
require_once __DIR__ . '/../Config/koneksi.php';

class Produk extends koneksi {
    public function getAllKategori() {
        $res = $this->conn->query("SELECT KategoriID, NamaKategori FROM kategori ORDER BY NamaKategori ASC");
        return $res->fetch_all(MYSQLI_ASSOC);
    }

    // --- Kategori penjual (milik sendiri + bawaan yang PenjualID-nya NULL) ---
    public function getKategoriPenjual($userId) {
        $userId = (int)$userId;
        $res = $this->conn->query(
            "SELECT k.KategoriID, k.NamaKategori, k.PenjualID,
                    (SELECT COUNT(*) FROM produk p WHERE p.KategoriID = k.KategoriID) AS JumlahProduk
             FROM kategori k
             WHERE k.PenjualID = $userId OR k.PenjualID IS NULL
             ORDER BY k.NamaKategori ASC"
        );
        return $res->fetch_all(MYSQLI_ASSOC);
    }

    // Tiga method di bawah mengembalikan pesan error, atau null kalau berhasil
    public function tambahKategori($userId, $nama) {
        $stmt = $this->conn->prepare("INSERT INTO kategori (NamaKategori, PenjualID) VALUES (?, ?)");
        $stmt->bind_param('si', $nama, $userId);
        $stmt->execute();
        return null;
    }

    public function ubahKategori($id, $userId, $nama) {
        $stmt = $this->conn->prepare("UPDATE kategori SET NamaKategori = ? WHERE KategoriID = ? AND PenjualID = ?");
        $stmt->bind_param('sii', $nama, $id, $userId);
        $stmt->execute();
        return null;
    }

    public function hapusKategori($id, $userId) {
        $id = (int)$id;
        $n = $this->conn->query("SELECT COUNT(*) AS n FROM produk WHERE KategoriID = $id")->fetch_assoc()['n'];
        if ($n > 0) return 'Kategori masih dipakai produk.';

        $stmt = $this->conn->prepare("DELETE FROM kategori WHERE KategoriID = ? AND PenjualID = ?");
        $stmt->bind_param('ii', $id, $userId);
        $stmt->execute();
        return null;
    }

    // --- Produk ---
    public function getProduk($KategoriID = '', $PenjualID = '') {
        $sql = "SELECT produk.ProdukID, produk.PenjualID, produk.KategoriID, produk.NamaProduk,
                       produk.Harga, produk.Stok, kategori.NamaKategori, user.NamaLengkap AS NamaPenjual
                FROM produk
                LEFT JOIN kategori ON produk.KategoriID = kategori.KategoriID
                LEFT JOIN user ON produk.PenjualID = user.UserID
                WHERE 1=1";
        if (!empty($KategoriID)) $sql .= " AND produk.KategoriID = " . (int)$KategoriID;
        if (!empty($PenjualID))  $sql .= " AND produk.PenjualID = " . (int)$PenjualID;
        $sql .= " ORDER BY produk.ProdukID DESC";

        return $this->conn->query($sql)->fetch_all(MYSQLI_ASSOC);
    }

     public function ubahProduk($ProdukID, $PenjualID, $KategoriID, $NamaProduk, $Harga, $Stok) {
        $KategoriID = empty($KategoriID) ? null : (int)$KategoriID;
        $stmt = $this->conn->prepare(
            "UPDATE produk SET KategoriID = ?, NamaProduk = ?, Harga = ?, Stok = ?
             WHERE ProdukID = ? AND PenjualID = ?"
        );
        $stmt->bind_param('isdiii', $KategoriID, $NamaProduk, $Harga, $Stok, $ProdukID, $PenjualID);
        return $stmt->execute();
    }

    public function getProdukById($ProdukID) {
        $ProdukID = (int)$ProdukID;
        $res = $this->conn->query("SELECT ProdukID, PenjualID, KategoriID, NamaProduk, Harga, Stok FROM produk WHERE ProdukID = $ProdukID");
        return $res->fetch_assoc();
    }

    public function tambahProduk($PenjualID, $KategoriID, $NamaProduk, $Harga, $Stok) {
        $PenjualID  = (int)$PenjualID;
        $KategoriID = empty($KategoriID) ? "NULL" : (int)$KategoriID;
        $NamaProduk = $this->conn->real_escape_string($NamaProduk);
        $Harga      = (float)$Harga;
        $Stok       = (int)$Stok;

        return $this->conn->query(
            "INSERT INTO produk (PenjualID, KategoriID, NamaProduk, Harga, Stok)
             VALUES ($PenjualID, $KategoriID, '$NamaProduk', $Harga, $Stok)"
        );
    }

    public function hapusProduk($ProdukID, $PenjualID) {
        $ProdukID  = (int)$ProdukID;
        $PenjualID = (int)$PenjualID;
        return $this->conn->query("DELETE FROM produk WHERE ProdukID = $ProdukID AND PenjualID = $PenjualID");
    }
}
?>