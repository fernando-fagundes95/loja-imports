<?php
// Inclui o arquivo de conexão que criamos
include("conexao.php");

// Busca os produtos cadastrados filtrando pela pesquisa se o usuário digitou algo

$busca = isset($_GET['busca']) ? $conexao->real_escape_string($_GET['busca']) : '';

if ($busca != '') {
    // Se o cliente buscou algo, procura por nome, marca ou descrição, mantendo a ordem dos mais novos


    $sql = "SELECT * FROM produtos WHERE 
                (nome LIKE '%$busca%' OR marca LIKE '%$busca%' OR descricao LIKE '%$busca%') 
                AND categoria != 'Skincare'
                ORDER BY id DESC";
} else {
    // Se não buscou nada, roda a query original ignorando o Skincare
    $sql = "SELECT * FROM produtos WHERE promocao = 0 AND categoria != 'Skincare' ORDER BY id DESC";
}



$resultado = $conexao->query($sql);
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bella Fagundes Imports | Perfumes e Cosméticos</title>

    <meta name="description" content="Descubra perfumes femininos, masculinos, perfumes árabes e cosméticos na Bella Fagundes Imports.">

        <link rel="preconnect" href="https://googleapis.com">
    <link rel="preconnect" href="https://gstatic.com" crossorigin>

    <link href="https://googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="style.css?v=54">
</head>


