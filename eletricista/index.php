<?php
// 1. Conecta ao banco de dados usando o seu arquivo existente
include_once("conexao.php");

// 2. Busca todos os agendamentos salvos para exibir na tabela ao lado do formulário
$sql = "SELECT * FROM agendamentos ORDER BY data_servico ASC, horario ASC";
$resultado = $conexao->query($sql);
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://googleapis.com">
    <link rel="preconnect" href="https://gstatic.com" crossorigin>
    <link href="https://googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- Link para o seu CSS unificado com atualizador de versão -->
    <link rel="stylesheet" href="styles.css?v=5">
    <link rel="stylesheet" href="https://cloudflare.com">
    <title>Meu Site novo - Eletricista</title>
</head>

<body>
    
    <header class="topo-site">
        <div class="container">
            <h1>Nao perca <samp class="cor"> tempo</samp> e nem <samp class="cor">dinheiro, <br></samp> contrate quem entende do assunto! <br></h1>
            <p>Serviço com excelencia e profissionalismo <br> a um preço acessivel.</p>
            <button class="botao">Fazer orçamento agora </button>
        </div>
    </header>

    <!--Secao numero 1 -->
    <section class="secao-1">
        <div class="gred1">
            <h2>Vc sabia que sua familia corre <br>serios riscos de vida com uma <br>instalação antiga ou <br>mal feita?</h2>
            <p>Mais do que garantir o fornecimento de energia, os eletricistas desempenham um papel essencial na segurança elétrica. A eletricidade, apesar de ser indispensável para a vida moderna, também pode representar grandes riscos se não for manuseada corretamente.</p>
        </div>
        <img class="img-secao-1" src="https://pinimg.com" alt="Eletricista trabalhando">
    </section>

    <!-- SEÇÃO INTEGRADA: Form e Painel juntos no meio do seu site -->
    <section class="secao-agendamento">
        <div class="container-sistema-unificado">
            
            <!-- Formulário de Agendamento -->
            <div class="caixa-formulario">
                <form id="form-agendamento" action="salvar_agendamento.php" method="POST">
                    <h2>Agendar Eletricista ⚡</h2>
                    
                    <label for="nome">Nome Completo:</label>
                    <input type="text" name="nome" placeholder="Seu nome" required>
                    
                    <label for="telefone">WhatsApp / Telefone:</label>
                    <input type="text" name="telefone" placeholder="(00) 00000-0000" required>
                    
                    <label for="data_servico">Data do Serviço:</label>
                    <input type="date" name="data_servico" required>
                    
                    <label for="horario">Horário:</label>
                    <input type="time" name="horario" required>
                    
                    <label for="descricao">Descrição do Problema:</label>
                    <textarea name="descricao" placeholder="Ex: Troca de disjuntor, chuveiro queimado..." required></textarea>
                    
                    <button type="submit" class="btn-confirmar">Confirmar Agendamento</button>
                </form>
            </div>

            <!-- Painel de Gerenciamento de Agendamentos -->
            <div class="caixa-painel-tabela">
                <h3>Painel de Agendamentos Cadastrados</h3>
                <div class="tabela-responsiva">
                    <table>
                        <thead>
                            <tr>
                                <th>Nome</th>
                                <th>Telefone</th>
                                <th>Data</th>
                                <th>Hora</th>
                                <th>Descrição</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if ($resultado && $resultado->num_rows > 0) {
                                while($row = $resultado->fetch_assoc()) {
                                    $data_formatada = date('d/m/Y', strtotime($row['data_servico']));
                                    echo "<tr>";
                                    echo "<td>" . htmlspecialchars($row['nome']) . "</td>";
                                    echo "<td>" . htmlspecialchars($row['telefone']) . "</td>";
                                    echo "<td>" . $data_formatada . "</td>";
                                    echo "<td>" . htmlspecialchars($row['horario']) . "</td>";
                                    echo "<td>" . htmlspecialchars($row['descricao']) . "</td>";
                                    echo "<td><a href='excluir_agendamento.php?id=" . $row['id'] . "' class='btn-excluir' onclick='return confirm(\"Deseja realmente excluir?\")'>Excluir</a></td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr><td colspan='6' style='text-align:center; color:#fff;'>Nenhum agendamento cadastrado.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </section>

    <!--Inicio da secao 3-->
    <section class="secao-3">
        <div class="container">
            <h2> <samp class="cor-h2-secao-3"> O foco é </samp>solucionar o seu problema. </h2>
        </div>
    </section>

    <!--começo da secao 5-->
    <section class="secao-5">
        <h2>Minha Localização</h2>
        <iframe class="mapa" src="https://google.com" style="border:0; width:100%; height:400px;" allowfullscreen="" loading="lazy"></iframe>
    </section>

</body>
</html>
