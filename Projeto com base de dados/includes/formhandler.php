<?php

if ($_SERVER["REQUEST_METHOD"] == 'POST') {
    $nome = $_POST["nome"];
    $senha = $_POST["senha"];
    $email = $_POST["email"];

    try {
        require_once "databasehandler.php";

        $query = "INSERT INTO usuarios (nome, senha, email) VALUES (?,?,?);";
        
        $stmt = $pdo->prepare($query);
        $stmt->execute([$nome, $senha, $email]);
        echo "Usuário criado com sucesso";
        
        $pdo = null;
        $stmt = null;
        die();
    } catch (PDOExeption $e) {
        die("Algo deu errado: " . $e->getMessage());
    }
} else {
    header('Location: ../index.php');
}
