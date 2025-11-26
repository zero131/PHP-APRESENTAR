<?php include 'conexao.php'; ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adicionar Livro</title>
    <link id="theme-link" rel="stylesheet" href="css/style-claro.css">
    <script src="js/tema.js" defer></script>
</head>
<body>
    <header>
        <nav>
            <ul>
                <li><a href="index.php">Início</a></li>
                <li><a href="livros.php">Meus Livros</a></li>
                <li><a href="contato.php">Contato</a></li>
                <li><a href="equipe.php">Equipe</a></li>
            </ul>
        </nav>
        <button id="theme-toggle">Alternar Tema</button>
    </header>

    <main>
        <section>
            <h2>Novo Livro</h2>
            <!-- O enctype é obrigatório para enviar arquivos -->
            <form action="adicionar.php" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Título:</label>
                    <input type="text" name="titulo" required>
                </div>
                <div class="form-group">
                    <label>Autor:</label>
                    <input type="text" name="autor" required>
                </div>
                <div class="form-group">
                    <label>Ano:</label>
                    <input type="number" name="ano" required>
                </div>
                <div class="form-group">
                    <label>Gênero:</label>
                    <input type="text" name="genero" required>
                </div>
                
                <!-- CAMPO DE UPLOAD REAL -->
                <div class="form-group">
                    <label>Capa do Livro (Imagem):</label>
                    <!-- accept="image/*" faz com que só apareçam imagens para selecionar -->
                    <input type="file" name="arquivo_foto" accept="image/*" required>
                </div>

                <div class="form-group">
                    <button type="submit" name="enviar">Cadastrar</button>
                </div>
            </form>
        </section>
    </main>

    <?php
    if (isset($_POST['enviar'])) {
        $titulo = $_POST['titulo'];
        $autor = $_POST['autor'];
        $ano = $_POST['ano'];
        $genero = $_POST['genero'];

        // --- LÓGICA DE UPLOAD ---
        // Verifica se um arquivo foi enviado e se não houve erro no upload
        if (isset($_FILES['arquivo_foto']) && $_FILES['arquivo_foto']['error'] === UPLOAD_ERR_OK) {
            
            $arquivo = $_FILES['arquivo_foto'];
            
            // Pasta onde a imagem será salva (certifique-se que ela existe na raiz do seu projeto)
            $pastaDestino = "img/";
            
            // Gera um nome único para o arquivo para evitar conflitos
            $nomeArquivo = uniqid() . "_" . basename($arquivo['name']);
            
            // Caminho completo onde o arquivo será salvo
            $caminhoCompleto = $pastaDestino . $nomeArquivo;

            // Tenta mover o arquivo da pasta temporária do servidor para a pasta img/
            if (move_uploaded_file($arquivo['tmp_name'], $caminhoCompleto)) {
                
                // SUCESSO: O arquivo foi salvo. Agora salvamos o caminho no banco de dados.
                $sql = "INSERT INTO livros (titulo, autor, ano, genero, capa) VALUES ('$titulo', '$autor', '$ano', '$genero', '$caminhoCompleto')";

                if ($conn->query($sql) === TRUE) {
                    echo "<script>
                        alert('Livro cadastrado com sucesso!');
                        window.location.href = 'livros.php';
                    </script>";
                } else {
                    echo "<script>alert('Erro ao salvar no Banco de Dados: " . $conn->error . "');</script>";
                }

            } else {
                echo "<script>alert('Erro ao mover o arquivo para a pasta img. Verifique se a pasta existe.');</script>";
            }
        } else {
            echo "<script>alert('Por favor, selecione uma imagem válida ou verifique se houve erro no upload.');</script>";
        }
    }
    ?>
    
    <footer><p>&copy; 2025 - Projeto de Desenvolvimento Web</p></footer>
</body>
</html>