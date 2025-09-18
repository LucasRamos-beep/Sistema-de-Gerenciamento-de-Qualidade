<?php
// api/db_connect.php

// Substitua pela sua nova senha
$servername = "localhost";
$username = "u354191539_lucasramos";
$password = "Dark@129070"; // <-- COLOQUE A NOVA SENHA AQUI
$dbname = "u354191539_appenvase";

// Cria a conexão
$conn = new mysqli($servername, $username, $password, $dbname);

// Checa a conexão
if ($conn->connect_error) {
  // Em produção, é melhor logar o erro do que exibi-lo
  die("Connection failed: " . $conn->connect_error);
}

// Define o charset para UTF-8 para evitar problemas com acentuação
$conn->set_charset("utf8mb4");
?>