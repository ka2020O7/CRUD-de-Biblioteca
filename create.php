<?php
include 'db.php';
if (isset($_GET['tipo']) && $_GET['tipo'] == 'autor') {
    if (isset($_POST['nome'])) {
        $nome = $_POST['nome'];
        $nacionalidade = $_POST['nacionalidade'];
        $ano_nascimento = $_POST['ano_nascimento'];
        $conn->query("INSERT INTO autores (nome, nacionalidade, ano_nascimento) VALUES ('$nome', '$nacionalidade', '$ano_nascimento')");
        echo "Autor cadastrado!<br>";
    }
    echo '<form method="post"><input name="nome" placeholder="Nome"><input name="nacionalidade" placeholder="Nacionalidade"><input name="ano_nascimento" placeholder="Ano de Nascimento"><button type="submit">Salvar</button></form>';
    echo '<a href="create.php">Voltar</a>';
    exit();
}
if (isset($_GET['tipo']) && $_GET['tipo'] == 'livro') {
    if (isset($_POST['titulo'])) {
        $titulo = $_POST['titulo'];
        $genero = $_POST['genero'];
        $ano_publicacao = $_POST['ano_publicacao'];
        $id_autor = $_POST['id_autor'];
        $conn->query("INSERT INTO livros (titulo, genero, ano_publicacao, id_autor) VALUES ('$titulo', '$genero', '$ano_publicacao', '$id_autor')");
        echo "Livro cadastrado!<br>";
    }
    $autores = $conn->query("SELECT id_autor, nome FROM autores");
    echo '<form method="post"><input name="titulo" placeholder="Título"><input name="genero" placeholder="Gênero"><input name="ano_publicacao" placeholder="Ano de Publicação"><select name="id_autor">';
    while($a = $autores->fetch_assoc()) echo '<option value="'.$a['id_autor'].'">'.$a['nome'].'</option>';
    echo '</select><button type="submit">Salvar</button></form>';
    echo '<a href="create.php">Voltar</a>';
    exit();
}
if (isset($_GET['tipo']) && $_GET['tipo'] == 'leitor') {
    if (isset($_POST['nome'])) {
        $nome = $_POST['nome'];
        $email = $_POST['email'];
        $telefone = $_POST['telefone'];
        $conn->query("INSERT INTO leitores (nome, email, telefone) VALUES ('$nome', '$email', '$telefone')");
        echo "Leitor cadastrado!<br>";
    }
    echo '<form method="post"><input name="nome" placeholder="Nome"><input name="email" placeholder="Email"><input name="telefone" placeholder="Telefone"><button type="submit">Salvar</button></form>';
    echo '<a href="create.php">Voltar</a>';
    exit();
}
if (isset($_GET['tipo']) && $_GET['tipo'] == 'emprestimo') {
    if (isset($_POST['id_livro'])) {
        $id_livro = $_POST['id_livro'];
        $id_leitor = $_POST['id_leitor'];
        $data_emprestimo = $_POST['data_emprestimo'];
        $conn->query("INSERT INTO emprestimos (id_livro, id_leitor, data_emprestimo) VALUES ('$id_livro', '$id_leitor', '$data_emprestimo')");
        echo "Empréstimo cadastrado!<br>";
    }
    $livros = $conn->query("SELECT id_livro, titulo FROM livros WHERE id_livro NOT IN (SELECT id_livro FROM emprestimos WHERE data_devolucao IS NULL)");
    $leitores = $conn->query("SELECT id_leitor, nome FROM leitores");
    echo '<form method="post"><select name="id_livro">';
    while($l = $livros->fetch_assoc()) echo '<option value="'.$l['id_livro'].'">'.$l['titulo'].'</option>';
    echo '</select><select name="id_leitor">';
    while($le = $leitores->fetch_assoc()) echo '<option value="'.$le['id_leitor'].'">'.$le['nome'].'</option>';
    echo '</select><input name="data_emprestimo" type="date"><button type="submit">Salvar</button></form>';
    echo '<a href="create.php">Voltar</a>';
    exit();
}
echo '<a href="create.php?tipo=autor">Novo Autor</a> | <a href="create.php?tipo=livro">Novo Livro</a> | <a href="create.php?tipo=leitor">Novo Leitor</a> | <a href="create.php?tipo=emprestimo">Novo Empréstimo</a>';
echo '<br><a href="read.php">Ver registros</a>';
