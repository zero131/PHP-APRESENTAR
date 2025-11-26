<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Início - Minha Biblioteca</title>
    <!-- Link para o CSS (será alterado pelo JS) -->
    <link id="theme-link" rel="stylesheet" href="css/style-claro.css">
    <!-- Script do TEMA (carrega em todas as páginas) -->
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
        <!-- (Req 3.d) Botão de tema adicionado -->
        <button id="theme-toggle">Alternar Tema</button>
    </header>

    <main>
        <section id="home">
            <h1>Bem-vindo à sua Biblioteca Pessoal</h1>
            <p>Esta aplicação foi criada para ajudar você a gerenciar e catalogar sua coleção de livros.</p>
            <p>Aqui, você pode visualizar os livros que já foram adicionados à sua estante virtual. Futuramente, será possível adicionar novos títulos, editar as informações dos livros existentes e remover aqueles que você não possui mais, realizando todas as operações de um CRUD (Create, Read, Update, Delete).</p>
            <p>Navegue pelo menu acima para explorar as funcionalidades.</p>
        </section>
    </main>

    <footer>
        <p>&copy; 2025 - Projeto de Desenvolvimento Web</p>
    </footer>

</body>
</html>