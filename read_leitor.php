<?php
include 'db.php';
$sql = "SELECT * FROM leitores";
$result = $conn->query($sql);
if ($result->num_rows > 0) {
    echo "<table border='1'><tr><th>ID</th><th>Nome</th><th>Email</th><th>Telefone</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr><td>{$row['id_leitor']}</td><td>{$row['nome']}</td><td>{$row['email']}</td><td>{$row['telefone']}</td></tr>";
    }
    echo "</table>";
} else {
    echo "Nenhum leitor encontrado.";
}
$conn->close();