<body>

    <button id="btnVoltarTopo" title="Voltar ao topo">↑</button>

    <!-- BARRA DE PROMOÇÃO -->
    <div class="barra-promocional">
        Descubra sua próxima fragrância favorita ✨
    </div>

    <!-- CABEÇALHO -->
    <header class="cabecalho">

        <div class="logo-container">
            <!-- Caminho corrigido apontando direto para a pasta certa que renomeamos -->
            <img src="IMG-Bellafagundes/logo.jpg" alt="Bella Fagundes Imports" class="img-logo">

        </div>

                <nav class="menu">
            <a href="index.php">Início</a>
            <a href="index.php?categoria=Feminino#produtos">Femininos</a>
            <a href="index.php?categoria=Masculino#produtos">Masculinos</a>
            <a href="index.php?categoria=Arabe#produtos">Perfumes Árabes</a>
           <a href="#skincare">Skincare</a>

            <button id="btn-abrir-carrinho" class="carrinho-icone">
                🛒 <span id="carrinho-contador">0</span>
            </button>
        </nav>


        <a href="#produtos" class="botao-cabecalho">
            Explorar loja
        </a>

    </header>

    <main>

        <!-- BANNER PRINCIPAL -->
        <section class="banner" id="inicio">

            <div class="banner-conteudo">


        <a href="https://www.instagram.com/bellafagundesimports/" target="_blank" rel="noopener noreferrer" class="insta-topo-mobile">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
                <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
            </svg>
            <span>@bellafagundesimports</span>
        </a>



                <span class="etiqueta">
                    BELEZA • PERFUMARIA • ELEGÂNCIA
                </span>

                <h1>
                    Sua essência,
                    <span>seu encanto.</span>
                </h1>

                <p>
                    Descubra perfumes e cosméticos que revelam
                    sua personalidade e tornam cada momento especial.
                </p>

                <a href="#produtos" class="botao-principal">
                    DESCOBRIR PRODUTOS
                </a>

            </div>

               
        </section>

        <!-- CATEGORIAS -->
        <section class="secao-categorias">
            <div class="titulo-secao">
                <span style="font-size: 14px; letter-spacing: 2px;">ENCONTRE SEUS FAVORITOS</span>
                <h2>Explore nossas categorias</h2>
                <span style="font-size: 20px; letter-spacing: 2px;">Beleza e fragrâncias para todos os estilos.</span>
            </div>

                        <div class="categorias">

                <a href="index.php?categoria=Feminino#produtos" class="categoria categoria-feminina">
                    <span class="icone-categoria">🌸</span>
                    <h3>Perfumes Femininos</h3>
                    <p>Fragrâncias que encantam</p>
                </a>

                <a href="index.php?categoria=Masculino#produtos" class="categoria categoria-masculina">
                    <span class="icone-categoria">🖤</span>
                    <h3>Perfumes Masculinos</h3>
                    <p>Presença e personalidade</p>
                </a>

                <a href="index.php?categoria=Arabe#produtos" class="categoria categoria-arabe">
                    <span class="icone-categoria">✨</span>
                    <h3>Perfumes Árabes</h3>
                    <p>Intensidade e sofisticação</p>
                </a>

                <a href="index.php?categoria=Frances#produtos" class="categoria categoria-cosmeticos">
                    <span class="icone-categoria">🗼</span>
                    <h3>Perfumes Franceses</h3>
                    <p>O clássico luxo parisiense</p>
                </a>


                    <a href="#skincare" class="categoria categoria-skincare">
                    <span class="icone-categoria">🧴</span>
                    <h3>Skincare</h3>
                    <p>Cuidados e beleza para sua pele e Cabelo</p>
                </a>
            </div>



        </section>



        <!-- PRODUTOS EM DESTAQUE -->
        <section class="secao-produtos" id="produtos">
            <!-- Barra de Pesquisa com retorno automático -->
            <div class="container-busca" style="text-align: center; margin: 0 auto 40px auto; width: 100%;">
                <form action="index.php#produtos" method="GET" style="display: inline-flex; gap: 10px; width: 90%; max-width: 500px; justify-content: center; align-items: center;">
                    <input type="text" name="busca" id="campo-busca" placeholder="Pesquisar perfume ou marca..."
                        value="<?php echo isset($_GET['busca']) ? htmlspecialchars($_GET['busca']) : ''; ?>"
                        oninput="if(this.value === '') { window.location.href='index.php#produtos'; }"
                        style="flex: 1; padding: 12px 20px; border: 1px solid #f0e1e4; border-radius: 25px; font-family: 'Montserrat', sans-serif; outline: none; font-size: 15px;">

                    <button type="submit" style="background-color: #b77b8e; color: white; border: none; padding: 12px 25px; border-radius: 25px; cursor: pointer; font-weight: 600; font-family: 'Montserrat', sans-serif; font-size: 15px; white-space: nowrap;">
                        Buscar
                    </button>
                </form>
            </div>

            <div class="titulo-secao">
                <span style="font-size: 14px; letter-spacing: 2px;">SELEÇÃO ESPECIAL</span>
                <h2>Nossos destaques</h2>
                <span style="font-size: 20px; letter-spacing: 2px;">Encontre produtos para presentear ou se presentear.</span>

            </div>
            <div class="produtos">

                <?php while ($produto = $resultado->fetch_assoc()): ?>

                    <article class="card-produto">
                        <div class="produto-imagem-wrapper">
                            <!-- CLIQUE NA FOTO: Abre os detalhes do produto de cima -->
                            <a href="produto.php?id=<?php echo $produto['id']; ?>">
                                <img src="IMG-Bellafagundes/<?php echo $produto['imagem']; ?>" alt="<?php echo $produto['nome']; ?>">

                            </a>
                        </div>

                        <div class="produto-info">
                            <span class="produto-categoria">
                                <?php echo $produto['marca']; ?> | <?php echo $produto['categoria']; ?>
                            </span>

                            <h4 class="produto-name">
                                <!-- CLIQUE NO NOME: Também abre a página de detalhes se clicar aqui -->
                                <a href="produto.php?id=<?php echo $produto['id']; ?>" style="text-decoration: none; color: inherit;">
                                    <?php echo $produto['nome']; ?> (<?php echo $produto['ml']; ?>ml)
                                </a>
                            </h4>

                            <p class="produto-desc">
                                <?php echo $produto['descricao']; ?>
                            </p>



                            <div class="produto-meta">
                                <span class="produto-preco">
                                    R$ <?php echo number_format($produto['preco'], 2, ',', '.'); ?>
                                </span>
                                <span class="produto-estoque">
                                    Qtd: <?php echo $produto['quantidade']; ?>
                                </span>
                            </div>


                            <!-- LÓGICA E EXIBIÇÃO DO PARCELAMENTO 10X E PIX -->
                            <?php
                            $preco_base = $produto['preco'];

                            // Cálculo das 10 parcelas
                            $parcelas = 10;
                            $valor_parcela = $preco_base / $parcelas;

                            // Cálculo do Pix com 5% de desconto
                            $desconto_pix = 0.05;
                            $valor_pix = $preco_base * (1 - $desconto_pix);
                            ?>

                            <div class="info-pagamento-vitrine">
                                <p class="parcelas-vitrine">ou 10x de <strong>R$ <?php echo number_format($valor_parcela, 2, ',', '.'); ?></strong> sem juros</p>
                                <p class="pix-vitrine">❖ R$ <?php echo number_format($valor_pix, 2, ',', '.'); ?> à vista no Pix</p>
                            </div>




                            <button onclick="adicionarNaSacola(<?php echo $produto['id']; ?>, '<?php echo addslashes($produto['nome']); ?>', <?php echo $produto['preco']; ?>, 'IMG-Bellafagundes/<?php echo $produto['imagem']; ?>')" class="btn-comprar btn-add-carrinho" data-nome="<?php echo $produto['nome']; ?>" data-preco="<?php echo $produto['preco']; ?>" style="display: block; width: 100%; text-align: center; background: #bfa37c; color: white; padding: 10px 0; margin-top: 15px; border: none; font-weight: bold; border-radius: 4px; font-size: 14px; cursor: pointer;">
                                Adicionar à Sacola
                            </button>



                        </div>
                    </article>
                <?php endwhile; ?>
            </div>







            <!-- SEÇÃO DE OFERTAS COM BANNER DO COCO PERFUME -->
            <section class="banner-secundario banner-coco">

                <div class="ofertas-conteudo">
                    <span class="badge-topo">🔥 OFERTA EXCLUSIVA</span>

                    <h2>Linha Coco Chanel com Até 30% OFF</h2>

                    <p>
                        Sinta a sofisticação da alta perfumaria francesa com condições imperdíveis.
                        Garanta o seu clássico favorito por tempo limitado!
                    </p>

                    <a href="#contato" class="botao-principal botao-oferta">
                        APROVEITAR AGORA
                    </a>
                </div>

            </section>




        </section>
        <!-- ==========================================
     SEÇÃO DE OFERTAS IMPERDÍVEIS AUTOMÁTICA
     ========================================== -->
        <section class="secao-produtos" id="ofertas-promocao">
            <div class="titulo-secao" style="text-align: center; margin-top: 60px;">
                <span style="font-size: 14px; letter-spacing: 2px;">OPORTUNIDADE ÚNICA</span>
                <h2 style="color: #49343d;">Ofertas Imperdíveis</h2>
                <span style="font-size: 20px; letter-spacing: 2px;">Garanta os perfumes mais desejados com desconto especiais por tempo limitado.</span>
            </div>

            <!-- Container que segura os cards perfeitamente alinhados -->
            <div class="produtos-grid">
                <?php
                // Busca os produtos com promocao igual a 1
                $query_ofertas = "SELECT * FROM produtos WHERE promocao = 1 ORDER BY id DESC";
                $result_ofertas = mysqli_query($conexao, $query_ofertas);

                while ($produto_promo = mysqli_fetch_assoc($result_ofertas)) {
                ?>


                    <article class="card-produto">
                        <div class="produto-imagem-wrapper" style="position: relative;">
                            <span style="position: absolute; top: 5px; left: 5px; background: #bfa37c; color: white; font-size: 10px; padding: 3px 8px; font-weight: bold; border-radius: 3px; text-transform: uppercase; z-index: 10;">PROMOÇÃO</span>
                            <a href="produto.php?id=<?php echo $produto_promo['id']; ?>">
                                <img src="IMG-Bellafagundes/<?php echo $produto_promo['imagem']; ?>" alt="<?php echo $produto_promo['nome']; ?>">
                            </a>
                        </div>

                        <div class="produto-info">
                            <span class="produto-categoria">
                                <?php echo $produto_promo['marca']; ?> | <?php echo $produto_promo['categoria']; ?>
                            </span>

                            <h4 class="produto-name">
                                <a href="produto.php?id=<?php echo $produto_promo['id']; ?>" style="text-decoration: none; color: inherit;">
                                    <?php echo $produto_promo['nome']; ?> (<?php echo $produto_promo['ml']; ?>ml)
                                </a>
                            </h4>

                            <p class="produto-desc">
                                <?php echo $produto_promo['descricao']; ?>
                            </p>

                            <div class="produto-meta">
                                <span class="produto-preco">
                                    R$ <?php echo number_format($produto_promo['preco'], 2, ',', '.'); ?>
                                </span>
                                <span class="produto-estoque">
                                    Qtd: <?php echo $produto_promo['quantidade']; ?>
                                </span>
                            </div>

                            <?php
                            $preco_dinamico = $produto_promo['preco'];
                            $parcelas = 10;
                            $valor_parcela = $preco_dinamico / $parcelas;

                            $desconto_pix = 0.05;
                            $valor_pix = $preco_dinamico * (1 - $desconto_pix);
                            ?>

                            <div class="info-pagamento-vitrine">
                                <p class="parcelas-vitrine">ou 10x de <strong>R$ <?php echo number_format($valor_parcela, 2, ',', '.'); ?></strong> sem juros</p>
                                <p class="pix-vitrine">❖ R$ <?php echo number_format($valor_pix, 2, ',', '.'); ?> à vista no Pix</p>
                            </div>

                            <button onclick="adicionarNaSacola(<?php echo $produto_promo['id']; ?>, '<?php echo addslashes($produto_promo['nome']); ?>', <?php echo $produto_promo['preco']; ?>, 'IMG-Bellafagundes/<?php echo $produto_promo['imagem']; ?>')" class="btn-comprar btn-add-carrinho" data-nome="<?php echo $produto_promo['nome']; ?>" data-preco="<?php echo $produto_promo['preco']; ?>" style="display: block; width: 100%; text-align: center; background: #bfa37c; color: white; padding: 10px 0; margin-top: 15px; border: none; font-weight: bold; border-radius: 4px; font-size: 14px; cursor: pointer;">
                                Adicionar à Sacola
                            </button>
                        </div>
                    </article>



                <?php
                }
                ?>
            </div>
        </section>




        <!-- ===================================================
     SEÇÃO DE PRODUTOS SKINCARE AUTOMÁTICA
     =================================================== -->

        <section class="secao-produtos" id="skincare">
            <div class="titulo-secao">
                <span style="font-size: 14px; letter-spacing: 2px;">CUIDADOS COM A PELE E CABELO</span>
                <h2>Skincare</h2>
                <span style="font-size: 20px; letter-spacing: 2px;">Encontre produtos para cuidar de você.</span>

            </div>

            <div class="produtos-grid">
                <?php
                // Busca os produtos com a categoria exatamente igual a Skincare
                $query_skincare = "SELECT * FROM produtos WHERE categoria = 'Skincare' ORDER BY id DESC";
                $result_skincare = mysqli_query($conexao, $query_skincare);

                if (mysqli_num_rows($result_skincare) > 0) {
                    while ($produto_skin = mysqli_fetch_assoc($result_skincare)) {
                        // Cálculos automáticos de parcelamento e Pix
                        $preco_original = $produto_skin['preco'];
                        $parcela = $preco_original / 10;
                        $preco_pix = $preco_original * 0.95;
                ?>
                        <article class="card-produto">
                            <div class="foto-produto">
                                <a href="produto.php?id=<?php echo $produto_skin['id']; ?>">
                                    <img src="IMG-Bellafagundes/<?php echo $produto_skin['imagem']; ?>" alt="<?php echo $produto_skin['nome']; ?>">
                                </a>
                            </div>

                            <div class="info-produto">
                                <p class="marca-produto"><?php echo mb_strtoupper($produto_skin['marca']); ?> | SKINCARE</p>
                                <h3><?php echo $produto_skin['nome']; ?> (<?php echo $produto_skin['ml']; ?>ml)</h3>
                                <p class="descricao-curta-produto"><?php echo $produto_skin['descricao']; ?></p>

                                <div class="linha-preco-estoque">
                                    <span class="preco-principal">R$ <?php echo number_format($preco_original, 2, ',', '.'); ?></span>
                                    <span class="qtd-estoque">Qtd: <?php echo $produto_skin['quantidade']; ?></span>
                                </div>

                                <div class="info-pagamento-vitrine">
                                    <p class="parcelas-vitrine">ou 10x de <strong>R$ <?php echo number_format($parcela, 2, ',', '.'); ?></strong> sem juros</p>
                                    <p class="pix-vitrine">❖ R$ <?php echo number_format($preco_pix, 2, ',', '.'); ?> à vista no Pix</p>
                                </div>

                                <button class="btn-comprar btn-add-carrinho" data-nome="<?php echo $produto_skin['nome']; ?>" data-preco="<?php echo $produto_skin['preco']; ?>">Adicionar à Sacola</button>

                            </div>
                        </article>
                <?php
                    }
                } else {
                    echo "<p class='sem-produtos' style='color: #888; font-size: 14px; text-align: center; width: 100%; margin-top: 20px;'>Nenhum produto de skincare cadastrado no momento.</p>";
                }
                ?>
            </div>
        </section>







        <!-- DIFERENCIAIS -->
        <section class="diferenciais">

            <div class="diferencial">
                <span>🎁</span>
                <h3>Presentes especiais</h3>
                <p>Encontre opções para momentos inesquecíveis.</p>
            </div>

            <div class="diferencial">
                <span>💬</span>
                <h3>Atendimento próximo</h3>
                <p>Tire suas dúvidas antes de realizar seu pedido.</p>
            </div>

            <div class="diferencial">
                <span>✨</span>
                <h3>Beleza e estilo</h3>
                <p>Produtos para diferentes gostos e personalidades.</p>
            </div>

        </section>

    </main>

    <!-- RODAPÉ -->
    <footer class="rodape" id="contato">

        <div class="rodape-conteudo">

            <div class="rodape-marca">


                <a href="#" class="logo-rodape-link">
                    <img src="IMG-Bellafagundes/logo.jpg" alt="Bella Fagundes Imports">

                </a>


                <p>Beleza que encanta. Fragrâncias que marcam.</p>
            </div>

            <div class="rodape-links">
                <h3>Navegação</h3>
                <a href="#inicio">Início</a>
                <a href="#femininos">Perfumes Femininos</a>
                <a href="#masculinos">Perfumes Masculinos</a>
                <a href="#arabes">Perfumes Árabes</a>
                <a href="#cosmeticos">Cosméticos</a>
            </div>

            <div class="rodape-links">
                <h3>Atendimento</h3>
                <p>Entre em contato para consultar produtos, preços e disponibilidade.</p>
                <a href="https://wa.me/5543999701271?text=Olá..."
                    target="_blank"
                    rel="noopener noreferrer">
                    Atendimento pelo WhatsApp
                </a>
            </div>

        </div>

        <div class="rodape-final">
            <p>
                &copy; 2026 Bela Fagundes Imports.
                Todos os direitos reservados.
            </p>
        </div>
    </footer>


    <!-- Estrutura do Carrinho Lateral -->
    <div id="carrinho-lateral" class="carrinho-lateral">
        <div class="carrinho-cabecalho">
            <h2>Minha Sacola</h2>
            <button id="btn-fechar-carrinho" class="btn-fechar">&times;</button>
        </div>

        <div id="carrinho-itens" class="carrinho-itens">
            <p class="carrinho-vazio">Sua sacola está vazia...</p>
        </div>

        <div class="carrinho-rodape">
            <div class="carrinho-total">
                <span>Total:</span>
                <span id="carrinho-valor-total">R$ 0,00</span>
            </div>
            <a href="#" id="btn-enviar-whatsapp" target="_blank" class="btn-finalizar-compra">
                Enviar Pedido para o WhatsApp
            </a>
        </div>
    </div>

    <div id="carrinho-overlay" class="carrinho-overlay"></div>


    <footer class="rodape-loja">
        <div class="rodape-links">
            <h3>Institucional e Ajuda</h3>
            <ul>
                <li><a href="privacidade.php">Política de Privacidade</a></li>
                <li><a href="trocas.php">Política de Trocas e Devoluções</a></li>
                <li><a href="termos.php">Termos de Uso e Serviço</a></li>
            </ul>
        </div>

        <div class="rodape-dados">
            <p><strong>Bella Fagundes Imports</strong></p>
            <p>CNPJ: 37.813.398/0001-95 | Londrina - PR</p>
            <p>Atendimento: bellafagundesnail@gmail.com | WhatsApp: (43) 99970-1271</p>
            <p class="copyright">© 2026 Bella Fagundes Imports - Todos os direitos reservados.</p>
        </div>
    </footer>

    <!-- Código do Carrinho Inteligente Blindado -->
    <script>
        const carrinho = document.getElementById('carrinho-lateral');
        const overlay = document.getElementById('carrinho-overlay');
        const btnAbrir = document.getElementById('btn-abrir-carrinho');
        const btnFechar = document.getElementById('btn-fechar-carrinho');

        const carrinhoItensContainer = document.getElementById('carrinho-itens');
        const carrinhoContador = document.getElementById('carrinho-contador');
        const carrinhoValorTotal = document.getElementById('carrinho-valor-total');
        const btnEnviarWhatsapp = document.getElementById('btn-enviar-whatsapp');

        let itensSacola = [];

        // Função para remover um produto completamente da sacola e descontar o valor
        function removerDaSacola(nomeProduto) {
            itensSacola = itensSacola.filter(item => item.nome !== nomeProduto);
            atualizarInterfaceCarrinho();
        }

        // Funções para abrir e fechar a sacola lateral
        if (btnAbrir) btnAbrir.addEventListener('click', () => {
            carrinho.classList.add('aberto');
            overlay.classList.add('visivel');
        });
        if (btnFechar) btnFechar.addEventListener('click', () => {
            carrinho.classList.remove('aberto');
            overlay.classList.remove('visivel');
        });
        if (overlay) overlay.addEventListener('click', () => {
            carrinho.classList.remove('aberto');
            overlay.classList.remove('visivel');
        });

        // Escuta o clique nos botões de "Tenho Interesse"
        document.addEventListener('click', function(e) {
            if (e.target && e.target.classList.contains('btn-add-carrinho')) {
                e.preventDefault();

                const nome = e.target.getAttribute('data-nome');
                const preco = parseFloat(e.target.getAttribute('data-preco'));

                if (!nome || isNaN(preco)) return;

                const itemExistente = itensSacola.find(item => item.nome === nome);

                if (itemExistente) {
                    itemExistente.quantidade++;
                } else {
                    itensSacola.push({
                        nome: nome,
                        preco: preco,
                        quantidade: 1
                    });
                }

                atualizarInterfaceCarrinho();

                carrinho.classList.add('aberto');
                overlay.classList.add('visivel');
            }
        });

        // Função para renderizar os produtos na tela e gerar o link correto do WhatsApp
        function atualizarInterfaceCarrinho() {
            carrinhoItensContainer.innerHTML = '';

            if (itensSacola.length === 0) {
                carrinhoItensContainer.innerHTML = '<p class="carrinho-vazio">Sua sacola está vazia...</p>';
                if (carrinhoContador) carrinhoContador.innerText = '0';
                if (carrinhoValorTotal) carrinhoValorTotal.innerText = 'R$ 0,00';
                if (btnEnviarWhatsapp) btnEnviarWhatsapp.setAttribute('href', '#');
                return;
            }

            let totalGeral = 0;
            let totalItens = 0;
            let textoMensagemWhats = "Olá! Gostaria de encomendar os seguintes perfumes na Bella Fagundes Imports:\n\n";

            itensSacola.forEach(item => {
                const subtotal = item.preco * item.quantidade;
                totalGeral += subtotal;
                totalItens += item.quantidade;

                const divItem = document.createElement('div');
                divItem.style.display = 'flex';
                divItem.style.justifyContent = 'space-between';
                divItem.style.alignItems = 'center';
                divItem.style.borderBottom = '1px solid #eee';
                divItem.style.paddingBottom = '10px';
                divItem.style.marginBottom = '15px';

                divItem.innerHTML = `
                <div style="text-align: left;">
                    <h4 style="margin:0; font-size:1rem; color:#333; font-family: 'Montserrat', sans-serif;">${item.nome}</h4>
                    <small style="color:#888;">Qtd: ${item.quantidade} x R$ ${item.preco.toFixed(2).replace('.', ',')}</small>
                </div>
                <div style="display: flex; align-items: center; gap: 12px;">
                    <strong style="color:#db909b;">R$ ${subtotal.toFixed(2).replace('.', ',')}</strong>
                    <button onclick="removerDaSacola('${item.nome}')" style="background: none; border: none; color: #ff4d4d; font-size: 22px; font-weight: bold; cursor: pointer; padding: 0 5px; line-height: 1;">&times;</button>
                </div>
            `;

                carrinhoItensContainer.appendChild(divItem);
                textoMensagemWhats += `- ${item.nome} (Qtd: ${item.quantidade}) - R$ ${subtotal.toFixed(2).replace('.', ',')}\n`;
            });

            if (carrinhoContador) carrinhoContador.innerText = totalItens;
            if (carrinhoValorTotal) carrinhoValorTotal.innerText = `R$ ${totalGeral.toFixed(2).replace('.', ',')}`;

            textoMensagemWhats += `\n*Total do Pedido:* R$ ${totalGeral.toFixed(2).replace('.', ',')}`;

            // Link perfeitamente estruturado e direcionado para o seu WhatsApp comercial
            if (btnEnviarWhatsapp) {
                btnEnviarWhatsapp.setAttribute('href', `https://wa.me/5543999701271?text=${encodeURIComponent(textoMensagemWhats)}`);
            }
        }


        const btnTopo = document.getElementById("btnVoltarTopo");

        window.addEventListener("scroll", function() {
            if (window.scrollY > 300) {
                btnTopo.style.display = "block";
            } else {
                btnTopo.style.display = "none";
            }
        });

        btnTopo.addEventListener("click", function() {
            window.scrollTo({
                top: 0,
                behavior: "smooth"
            });
        });
    </script>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const params = new URLSearchParams(window.location.search);
    const categoriaSelecionada = params.get("categoria");

    if (categoriaSelecionada) {
        const termo = categoriaSelecionada.toLowerCase().normalize("NFD").replace(/[\u0300-\u036f]/g, "");

        // Lista de marcas francesas conhecidas para identificar os perfumes franceses na vitrine
        const marcasFrancesas = [
            "frances", "chanel", "dior", "lancome", "yves saint laurent", "ysl",
            "carolina herrera", "paco rabanne", "jean paul", "giorgio armani",
            "armani", "givenchy", "kenzo", "chloe", "guerlain", "hermes", "hugo boss", "montblanc"
        ];

        // 1. Esconde as outras seções (Ofertas e Skincare) para focar só na categoria clicada
        const outrasSecoes = document.querySelectorAll("#ofertas-promocao, #skincare");
        outrasSecoes.forEach(function(secao) {
            secao.style.display = "none";
        });

        // 2. Filtra os cards da vitrine
        const cards = document.querySelectorAll("#produtos .card-produto");
        cards.forEach(function(card) {
            const textoCard = card.innerText.toLowerCase().normalize("NFD").replace(/[\u0300-\u036f]/g, "");
            let corresponde = false;

            if (termo === "frances") {
                corresponde = marcasFrancesas.some(marca => textoCard.includes(marca));
            } else {
                corresponde = textoCard.includes(termo);
            }

            if (corresponde) {
                card.style.setProperty("display", "flex", "important");
            } else {
                card.style.setProperty("display", "none", "important");
            }
        });

        // 3. Atualiza o título e cria o botão de voltar
        const tituloH2 = document.querySelector("#produtos .titulo-secao h2");
        if (tituloH2) {
            const nomeBonito = termo === "frances" ? "Franceses" : (termo === "arabe" ? "Árabes" : categoriaSelecionada + "s");
            tituloH2.innerText = "Perfumes " + nomeBonito;
        }

        const tituloSecao = document.querySelector("#produtos .titulo-secao");
        if (tituloSecao) {
            const btnLimpar = document.createElement("a");
            btnLimpar.href = "index.php#produtos";
            btnLimpar.innerText = "✕ Ver toda a loja novamente";
            btnLimpar.className = "btn-limpar-filtro";
            tituloSecao.appendChild(btnLimpar);
        }
    }
});
</script>



</body>

</html>