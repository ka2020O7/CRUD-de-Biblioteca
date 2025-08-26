<?php
include 'db.php';
$tipo = $_GET['tipo'] ?? '';
$id = $_GET['id'] ?? '';
if ($tipo == 'autor') {
    $sql = "DELETE FROM autores WHERE id_autor=$id";
} elseif ($tipo == 'livro') {
    $sql = "DELETE FROM livros WHERE id_livro=$id";
} elseif ($tipo == 'leitor') {
    $sql = "DELETE FROM leitores WHERE id_leitor=$id";
} elseif ($tipo == 'emprestimo') {
    $sql = "DELETE FROM emprestimos WHERE id_emprestimo=$id";
}
if (isset($sql) && $conn->query($sql) === true) {
    echo "Registro excluído com sucesso.<a href='read.php?tipo=$tipo'>Ver registros.</a>";
} else {
    echo "Erro ao excluir." . ($conn->error ?? '');
}
$conn->close();
