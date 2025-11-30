<?php
class Usuario {
    private $conn;

    public function __construct($host, $db, $user, $pass) {
        $this->conn = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
        $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }

    public function autenticar($email, $senha) {
        $stmt = $this->conn->prepare("SELECT * FROM usuarios WHERE email = ? AND senha = ?");
        $stmt->execute([$email, md5($senha)]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
