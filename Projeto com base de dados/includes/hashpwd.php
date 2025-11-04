<?php

//Gerando hash para dados sensíveis que não são senhas
$sensitiveData = 'segredo cabeludo';
$salt = bin2hex(random_bytes(16)); //Gerando um sal aleatório
$pepper = 'pimentinha';

$dataToHash = $sensitiveData . $salt . $pepper;
$hash = hash("sha256", $dataToHash);

echo $dataToHash . "<br>";
echo $hash;

// Gerando hash para senhas

$senha = "senha super secreta";
$opcoes = ['cost' => 10];
$senhaHash = password_hash($senha, PASSWORD_BCRYPT, $opcoes);

echo '<br>' . $senhaHash;

$senhaVerificada = password_verify($senha, $senhaHash);

echo '<br>' . $senhaVerificada;
