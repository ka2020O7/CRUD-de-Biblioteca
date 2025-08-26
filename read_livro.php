<?php
include 'db.php';
$sql = "SELECT l.id_livro, l.titulo, l.genero, l.ano_publicacao, a.nome as autor FROM livros l JOIN autores a ON l.id_autor = a.id_autor";
$result = $conn->query($sql);
if ($result->num_rows > 0) {
    echo "<table border='1'><tr><th>ID</th><th>Título</th><th>Gênero</th><th>Ano</th><th>Autor</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr><td>{$row['id_livro']}</td><td>{$row['titulo']}</td><td>{$row['genero']}</td><td>{$row['ano_publicacao']}</td><td>{$row['autor']}</td></tr>";
    }
    echo "</table>";
} else {
    echo "Nenhum livro encontrado.";
}
$conn->close();
echo "<a href='create_livro.php'>Cadastrar novo livro</a>";
