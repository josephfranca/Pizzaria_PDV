<?php
session_start();
require_once 'conexao.php';

// Trava de segurança: impede que usuários não-administradores executem o script
if (!isset($_SESSION['tipo_usuario']) || $_SESSION['tipo_usuario'] !== 'admin') {
    header("Location: ../Frontend/index.php?erro=acesso_negado");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nomeCategoria = trim($_POST['nome_categoria'] ?? '');
    $statusCategoria = 1; //Forçando que venha ativo no banco

    // Validação para impedir cadastro com nome em branco
    if (empty($nomeCategoria)) {
        header("Location: ../Frontend/criarCategoria.php?status=campo_vazio");
        exit;
    }

    try {
        // Checa duplicidade usando nomeCategoria antes de inserir
        $stmtChecar = $pdo->prepare("SELECT id_categoria FROM categorias WHERE nomeCategoria = :nome");
        $stmtChecar->execute([':nome' => $nomeCategoria]);

        if ($stmtChecar->rowCount() > 0) {
            header("Location: ../Frontend/criarCategoria.php?status=ja_existe");
            exit;
        }

        // Insere no banco com statusCategoria garantido como 1 (Ativo)
        $stmt = $pdo->prepare("INSERT INTO categorias (nomeCategoria, statusCategoria) VALUES (:nome, :status)");
        $stmt->execute([
            ':nome'   => $nomeCategoria,
            ':status' => $statusCategoria
        ]);

        // Redireciona para a listagem exibindo o alerta de sucesso
        header("Location: ../Frontend/listarCategorias.php?status=sucesso");
        exit;

    } catch (\PDOException $e) {
        die("ERRO AO SALVAR NO BANCO: " . $e->getMessage());
    }
} else {
    // Se alguém tentar acessar o arquivo direto pela URL sem enviar o formulário
    header("Location: ../Frontend/criarCategoria.php");
    exit;
}
?>