<?php
include 'db.php';
$tipo = $_GET['tipo'] ?? '';
function printTable($result, $headers, $fields, $acoes = false, $tipo = '') {
    echo "<table border='1'><tr>";
    foreach ($headers as $h) echo "<th>$h</th>";
    if ($acoes) echo "<th>Ações</th>";
    echo "</tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        foreach ($fields as $f) echo "<td>{$row[$f]}</td>";
        if ($acoes) {
            echo "<td><a href='update.php?tipo=$tipo&id={$row[$fields[0]]}'>Editar</a> <a href='delete.php?tipo=$tipo&id={$row[$fields[0]]}'>Excluir</a></td>";
        }
        echo "</tr>";
    }
    echo "</table>";
}
if ($tipo == 'autor') {
    $sql = "SELECT * FROM autores";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) printTable($result, ['ID','Nome','Nacionalidade','Ano Nasc.'], ['id_autor','nome','nacionalidade','ano_nascimento'], true, 'autor');
    else echo "Nenhum autor encontrado.";
} elseif ($tipo == 'livro') {
    $sql = "SELECT l.id_livro, l.titulo, l.genero, l.ano_publicacao, a.nome as autor FROM livros l JOIN autores a ON l.id_autor = a.id_autor";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) printTable($result, ['ID','Título','Gênero','Ano','Autor'], ['id_livro','titulo','genero','ano_publicacao','autor'], true, 'livro');
    else echo "Nenhum livro encontrado.";
} elseif ($tipo == 'leitor') {
    $sql = "SELECT * FROM leitores";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) printTable($result, ['ID','Nome','Email','Telefone'], ['id_leitor','nome','email','telefone'], true, 'leitor');
    else echo "Nenhum leitor encontrado.";
} elseif ($tipo == 'emprestimo') {
    $sql = "SELECT e.id_emprestimo, l.titulo, le.nome as leitor, e.data_emprestimo, e.data_devolucao FROM emprestimos e JOIN livros l ON e.id_livro = l.id_livro JOIN leitores le ON e.id_leitor = le.id_leitor";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) printTable($result, ['ID','Livro','Leitor','Data Empréstimo','Data Devolução'], ['id_emprestimo','titulo','leitor','data_emprestimo','data_devolucao'], true, 'emprestimo');
    else echo "Nenhum empréstimo encontrado.";
} else {
    echo "<a href='read.php?tipo=autor'>Ver Autores</a> | <a href='read.php?tipo=livro'>Ver Livros</a> | <a href='read.php?tipo=leitor'>Ver Leitores</a> | <a href='read.php?tipo=emprestimo'>Ver Empréstimos</a>";
}
$conn->close();
echo "<br><a href='create.php'>Cadastrar novo registro</a>";
