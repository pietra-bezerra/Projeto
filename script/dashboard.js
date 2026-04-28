//  Função para sair e voltar para o login
 
 function sair() {
            window.location.href = "../php/logout.php";
        }

        function confirmarExclusao(id) {
            if (confirm("Tem certeza que deseja excluir este produto?")) {
                window.location.href = "../php/cadastro.php?acao=excluir&id=" + id;
            }
        }