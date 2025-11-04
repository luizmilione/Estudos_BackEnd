<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = htmlspecialchars($_POST["primeironome"]);
    $lastname = htmlspecialchars($_POST["lastname"]);
    $pet = htmlspecialchars($_POST["pet"]);

    echo "Olá senhor ";
    echo $lastname;
    echo "<br>Seu animalzinho é ";
    echo $pet;
}