<?php
// api/get_demandas.php

header('Content-Type: application/json');
require 'db_connect.php';

$demandas = [];
// Futuramente, você precisará de uma tabela SQL para as demandas.
// Exemplo: SELECT * FROM demandas ORDER BY dataChegada DESC;
// Por enquanto, vamos retornar um array vazio.

$sql = "SELECT * FROM samples"; // Supondo que você crie uma tabela chamada 'samples'
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
  while($row = $result->fetch_assoc()) {
    // Aqui você precisaria buscar as avaliações também e estruturar os dados
    // da mesma forma que o objeto JS original.
    // Esta parte é complexa e requer mais tabelas (assessments).
    // Para simplificar o exemplo, vamos apenas adicionar a linha.
    $demandas[] = $row;
  }
}

echo json_encode($demandas);

$conn->close();
?>