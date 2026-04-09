<?php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);
$mysqli = include __DIR__ . '/PHP/conexao.php';

// Consulta para pegar todos os dados da tabela "corretores"


$euteamo = $mysqli->prepare("SELECT id, nome, creci, CPF FROM corretores");
$euteamo->execute();
$amomais = $euteamo->get_result();
error_log("1");
?>
<!doctype html>
<html lang="pt-br">
    <head>
        <title>Cadastro de Corretor</title>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="./CSS/Formulario.css">
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script> <!-- SweetAlert -->
    </head>

    <body>
        <div id="desing" class="container mt-4">
            <h3 id="form-title">Cadastro de Corretor</h3>
            <br>
            <form method="POST" action="./PHP/cadastrarinfo.php" id="form-corretor">
                <input type="hidden" name="id" id="user-id" value="">
                <div class="d-flex gap-2">
                    <input type="text" placeholder="Digite seu CPF" name="cpf" id="user-cpf" class="form-control input" minlength="11" required>
                    <input type="text" placeholder="Digite seu Creci" name="creci" id="user-creci" class="form-control input" minlength="2" required>
                </div>
                <br>
                <input type="text" placeholder="Digite seu nome" name="nome" id="user-nome" class="form-control input" minlength="2" required>
                <br>
                <button type="submit" class="btn form-control estilo" id="submit-btn">Enviar</button>
                <button type="button" class="btn btn-secondary form-control estilo mt-2" id="cancel-btn" style="display:none;" onclick="cancelarEdicao()">Cancelar</button>
            </form>
        </div>
        <br>
        <div id="centro" class="container">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Id</th>
                        <th>Nome</th>
                        <th>Creci</th>
                        <th>CPF</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    error_log("2");
                    function formatarCPF($cpf) {
                        return preg_replace("/(\d{3})(\d{3})(\d{3})(\d{2})/", "$1.$2.$3-$4", $cpf);
                    }

                    if ($amomais->num_rows > 0) {
  					  while ($row = $amomais->fetch_assoc()) {
                            echo "<tr data-id='" . $row['id'] . "'>";
                            echo "<td>" . $row['id'] . "</td>";
                            echo "<td>" . $row['nome'] . "</td>";
                            echo "<td>" . $row['creci'] . "</td>";
                            echo "<td>" . formatarCPF($row['CPF']) . "</td>";
                            echo "<td>
                                    <button onclick='editar(" . $row['id'] . ")'>Editar</button>
                                    <button onclick='excluir(" . $row['id'] . ")'>Excluir</button>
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

        <script>
            document.addEventListener("DOMContentLoaded", function () {
                const cpfInput = document.getElementById("user-cpf");
                const form = document.getElementById("form-corretor");

                cpfInput.addEventListener("input", function () {
                    let cpf = cpfInput.value.replace(/\D/g, "");
                    if (cpf.length > 11) cpf = cpf.slice(0, 11);
                    
                    if (cpf.length > 10) {
                        cpfInput.value = cpf.replace(/(\d{3})(\d{3})(\d{3})(\d{1,2})/, "$1.$2.$3-$4");
                    } else if (cpf.length >= 7) {
                        cpfInput.value = cpf.replace(/(\d{3})(\d{3})(\d{1,3})/, "$1.$2.$3");
                    } else if (cpf.length >= 4) {
                        cpfInput.value = cpf.replace(/(\d{3})(\d{1,3})/, "$1.$2");
                    } else {
                        cpfInput.value = cpf;
                    }
                });

                form.addEventListener("submit", function (e) {
                    const cpf = cpfInput.value.replace(/\D/g, "");
                    if (cpf.length !== 11) {
                        e.preventDefault();
                        Swal.fire({
                            title: "Erro",
                            text: "O CPF deve conter exatamente 11 números.",
                            icon: "error"
                        });
                    }
                });
            });

            function editar(id) {
                document.getElementById("form-title").innerText = "Editar Corretor";
                document.getElementById("submit-btn").innerText = "Salvar Alterações";
                document.getElementById("cancel-btn").style.display = "block";

                const linha = document.querySelector(`tr[data-id='${id}']`);
                if (linha) {
                    document.getElementById("user-id").value = id;
                    document.getElementById("user-nome").value = linha.children[1].innerText;
                    document.getElementById("user-creci").value = linha.children[2].innerText;
                    document.getElementById("user-cpf").value = linha.children[3].innerText;
                }
            }

            function cancelarEdicao() {
                document.getElementById("form-title").innerText = "Cadastro de Corretor";
                document.getElementById("submit-btn").innerText = "Enviar";
                document.getElementById("cancel-btn").style.display = "none";
                document.getElementById("form-corretor").reset();
                document.getElementById("user-id").value = "";
            }

            function excluir(id) {
                if (confirm("Tem certeza que deseja excluir este corretor?")) {
                    window.location.href = "./PHP/excluir.php?id=" + id;
                }
            }
        </script>

        <!-- SweetAlert para mensagens de sucesso -->
        <script>
        document.addEventListener("DOMContentLoaded", function () {
            <?php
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