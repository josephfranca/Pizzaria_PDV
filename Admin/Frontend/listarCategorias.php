<?php
session_start();
require_once '../Backend/conexao.php';

if (!isset($_SESSION['tipo_usuario']) || $_SESSION['tipo_usuario'] !== 'admin') {
    header("Location: index.php?erro=acesso_negado");
    exit;
}

try {
    $stmt = $pdo->query("SELECT id_categoria, nomeCategoria, statusCategoria FROM categorias ORDER BY id_categoria DESC");
    $categorias = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (\PDOException $e) {
    die("ERRO AO BUSCAR CATEGORIAS: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Categorias - PDV</title>
    <link rel="stylesheet" href="/Pizzaria_PDV/Admin/Frontend/Assets/CSS/listarCategorias.css?v=1">
</head>
<body>

    <div class="tabela-painel">
        <div class="tabela-header">
            <h1>Categorias Cadastradas</h1>
            <p class="subtitulo">Gerenciamento dos setores do cardápio</p>
        </div>

        <div style="margin-bottom: 20px; text-align: right;">
            <a href="criarCategoria.php" class="btn-novo">+ Nova Categoria</a>
        </div>

        <div class="tabela-conteudo">
            <table class="tabela-dados">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome da Categoria</th>
                        <th>Status</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($categorias)): ?>
                        <?php foreach ($categorias as $cat): ?>
                            <?php 
                                $valStatus = strtolower(trim($cat['statusCategoria']));
                                $isAtivo = ($valStatus === '1' || $valStatus === 'ativo' || $valStatus == 1);
                            ?>
                            <tr>
                                <td><?php echo $cat['id_categoria']; ?></td>
                                <td><?php echo htmlspecialchars($cat['nomeCategoria']); ?></td>
                                <td>
                                    <span class="badge <?php echo $isAtivo ? 'status-ativo' : 'status-inativo'; ?>">
                                        <?php echo $isAtivo ? 'Ativo' : 'Inativo'; ?>
                                    </span>
                                </td>
                               <td>
                                    <?php if ($isAtivo): ?>
                                        <a href="../Backend/desativarCategoria.php?id=<?php echo $cat['id_categoria']; ?>" 
                                        class="btn-acao btn-desativar"
                                        onclick="return confirm('Tem certeza que deseja desativar esta categoria?');">
                                        Desativar
                                        </a>
                                    <?php else: ?>
                                        <a href="../Backend/reativarCategoria.php?id=<?php echo $cat['id_categoria']; ?>" 
                                        class="btn-acao btn-reativar"
                                        onclick="return confirm('Deseja reativar esta categoria?');">
                                        Reativar
                                        </a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" style="text-align: center;">Nenhuma categoria encontrada.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="tabela-rodape">
            <a href="telaADM.php" class="btn-voltar">← Voltar ao Painel</a>
        </div>
    </div>

    <!-- FEEDBACK VIA ALERT -->
    <?php if (isset($_GET['status'])): ?>
        <script>
            const status = "<?php echo htmlspecialchars($_GET['status']); ?>";
            if (status === 'sucesso') {
                alert('Categoria cadastrada com sucesso!');
            } else if (status === 'desativado') {
                alert('Categoria desativada com sucesso!');
            } else if (status === 'erro_sistema') {
                alert('Ocorreu um erro ao processar a operação.');
            }
        </script>
    <?php endif; ?>

</body>
</html>