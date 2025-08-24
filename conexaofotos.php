<?php
// C:\xampp\htdocs\tcc\conexaofotos.php

$servername = "localhost";
$username = "root";
$password = "";
// MUDANÇA AQUI: USE O NOME DO BANCO DE DADOS CORRETO
$dbname = "prosportes"; // <--- Ajustado para 'prosportes'

// Cria a conexão
$conn = new mysqli($servername, $username, $password, $dbname);

// Checa a conexão
if ($conn->connect_error) {
    die("Conexão com o banco de dados falhou: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");
?>