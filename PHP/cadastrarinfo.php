<?php
require 'conexao.php';
session_start();
// Verifica se os dados foram enviados via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) ? $_POST['id'] : '';  // Pega o ID se existir
    $nome = $_POST['nome'];
    $creci = $_POST['creci'];
    $cpf = $_POST['cpf'];

    $cpf = preg_replace('/\D/', '', $cpf);

    $consCpf =  $conn->prepare("SELECT * FROM corretores WHERE CPF = ?");
    $consCpf->bind_param("s", $cpf);
    $consCpf->execute();
    $dados = $consCpf->get_result();
    $existe = false;

    
    if (!empty($id)) {
        // Atualizar os dados do corretor no banco de dados
        $sql = "UPDATE corretores SET nome=?, creci=?, CPF=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssi", $nome, $creci, $cpf, $id);
        //se for apenas alterar os dados a variavel vai valer 2
        $_SESSION['info'] = "2";
    } 
    else{
        if($dados->num_rows > 0){
         header("Location: ../index.php");
         $_SESSION['erro'] = "CPF já cadastrado!";
          exit();
          }
          else{
        // Inserir um novo corretor
        $sql = "INSERT INTO corretores (nome, creci, CPF) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sss", $nome, $creci, $cpf);
        //se for adicionar um novo usuario a variavel vai valer 1
        $_SESSION['info'] = "1";
        }
    }

    
    
    
    if ($stmt->execute()) {
        // Redireciona de volta para a página principal
        header("Location: ../index.php");
        exit();
    }
}
?>
