<?php
include 'db.php';
$msg = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $telefone = $_POST['telefone'];
    $sql = "INSERT INTO leitores (nome, email, telefone) VALUES ('$nome', '$email', '$telefone')";
    if ($conn->query($sql) === true) {
        $msg = "<p style='color:green'>Leitor cadastrado com sucesso!</p>";
    } else {
        $msg = "<p style='color:red'>Erro ao cadastrar: {$conn->error}</p>";
    }
}
?>
<!DOCTYPE html>
<html lang='pt-br'>
<head>
    <meta charset='UTF-8'>
    <title>Cadastrar Leitor</title>
    <link rel='stylesheet' href='style.css'>
</head>
<body>
    <header>
        <h1>Biblioteca Virtual</h1>
        <nav>
            <a href='index.php'>Início</a> |
            <a href='create.php'>Cadastrar</a> |
            <a href='read.php?tipo=autor'>Autores</a> |
            <a href='read.php?tipo=livro'>Livros</a> |
            <a href='read.php?tipo=leitor'>Leitores</a> |
            <a href='read.php?tipo=emprestimo'>Empréstimos</a>
        </nav>
    </header>
    <main>
        <h2>Cadastrar Leitor</h2>
        <?php if($msg) echo $msg; ?>
        <form method='POST' action='create_leitor.php'>
            <label>Nome:</label>
            <input type='text' name='nome' required><br>
            <label>Email:</label>
            <input type='email' name='email' required><br>
            <label>Telefone:</label>
            <input type='text' name='telefone'><br>
            <input type='submit' value='Cadastrar'>
        </form>
        <a href='read.php?tipo=leitor'>Ver leitores cadastrados</a>
    </main>
</body>
</html>
