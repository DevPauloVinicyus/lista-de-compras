<?php
include 'conexao.php';

$acao = $_GET['acao'] ?? '';

switch ($acao) {

    // LISTAR
    case 'listar':
        $result = $conn->query("SELECT * FROM produtos ORDER BY id DESC");

        $dados = [];
        while ($row = $result->fetch_assoc()) {
            $dados[] = $row;
        }

        echo json_encode($dados);
        break;


    // INSERIR
    case 'inserir':

    $nome = $_POST['nome'] ?? '';
    $qtd  = $_POST['quantidade'] ?? 0;
    $preco = $_POST['preco'] ?? 0;

    if (!$nome || !$qtd || !$preco) {
        echo json_encode(['status' => 'erro', 'msg' => 'Dados inválidos']);
        exit;
    }

    $sql = "INSERT INTO produtos (nome, quantidade, preco)
            VALUES ('$nome', '$qtd', '$preco')";

    if ($conn->query($sql)) {
        echo json_encode(['status' => 'ok']);
    } else {
        echo json_encode([
            'status' => 'erro',
            'msg' => $conn->error
        ]);
    }

    break;


    // DELETAR
    case 'deletar':
        $id = $_POST['id'];
        $conn->query("DELETE FROM produtos WHERE id = $id");
        echo true;
        break;


    // ATUALIZAR
    case 'atualizar':
        $id = $_POST['id'];
        $nome = $_POST['nome'];
        $qtd = $_POST['quantidade'];
        $preco = $_POST['preco'];

        $conn->query("
            UPDATE produtos 
            SET nome='$nome', quantidade='$qtd', preco='$preco'
            WHERE id=$id
        ");

        echo true;
        break;


    // TOGGLE CHECK
    case 'toggle':
        $id = $_POST['id'];

        $conn->query("
            UPDATE produtos 
            SET selecionado = NOT selecionado
            WHERE id = $id
        ");

        echo true;
        break;
}