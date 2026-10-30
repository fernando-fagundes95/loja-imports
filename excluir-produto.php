<?php
// excluir-produto.php
include("conexao.php");

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // 1. Buscar o nome correto da imagem (coluna 'imagem') antes de deletar
    $sql_foto = "SELECT imagem FROM produtos WHERE id = $id";
    $res_foto = $conexao->query($sql_foto);
    
    if ($res_foto && $res_foto->num_rows > 0) {
        $produto = $res_foto->fetch_assoc();
        $nome_imagem = $produto['imagem'];
        
        // Caminho da pasta onde ficam salvas as fotos dos seus perfumes
        $caminho_final = "IMG-Bellafagundes/" . $nome_imagem;
        
        // Se a foto existir fisicamente na pasta, ela é apagada para economizar espaço
        if (file_exists($caminho_final)) {
            unlink($caminho_final);
        }
    }

    // 2. Deleta o produto do banco de dados definitivamente
    $sql_deletar = "DELETE FROM produtos WHERE id = $id";
    
    if ($conexao->query($sql_deletar) === TRUE) {
        echo "<script>
                alert('Perfume excluído com sucesso!');
                window.location.href = 'listar-produtos.php';
              </script>";
    } else {
        echo "Erro ao excluir: " . $conexao->error;
    }
} else {
    header("Location: listar-produtos.php");
}

$conexao->close();
?>
