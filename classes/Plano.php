<?php
class Plano {
    private $conn;

    public function __construct() {
        $host = "sql313.infinityfree.com";
        $db   = "if0_39987465_aliennet";
        $user = "if0_39987465";
        $pass = "uKCmx2h4vbw7";

        try {
            $this->conn = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            die("Erro na conexão com o banco: " . $e->getMessage());
        }
    }

    public function listar() {
        $stmt = $this->conn->prepare("SELECT * FROM planos ORDER BY id ASC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscarPorId($id) {
        $stmt = $this->conn->prepare("SELECT * FROM planos WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function criar($titulo, $descricao_curta, $descricao_completa, $valor, $beneficios, $imagem) {
        $stmt = $this->conn->prepare(
            "INSERT INTO planos (titulo, descricao_curta, descricao_completa, valor, beneficios, imagem) VALUES (?, ?, ?, ?, ?, ?)"
        );
        return $stmt->execute([$titulo, $descricao_curta, $descricao_completa, $valor, $beneficios, $imagem]);
    }
}
