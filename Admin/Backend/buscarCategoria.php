<?php
 session_start();
 require_once 'conexao.php';
 
 //Limpando as saídas anteriores
 if(ob_get_length()) ob_clean();
 
 //Definindo o cabeçalho HTTP indicando que a resposta será em JSON
 header('Content-type: application/json');


 //Verificação de tipo de usuário, se não for admin retorna mensagem de erro
 if(!isset($_SESSION['tipo_usuario']) || $_SESSION['tipo_usuario'] !== 'admin') {
    echo json_encode([
        'sucesso' => false,
        'mensagem' => 'Acesso negado'
    ]);
    exit;
 }
    $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

    if($id > 0){
            try{
                $stmt = $pdo->prepare("SELECT nomeCategoria, statusCategoria FROM categorias WHERE id_categoria = :id");
                $stmt->execute([':id' => $id]);

                $categoria = $stmt->fetch(PDO::FETCH_ASSOC);

                if($categoria){
                    echo json_encode([
                        'sucesso' => true,
                        'nome' => $categoria['nomeCategoria'],
                        'status' => $categoria['statusCategoria']
                    ]);
                }else{
                    echo json_encode([
                        'sucesso' => false,
                        'mensagem' => 'Categoria não encontrada'
                    ]);
                }
            } catch (\PDOException $e){
                echo json_encode([
                    'sucesso' => false,
                    'mensagem' => 'Erro de banco de dados'
                ]);
            }
    }else{
        echo json_encode([
            'sucesso' => false,
            'mensagem' => 'Digite um ID válido'
        ]);
    }
?>