<?php

if ($_SERVER["REQUEST_METHOD"] == 'POST') {
    $nome = $_POST["nome"];
    $senha = $_POST["senha"];
    $email = $_POST["email"];

    try {
        require_once "databasehandler.php";

        $query = "UPDATE usuarios SET nome = :nome, senha = :senha, email = :email WHERE email = :email;";
        
        $stmt = $pdo->prepare($query);
        $stmt->bindParam(':nome', $nome);
        $stmt->bindParam(':senha', $senha);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        echo "Usuário atualizado com sucesso";
        
        $pdo = null;
        $stmt = null;
        die();
    } catch (PDOExeption $e) {
        die("Algo deu errado: " . $e->getMessage());
    }
} else {
    header('Location: ../index.php');
}
