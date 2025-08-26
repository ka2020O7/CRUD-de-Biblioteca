<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biblioteca</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Biblioteca Virtual</h1>
        <nav style="margin: 10px 0;">
            <a href="index.php" style="margin-right:10px;">Início</a>
            <a href="create.php" style="margin-right:10px;">Cadastrar</a>
            <a href="read.php?tipo=autor" style="margin-right:10px;">Autores</a>
            <a href="read.php?tipo=livro" style="margin-right:10px;">Livros</a>
            <a href="read.php?tipo=leitor" style="margin-right:10px;">Leitores</a>
            <a href="emprestimos/index.php" style="font-weight:bold;">Empréstimos</a>
        </nav>
        <p>Bem-vindo à sua biblioteca!</p>
    </header>
    <main>
        <h2>Livros Disponíveis</h2>
        <div class="livros">
            <div class="livro">
                <strong>Título:</strong> Dom Casmurro<br>
                <strong>Autor:</strong> Machado de Assis
            </div>
            <div class="livro">
                <strong>Título:</strong> O Pequeno Príncipe<br>
                <strong>Autor:</strong> Antoine de Saint-Exupéry
            </div>
            <div class="livro">
                <strong>Título:</strong> Harry Potter e a Pedra Filosofal<br>
                <strong>Autor:</strong> J.K. Rowling
            </div>
        </div>
    </main>
</body>
</html>