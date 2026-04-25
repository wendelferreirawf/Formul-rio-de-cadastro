<?php
$conn = new mysqli("localhost", "root", "", "rhplan");

if ($conn->connect_error) {
    die("Erro: " . $conn->connect_error);
}

echo "Conectado com sucesso!";
?>