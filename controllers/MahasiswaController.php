<?php
// models/Mahasiswa.php

class Mahasiswa {
    private $conn;
    private $table_name = "mahasiswa";

    // Properties mahasiswa
    public $id;
    public $nama;
    public $nim;
    public $jurusan;

    // Constructor dengan database connection
    public function __construct($db) {
        $this->conn = $db;
    }

    // CREATE - Tambah data mahasiswa
    public function create($nama, $nim, $jurusan) {
        $sql = "INSERT INTO " . $this->table_name . " (nama, nim, jurusan) VALUES (?, ?, ?)";
        
        try {
            $stmt = $this->conn->prepare($sql);
            return $stmt->execute([$nama, $nim, $jurusan]);
        } catch(PDOException $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }

    // READ - Tampilkan semua data mahasiswa
    public function read() {
        $sql = "SELECT * FROM " . $this->table_name . " ORDER BY id DESC";
        
        try {
            $stmt = $this->conn->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch(PDOException $e) {
            echo "Error: " . $e->getMessage();
            return [];
        }
    }

    // READ ONE - Tampilkan satu data mahasiswa berdasarkan ID
    public function readOne($id) {
        $sql = "SELECT * FROM " . $this->table_name . " WHERE id = ? LIMIT 1";
        
        try {
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([$id]);
            return $stmt->fetch();
        } catch(PDOException $e) {
            echo "Error: " . $e->getMessage();
            return null;
        }
    }

    // UPDATE - Ubah data mahasiswa
    public function update($id, $nama, $nim, $jurusan) {
        $sql = "UPDATE " . $this->table_name . " SET nama=?, nim=?, jurusan=? WHERE id=?";
        
        try {
            $stmt = $this->conn->prepare($sql);
            return $stmt->execute([$nama, $nim, $jurusan, $id]);
        } catch(PDOException $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }

    // DELETE - Hapus data mahasiswa
    public function delete($id) {
        $sql = "DELETE FROM " . $this->table_name . " WHERE id=?";
        
        try {
            $stmt = $this->conn->prepare($sql);
            return $stmt->execute([$id]);
        } catch(PDOException $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }
}
?>