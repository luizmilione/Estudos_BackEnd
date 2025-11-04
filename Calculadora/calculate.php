<?php

$operador = htmlspecialchars_decode($_POST["operador"]);
$num1 = filter_input(INPUT_POST, "num1", FILTER_SANITIZE_NUMBER_FLOAT);
$num2 = filter_input(INPUT_POST, "num2", FILTER_SANITIZE_NUMBER_FLOAT);

switch ($operador) {
    case 'add':
        echo $num1 + $num2;
        break;
    
    case 'sub':
        echo $num1 - $num2;
        break;

    case 'mult':
        echo $num1 * $num2;
        break;
    
    case 'div':
        echo $num1 / $num2;
        break;

    default:
        echo "erro";
        break;
}
