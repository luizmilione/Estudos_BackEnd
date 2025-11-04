<?php
// Arrays
$fruits = ["banana", "macã", "melancia"];
print_r($fruits);

array_splice($fruits, 1, 0, "morango"); // Deleta ou incrementa um array
echo "<br>";
print_r($fruits);

$junk_food = ["hamburguer", "pizza", "chips"];

$foods = ["frutas" => $fruits, "fast food" => $junk_food]; // Array associativo
echo "<br>";
print_r($foods);

$fruits[] = "lixia"; // Adiciona um elemento no final
echo "<br>";
array_push($junk_food, "Refrigerante"); // Também adiciona elemento no final
echo "<br>";
print_r($foods);

echo "<br>";
echo array_pop($fruits) . " foi removido"; // Remove o ultimo elemento

array_splice($junk_food, 1, 1);
echo "<br>";
print_r($junk_food);

echo "<br>";
echo count($junk_food); //Conta o número de elementos

echo "<br>";
echo is_array($fruits);

echo "<br>";
echo (date("d-m-Y H:i:s"));
echo "<br>";

// Strings:
$frase = "Estou aprendendo PHP";

echo "tamanho = " . strlen($frase); // string lenght
echo "<br>";
echo "PH está na posição = " . strpos($frase, "PH"); // string position
echo "<br>";
echo str_replace("Estou", "Estamos", $frase); //string replace Não afeta a string original
echo "<br>";
echo strtoupper($frase); // To upper case Não afeta a original
echo "<br>";
echo substr($frase, 6, -3); // substring com inicio e fim Aceita números negativos
echo "<br>";
print_r(explode(" ", $frase)); // Converte a string em um array de strings com base no delimitador
echo "<br>";

// Números
$num1 = -9.3;

echo abs($num1); // Absolute value
echo "<br>";
echo round($num1); // Arredondamento
echo "<br>";
echo pow(2, 9); // Power to
echo "<br>";
echo sqrt(25); // Square root
echo "<br>";
echo rand(1, 100); // Te da um número aleatório entre a e b