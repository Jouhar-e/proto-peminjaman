<?php

class DB
{
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $database = "dbpeminjaman";

    // 🔥 UBAH JADI PROTECTED (bukan private)
    protected $koneksi;

    public function __construct()
    {
        $this->koneksi = $this->koneksiDB();
    }

    private function koneksiDB()
    {
        return mysqli_connect(
            $this->host,
            $this->user,
            $this->pass,
            $this->database
        );
    }

    // ===============================
    // GET BANYAK DATA
    // ===============================
    public function getData($sql)
    {
        $result = mysqli_query($this->koneksi, $sql);
        $data = [];

        while ($row = mysqli_fetch_assoc($result)) {
            $data[] = $row;
        }

        return $data;
    }

    // ===============================
    // GET SATU BARIS
    // ===============================
    public function getValue($sql)
    {
        $result = mysqli_query($this->koneksi, $sql);
        return mysqli_fetch_assoc($result);
    }

    // ===============================
    // HITUNG DATA
    // ===============================
    public function getCount($sql)
    {
        $result = mysqli_query($this->koneksi, $sql);
        return mysqli_num_rows($result);
    }

    // ===============================
    // JALANKAN QUERY
    // ===============================
    public function runQuery($sql)
    {
        return mysqli_query($this->koneksi, $sql);
    }

    // ===============================
    // 🔥 METHOD PALING PENTING
    // ===============================
    public function lastInsertId()
    {
        return mysqli_insert_id($this->koneksi);
    }
}
