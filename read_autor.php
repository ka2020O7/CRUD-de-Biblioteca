<?php
include 'db.php';
$sql = "// This file is being removed as it is no longer used.";
    $result = $conn->query("SELECT * FROM autores"); // Updated query to select from autores
if ($result->num_rows > 0) {
    echo "<table border='1'><tr><th>ID</th><th>Nome</th><th>Nacionalidade</th><th>Ano Nascimento</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr><td>{$row['id_autor']}</td><td>{$row['nome']}</td><td>{$row['nacionalidade']}</td><td>{$row['ano_nascimento']}</td></tr>";
    }
    echo "</table>";
} else {
    echo "Nenhum autor encontrado.";
}
$conn->close();
echo "<a href='create_autor.php'>Cadastrar novo autor</a>";
