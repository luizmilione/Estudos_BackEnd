<?php

session_start();
$_SESSION["username"] = "Luiz";

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Página com Sessão</title>
</head>
<body>
    
    <?php

        echo $_SESSION["username"];
        unset($_SESSION["username"]);
        session_unset();
        session_destroy();
    
    ?>

</body>
</html>