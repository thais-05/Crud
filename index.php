<?php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);
$mysqli = include __DIR__ . '/PHP/conexao.php';


// Consulta para pegar todos os dados da tabela "corretores"

$conexao = $mysqli->prepare("SELECT id, nome, creci, CPF FROM corretores ORDER BY id DESC");
$conexao->execute();
$dados = $conexao->get_result();
error_log("1");
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="./CSS/Formulario.css">
    <title>Bootstrap</title>
</head>
<body>
    <main class="d-flex justify-content-center align-items-center vh-100">
    <div class="divfundo">
    <h1 class="text-center cortexto" id="form-title">Cadastro de Corretor</h1>
    <div class="d-flex mt-5 d-flex justify-content-center gap-5 cortexto divformacao">
            <div class="divform ">
            <h2>Digite os seus dados</h2>
                 <form method="POST" action="./PHP/cadastrarinfo.php" id="form-corretor">
                <input type="hidden" name="id" id="user-id" value="">
                <div class="d-flex gap-2 mt-4 mb-3">
                    <input type="text" placeholder="Digite o CPF" name="cpf" id="user-cpf" class="form-control input" minlength="11" required>
                    <input type="text" placeholder="Digite o Creci" name="creci" id="user-creci" class="form-control input" minlength="2" maxlength="4" required>
                </div>
                <input type="text" placeholder="Digite seu nome" name="nome" id="user-nome" class="form-control input" minlength="2" maxlength="10" required>
                <div class="d-flex justify-content-center">
                <button type="submit" class="btn form-control estilo mt-2 text-center align-items-center" id="submit-btn">Enviar</button>
                
                <button type="button" class="btn form-control estilo mt-2 " id="cancel-btn" style="display:none;" onclick="cancelarEdicao()">Cancelar</button>
                </div>
            </form>
            </div>
            <div class="tabela">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Id</th>
                        <th>Nome</th>
                        <th>Creci</th>
                        <th>CPF</th>
                        <th>Edições</th>
                    </tr>
                </thead>
                    <?php
                    error_log("2");
                    function formatarCPF($cpf) {
                        return preg_replace("/(\d{3})(\d{3})(\d{3})(\d{2})/", "$1.$2.$3-$4", $cpf);
                    }

                    if ($dados->num_rows > 0) {
  					  while ($row = $dados->fetch_assoc()) {
                            echo "<tr data-id='" . $row['id'] . "'>";
                            echo "<td>" . $row['id'] . "</td>";
                            echo "<td>" . $row['nome'] . "</td>";
                            echo "<td>" . $row['creci'] . "</td>";
                            echo "<td>" . formatarCPF($row['CPF']) . "</td>";
                            echo "<td>
                                    <button onclick='editar(" . $row['id'] . ")' class='botao'><p>Editar</p></button>
                                    <button onclick='excluir(" . $row['id'] . ")' class='botao'><p>Excluir</p></button>
                                  </td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='5'>Nenhum corretor cadastrado</td></tr>";
                    }
                    error_log("3");
                    ?>
                </tbody>
            </table>
        </div>
        </div>
    </main>
    <div class="divimg">
            <img src="./IMG/Imagem-mulher.png" alt="" class="img">
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

    <script src="./JS/criarLinha.js"></script>

        <!-- SweetAlert para mensagens de sucesso -->
        <script>
        document.addEventListener("DOMContentLoaded", function () {
            <?php
            if(isset($_SESSION['erro'])){

                echo "alert('{$_SESSION['erro']}');";

                unset($_SESSION['erro']);
}

            
            if (isset($_SESSION['info'])) {
                echo "Swal.fire({";
                if ($_SESSION['info'] == 1) {
                    echo "title: 'Sucesso!', text: 'Cadastro realizado com sucesso!', icon: 'success'";
                } elseif ($_SESSION['info'] == 2) {
                    echo "title: 'Sucesso!', text: 'Edição realizada com sucesso!', icon: 'info'";
                } elseif ($_SESSION['info'] == 3) {
                    echo "title: 'Sucesso!', text: 'Exclusão realizada com sucesso!', icon: 'warning'";
                }
                echo "});";

                // Limpa a sessão para não exibir novamente
                unset($_SESSION['info']);

            }
            ?>
        });
        </script>
    </body>
</html>
<?php
$mysqli->close();
error_log("4");
?>