<?php
include 'db.php';
$tipo = $_GET['tipo'] ?? '';
$id = $_GET['id'] ?? '';
$mensagem = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['tipo'])) {
    $tipo = $_POST['tipo'];
    $id = $_POST['id'];
    if ($tipo == 'autor') {
        $nome = $_POST['nome'];
        $nacionalidade = $_POST['nacionalidade'];
        $ano_nascimento = $_POST['ano_nascimento'];
        $sql = "UPDATE autores SET nome='$nome', nacionalidade='$nacionalidade', ano_nascimento='$ano_nascimento' WHERE id_autor=$id";
        $mensagem = $conn->query($sql) ? 'Autor atualizado com sucesso.' : 'Erro: ' . $conn->error;
    } elseif ($tipo == 'livro') {
        $titulo = $_POST['titulo'];
        $genero = $_POST['genero'];
        $ano_publicacao = $_POST['ano_publicacao'];
        $id_autor = $_POST['id_autor'];
        $sql = "UPDATE livros SET titulo='$titulo', genero='$genero', ano_publicacao='$ano_publicacao', id_autor='$id_autor' WHERE id_livro=$id";
        $mensagem = $conn->query($sql) ? 'Livro atualizado com sucesso.' : 'Erro: ' . $conn->error;
    } elseif ($tipo == 'leitor') {
        $nome = $_POST['nome'];
        $email = $_POST['email'];
        $telefone = $_POST['telefone'];
        $sql = "UPDATE leitores SET nome='$nome', email='$email', telefone='$telefone' WHERE id_leitor=$id";
        $mensagem = $conn->query($sql) ? 'Leitor atualizado com sucesso.' : 'Erro: ' . $conn->error;
    } elseif ($tipo == 'emprestimo') {
        $data_devolucao = $_POST['data_devolucao'];
        $sql = "UPDATE emprestimos SET data_devolucao='$data_devolucao' WHERE id_emprestimo=$id";
        $mensagem = $conn->query($sql) ? 'Empréstimo atualizado (devolvido) com sucesso.' : 'Erro: ' . $conn->error;
    }
}
if ($tipo == 'autor') {
    $sql = "SELECT * FROM autores WHERE id_autor=$id";
    $row = $conn->query($sql)->fetch_assoc();
} elseif ($tipo == 'livro') {
    $sql = "SELECT * FROM livros WHERE id_livro=$id";
    $row = $conn->query($sql)->fetch_assoc();
    $autores = $conn->query("SELECT id_autor, nome FROM autores");
} elseif ($tipo == 'leitor') {
    $sql = "SELECT * FROM leitores WHERE id_leitor=$id";
    $row = $conn->query($sql)->fetch_assoc();
} elseif ($tipo == 'emprestimo') {
    $sql = "SELECT * FROM emprestimos WHERE id_emprestimo=$id";
    $row = $conn->query($sql)->fetch_assoc();
}
?>
<html lang='pt-br'>
<head>
    <meta charset='UTF-8'>
    <title>Atualizar Registro</title>
</head>
<body>
<?php if($mensagem) echo '<p>'.$mensagem.'</p>'; ?>
<?php if($tipo=='autor'): ?>
    <form method='post' action='update.php?tipo=autor&id=<?php echo $row['id_autor'];?>'>
        <input type='hidden' name='tipo' value='autor'>
        <input type='hidden' name='id' value='<?php echo $row['id_autor'];?>'>
        <label>Nome:</label><input type='text' name='nome' value='<?php echo $row['nome'];?>' required><br>
        <label>Nacionalidade:</label><input type='text' name='nacionalidade' value='<?php echo $row['nacionalidade'];?>'><br>
        <label>Ano de Nascimento:</label><input type='number' name='ano_nascimento' value='<?php echo $row['ano_nascimento'];?>'><br>
        <input type='submit' value='Atualizar'>
    </form>
<?php elseif($tipo=='livro'): ?>
    <form method='post' action='update.php?tipo=livro&id=<?php echo $row['id_livro'];?>'>
        <input type='hidden' name='tipo' value='livro'>
        <input type='hidden' name='id' value='<?php echo $row['id_livro'];?>'>
        <label>Título:</label><input type='text' name='titulo' value='<?php echo $row['titulo'];?>' required><br>
        <label>Gênero:</label><input type='text' name='genero' value='<?php echo $row['genero'];?>'><br>
        <label>Ano de Publicação:</label><input type='number' name='ano_publicacao' value='<?php echo $row['ano_publicacao'];?>' required><br>
        <label>Autor:</label>
        <select name='id_autor' required>
            <?php while($autor = $autores->fetch_assoc()): ?>
                <option value='<?php echo $autor['id_autor']; ?>' <?php if($autor['id_autor']==$row['id_autor']) echo 'selected'; ?>><?php echo $autor['nome']; ?></option>
            <?php endwhile; ?>
        </select><br>
        <input type='submit' value='Atualizar'>
    </form>
<?php elseif($tipo=='leitor'): ?>
    <form method='post' action='update.php?tipo=leitor&id=<?php echo $row['id_leitor'];?>'>
        <input type='hidden' name='tipo' value='leitor'>
        <input type='hidden' name='id' value='<?php echo $row['id_leitor'];?>'>
        <label>Nome:</label><input type='text' name='nome' value='<?php echo $row['nome'];?>' required><br>
        <label>Email:</label><input type='email' name='email' value='<?php echo $row['email'];?>' required><br>
        <label>Telefone:</label><input type='text' name='telefone' value='<?php echo $row['telefone'];?>'><br>
        <input type='submit' value='Atualizar'>
    </form>
<?php elseif($tipo=='emprestimo'): ?>
    <form method='post' action='update.php?tipo=emprestimo&id=<?php echo $row['id_emprestimo'];?>'>
        <input type='hidden' name='tipo' value='emprestimo'>
        <input type='hidden' name='id' value='<?php echo $row['id_emprestimo'];?>'>
        <label>Data de Devolução:</label><input type='date' name='data_devolucao' value='<?php echo $row['data_devolucao'];?>'><br>
        <input type='submit' value='Atualizar'>
    </form>
<?php endif; ?>
<a href='read.php?tipo=<?php echo $tipo; ?>'>Ver registros</a>
</body>
</html>
