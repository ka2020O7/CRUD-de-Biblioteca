<?php
include '../db.php';
$sql = "SELECT e.id_emprestimo, l.titulo, le.nome as leitor, e.data_emprestimo, e.data_devolucao FROM emprestimos e JOIN livros l ON e.id_livro = l.id_livro JOIN leitores le ON e.id_leitor = le.id_leitor";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Empréstimos</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <header>
        <h1>Empréstimos</h1>
        <nav style="margin: 10px 0;">
            <a href="../index.php" style="margin-right:10px;">Início</a>
            <a href="../create.php" style="margin-right:10px;">Cadastrar</a>
            <a href="../read.php?tipo=autor" style="margin-right:10px;">Autores</a>
            <a href="../read.php?tipo=livro" style="margin-right:10px;">Livros</a>
            <a href="../read.php?tipo=leitor" style="margin-right:10px;">Leitores</a>
            <a href="../emprestimos/index.php" style="font-weight:bold;">Empréstimos</a>
        </nav>
    </header>
    <main>
        <h2>Lista de Empréstimos</h2>
        <a href="../create.php?tipo=emprestimo" style="display:inline-block;margin-bottom:10px;">Novo Empréstimo</a>
        <table border="1">
            <tr>
                <th>ID</th>
                <th>Livro</th>
                <th>Leitor</th>
                <th>Data Empréstimo</th>
                <th>Data Devolução</th>
            </tr>
            <?php if ($result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['id_emprestimo'] ?></td>
                        <td><?= $row['titulo'] ?></td>
                        <td><?= $row['leitor'] ?></td>
                        <td><?= $row['data_emprestimo'] ?></td>
                        <td><?= $row['data_devolucao'] ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="5">Nenhum empréstimo encontrado.</td></tr>
            <?php endif; ?>
        </table>
        <br>
        <a href="../read.php?tipo=livro">Ver todos os livros</a>
    </main>
</body>
</html>
