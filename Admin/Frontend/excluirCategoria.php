<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Excluir Categoria</title>
    <!-- Caminho corrigido para o CSS relativo ao Frontend -->
    <link rel="stylesheet" href="Assets/CSS/excluirCategoria.css">
</head>
<body>
    <div class="formulario-painel">
        <div class="formulario-header">
            <h1>Excluir Categoria</h1>
        </div>
        <form action="../Backend/desativarCategoria.php" method="POST" class="formulario-corpo" onsubmit="return confirm('Tem certeza que deseja desativar esta categoria?');">

            <div class="campo-grupo">
                <label for="idCategoria">ID Categoria</label>
                <input type="number" name="idCategoria" id="idCategoria" placeholder="Digite o ID da categoria" required min="1">
            </div>

            <div class="campo-grupo">
                <label for="nomeCategoria">Nome da Categoria</label>
                <input type="text" id="nomeCategoria" name="nomeCategoria" placeholder="O nome aparecerá aqui automaticamente..." readonly class="input-bloqueado">
            </div>

            <div class="caixa-aviso">
                <p><strong>Aviso:</strong> A operação apenas desativará a categoria no sistema, evitando a perda de itens vinculados a ela.</p>
            </div>

            <button type="submit" id="btnExcluir" class="btn-excluir" disabled>Excluir (Desativar)</button>

            <div class="formulario-rodape">
                <a href="telaCategorias.html" class="btn-cancelar">Cancelar</a>
            </div>
        </form>
    </div>

    <script>
    const inputId = document.getElementById('idCategoria');
    const inputNome = document.getElementById('nomeCategoria');
    const btnExcluir = document.getElementById('btnExcluir');

    inputId.addEventListener('input', function() {
        const id = this.value;

        if (id > 0) {
            // Caminho correto para o Backend estando dentro de Admin/Frontend/
            fetch(`../Backend/buscarCategoria.php?id=${id}`)
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`Erro na requisição: ${response.status}`);
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.sucesso) {
                        inputNome.value = data.nome;
                        btnExcluir.disabled = false;
                    } else {
                        inputNome.value = data.mensagem;
                        btnExcluir.disabled = true;
                    }
                })
                .catch(error => {
                    console.error("Erro no Fetch:", error);
                    inputNome.value = "Erro ao buscar categoria";
                    btnExcluir.disabled = true;
                });
        } else {
            inputNome.value = "";
            btnExcluir.disabled = true;
        }
    });
</script>
</body>
</html>