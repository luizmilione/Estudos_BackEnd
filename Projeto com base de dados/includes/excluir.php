<?php

if ($_SERVER["REQUEST_METHOD"] == 'POST') {
    $senha = $_POST["senha"];
    $email = $_POST["email"];

    try {
        require_once "databasehandler.php";

        $query = "DELETE FROM usuarios WHERE email = :email AND senha = :senha;";
        
        $stmt = $pdo->prepare($query);
        $stmt->bindParam(':senha', $senha);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        echo "Usuário Deletado com sucesso";
        
        $pdo = null;
        $stmt = null;
        die();
    } catch (PDOExeption $e) {
        die("Algo deu errado: " . $e->getMessage());
    }
} else {
    header('Location: ../index.php');
}
