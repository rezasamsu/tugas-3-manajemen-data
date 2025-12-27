<?php
class User {
    private $nama;
    private $umur;
    private $kota;

    public function __construct($nama, $umur, $kota)
    {
        $this->nama = $nama;
        $this->umur = $umur;
        $this->kota = $kota;

    }

    public function insertToDatabase() {
        $conn = $this->connectDB();
        $stmt1 = $conn->prepare("SELECT * FROM user WHERE nama=:nama");
        $stmt1->execute(['nama' => $this->nama]);
        $data = $stmt1->fetch();
        
        if(!$data) {
            $command = $conn->prepare("INSERT INTO user (nama, umur, kota) VALUES (?,?,?)");
            $command->execute([$this->nama, $this->umur, $this->kota]);
        }
    }

    public function getData() {
        $conn = $this->connectDB();
        $stmt = $conn->prepare("SELECT * FROM user WHERE nama=:nama");
        $stmt->execute(['nama' => $this->nama]);
        $response = $stmt->fetch();
        return $response;
    }

    private function connectDB() {
        $db = new PDO('mysql:host=127.0.0.1:3306;dbname=belajar_laravel', "root", "newpassword");
        return $db;
    }
}


