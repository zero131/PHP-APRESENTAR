<?php
$host = "localhost";
$usuario = "root";
$senha = "";
$banco = "biblioteca";

// Cria a conexão
$conn = new mysqli($host, $usuario, $senha, $banco);

// Verifica se houve erro
if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}
?>