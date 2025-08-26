
<?php
include 'db.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = $_POST['nome'];
    $nacionalidade = $_POST['nacionalidade'];
    $ano_nascimento = $_POST['ano_nascimento'];
    $sql = "INSERT INTO autores (nome, nacionalidade, ano_nascimento) VALUES ('$nome', '$nacionalidade', '$ano_nascimento')";
    if ($conn->query($sql) === true) {
        echo "Novo autor cadastrado com sucesso.";
    } else {
        echo "Erro: " . $sql . '<br>' . $conn->error;
    }
    $conn->close();
}
?>
<html lang='pt-br'>
<head>
    <meta charset='UTF-8'>
    <title>Cadastrar Autor</title>
</head>
<body>
    <form method='POST' action='create_autor.php'>
        <label>Nome:</label>
        <input type='text' name='nome' required><br>
        <label>Nacionalidade:</label>
        <input type='text' name='nacionalidade'><br>
        <label>Ano de Nascimento:</label>
        <input type='number' name='ano_nascimento'><br>
        <input type='submit' value='Cadastrar'>
    </form>
    <a href='read_autor.php'>Ver autores</a>
</body>
</html>
