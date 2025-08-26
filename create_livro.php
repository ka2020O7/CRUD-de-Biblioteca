
// The original content is as follows:
<?php
include 'db.php';
// Buscar autores para o select
$autores = $conn->query("SELECT id_autor, nome FROM autores");
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $titulo = $_POST['titulo'];
    $genero = $_POST['genero'];
    $ano_publicacao = $_POST['ano_publicacao'];
    $id_autor = $_POST['id_autor'];
    $sql = "INSERT INTO livros (titulo, genero, ano_publicacao, id_autor) VALUES ('$titulo', '$genero', '$ano_publicacao', '$id_autor')";
    if ($conn->query($sql) === true) {
        echo "Novo livro cadastrado com sucesso.";
    } else {
        echo "Erro: " . $sql . '<br>' . $conn->error;
    }
    $conn->close();
    exit();
}
?>
// This file is being removed as it is no longer used.
<head>
    <meta charset='UTF-8'>
    <title>Cadastrar Livro</title>
</head>
<body>
    <form method='POST' action='create_livro.php'>
        <label>Título:</label>
        <input type='text' name='titulo' required><br>
        <label>Gênero:</label>
        <input type='text' name='genero'><br>
        <label>Ano de Publicação:</label>
        <input type='number' name='ano_publicacao' required><br>
        <label>Autor:</label>
        <select name='id_autor' required>
            <option value=''>Selecione</option>
            <?php while($autor = $autores->fetch_assoc()): ?>
                <option value='<?php echo $autor['id_autor']; ?>'><?php echo $autor['nome']; ?></option>
            <?php endwhile; ?>
        </select><br>
        <input type='submit' value='Cadastrar'>
    </form>
    <a href='read_livro.php'>Ver livros</a>
</body>
</html>
