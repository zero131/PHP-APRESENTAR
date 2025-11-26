<?php include 'conexao.php'; ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meus Livros - Minha Biblioteca</title>
    <!-- Note que mantemos os seus arquivos CSS e JS de tema -->
    <link id="theme-link" rel="stylesheet" href="css/style-claro.css">
    <script src="js/tema.js" defer></script>
    <style>
        /* Estilos extras apenas para os botões desta página */
        .btn-acao { padding: 5px 10px; text-decoration: none; border-radius: 4px; color: white; margin-right: 5px; font-size: 0.9em; }
        .btn-editar { background-color: #f39c12; }
        .btn-excluir { background-color: #e74c3c; }
        .btn-novo { display: inline-block; background-color: #2ecc71; color: white; padding: 10px 15px; text-decoration: none; border-radius: 4px; margin-bottom: 15px; font-weight: bold;}
    </style>
</head>
<body>

    <header>
        <nav>
            <ul>
                <!-- Atualize os links para .php -->
                <li><a href="index.php">Início</a></li>
                <li><a href="livros.php">Meus Livros</a></li>
                <li><a href="contato.php">Contato</a></li>
                <li><a href="equipe.php">Equipe</a></li>
            </ul>
        </nav>
        <button id="theme-toggle">Alternar Tema</button>
    </header>

    <main>
        <section id="livros">
            <h2>Catálogo de Livros</h2>
            <p>Gerencie sua coleção abaixo.</p>
            
            <!-- Botão para Adicionar Novo -->
            <a href="adicionar.php" class="btn-novo">+ Adicionar Novo Livro</a>

            <table>
                <thead>
                    <tr>
                        <th>Capa</th>
                        <th>Título</th>
                        <th>Autor(a)</th>
                        <th>Ano</th>
                        <th>Gênero</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // AQUI ESTÁ A MÁGICA DO PHP
                    // Em vez de esperar o JS, o PHP monta a tabela agora mesmo
                    
                    $sql = "SELECT * FROM livros";
                    $result = $conn->query($sql);

                    if ($result->num_rows > 0) {
                        while($row = $result->fetch_assoc()) {
                            echo "<tr>";
                            // Note a classe 'book-cover' para manter o estilo
                            echo "<td><img src='" . $row["capa"] . "' class='book-cover' alt='Capa'></td>";
                            echo "<td>" . $row["titulo"] . "</td>";
                            echo "<td>" . $row["autor"] . "</td>";
                            echo "<td>" . $row["ano"] . "</td>";
                            echo "<td>" . $row["genero"] . "</td>";
                            echo "<td>
                                    <a href='editar.php?id=" . $row["id"] . "' class='btn-acao btn-editar'>Editar</a>
                                    <a href='#' onclick='confirmarExclusao(" . $row["id"] . ")' class='btn-acao btn-excluir'>Excluir</a>
                                  </td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='6'>Nenhum livro encontrado.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </section>
    </main>

    <footer>
        <p>&copy; 2025 - Projeto de Desenvolvimento Web</p>
    </footer>

    <script>
        // Pequeno script apenas para confirmar a exclusão
        function confirmarExclusao(id) {
            if (confirm("Tem certeza que deseja deletar este livro?")) {
                window.location.href = "excluir.php?id=" + id;
            }
        }
    </script>
</body>
</html>