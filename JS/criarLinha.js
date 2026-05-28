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
                document.getElementById("submit-btn").innerText = "Salvar";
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
            function mudarplaceholder() {
                const nome = document.getElementById("user-nome");
                const creci = document.getElementById("user-creci")
                const cpf = document.getElementById("user-cpf")

                if(window.innerWidth <= 1100){
                    nome.placeholder = "Nome";
                    creci.placeholder = "Creci";
                    cpf.placeholder = "Cpf";
                }
                if(window.innerWidth <= 850){
                    nome.placeholder = "Digite o seu nome";
                    creci.placeholder = "Digite o seu creci";
                    cpf.placeholder = "Digite o seu cpf";
                }
            }
            mudarplaceholder();
            window.addEventListener("resize", mudarplaceholder);

             