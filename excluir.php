<?php
include 'conexao.php';

// (Req 3.d.i) Recebe o ID para deletar
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $sql = "DELETE FROM livros WHERE id=$id";

    // (Req 3.d.iii) Mensagem de sucesso e redirecionamento
    if ($conn->query($sql) === TRUE) {
        echo "<script>
            alert('Livro deletado com sucesso!');
            window.location.href = 'livros.php';
        </script>";
    } else {
        echo "<script>
            alert('Erro ao deletar: " . $conn->error . "');
            window.location.href = 'livros.php';
        </script>";
    }
} else {
    header("Location: livros.php");
}
?>