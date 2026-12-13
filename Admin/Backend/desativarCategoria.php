<?php
session_start();
require_once 'conexao.php';

if (!isset($_SESSION['tipo_usuario']) || $_SESSION['tipo_usuario'] !== 'admin') {
    header("Location: ../Frontend/index.php?erro=acesso_negado");
    exit;
}

// Captura o ID seja por POST ou GET
$idCategoria = 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['idCategoria'])) {
    $idCategoria = (int)$_POST['idCategoria'];
} else if (isset($_GET['id'])) {
    $idCategoria = (int)$_GET['id'];
}

if ($idCategoria > 0) {
    try {
        $stmt = $pdo->prepare("UPDATE categorias SET statusCategoria = 0 WHERE id_categoria = :id");
        $stmt->execute([':id' => $idCategoria]);

        if ($stmt->rowCount() > 0) {
            header("Location: ../Frontend/listarCategorias.php?status=desativado");
            exit;
        } else {
            // Se chegou aqui, o SQL rodou mas não alterou nenhuma linha (ex: tipo ENUM incompatível ou ID inexistente)
            die("AVISO: Nenhuma linha foi alterada no banco para o ID {$idCategoria}. Verifique no phpMyAdmin o tipo da coluna 'statusCategoria' (deve ser TINYINT(1)).");
        }
    } catch (\PDOException $e) {
        die("ERRO SQL AO DESATIVAR: " . $e->getMessage());
    }
} else {
    header("Location: ../Frontend/listarCategorias.php");
    exit;
}
?>