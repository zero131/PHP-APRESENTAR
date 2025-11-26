<?php 
include 'conexao.php'; 

// Busca os dados do livro para preencher o formulário
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM livros WHERE id=$id";
    $result = $conn->query($sql);
    $livro = $result->fetch_assoc();
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Editar Livro</title>
    <link id="theme-link" rel="stylesheet" href="css/style-claro.css">
    <script src="js/tema.js" defer></script>
</head>
<body>
    <header>
        <nav>
            <ul>
                <li><a href="index.php">Início</a></li>
                <li><a href="livros.php">Meus Livros</a></li>
            </ul>
        </nav>
        <button id="theme-toggle">Alternar Tema</button>
    </header>

    <main>
        <section>
            <h2>Editar Livro</h2>
            <!-- (Req 3.c.i) Formulário de edição preenchido -->
            <form action="editar.php?id=<?php echo $id; ?>" method="POST">
                <div class="form-group">
                    <label>Título:</label>
                    <input type="text" name="titulo" value="<?php echo $livro['titulo']; ?>" required>
                </div>
                <div class="form-group">
                    <label>Autor:</label>
                    <input type="text" name="autor" value="<?php echo $livro['autor']; ?>" required>
                </div>
                <div class="form-group">
                    <label>Ano:</label>
                    <input type="number" name="ano" value="<?php echo $livro['ano']; ?>" required>
                </div>
                <div class="form-group">
                    <label>Gênero:</label>
                    <input type="text" name="genero" value="<?php echo $livro['genero']; ?>" required>
                </div>
                <div class="form-group">
                    <label>Caminho da Imagem:</label>
                    <input type="text" name="capa" value="<?php echo $livro['capa']; ?>" required>
                </div>
                <div class="form-group">
                    <button type="submit" name="atualizar">Atualizar</button>
                </div>
            </form>
        </section>
    </main>

    <?php
    // (Req 3.c) Processar a atualização
    if (isset($_POST['atualizar'])) {
        $titulo = $_POST['titulo'];
        $autor = $_POST['autor'];
        $ano = $_POST['ano'];
        $genero = $_POST['genero'];
        $capa = $_POST['capa'];

        $sql = "UPDATE livros SET titulo='$titulo', autor='$autor', ano='$ano', genero='$genero', capa='$capa' WHERE id=$id";

        if ($conn->query($sql) === TRUE) {
            // (Req 3.c.ii) Mensagem de sucesso e redirecionamento
            echo "<script>
                alert('Livro atualizado com sucesso!');
                window.location.href = 'livros.php';
            </script>";
        } else {
            echo "<script>alert('Erro ao atualizar: " . $conn->error . "');</script>";
        }
    }
    ?>
    <footer><p>&copy; 2025</p></footer>
</body>
</html>