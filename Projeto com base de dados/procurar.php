<?php
if ($_SERVER["REQUEST_METHOD"] == 'POST') {
    $usuario = $_POST["usuario"];

    try {
        require_once "includes/databasehandler.php";

        $query = "SELECT * FROM comentarios WHERE nome = :usuario;";
        
        $stmt = $pdo->prepare($query);
        $stmt->bindParam(':usuario', $usuario);
        $stmt->execute();
        
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $pdo = null;
        $stmt = null;
    } catch (PDOExeption $e) {
        die("Algo deu errado: " . $e->getMessage());
    }
} else {
    header('Location: ../index.php');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Procurado</title>
</head>
<body>
    <h1>Resultados:</h1>

    <?php
        if (empty($results)) {
            echo "Não encontramos comentários do usuário";
        } else {
            foreach ($results as $row) {
                echo "Nome: " . htmlspecialchars($row["nome"]);
                echo "<br>Comentario: " . htmlspecialchars($row["texto_comentario"]);
                echo "<br>Feito em " . htmlspecialchars($row["criado_em"]);
                echo "<br><br>";
            }
        }
    ?>
</body>
</html>