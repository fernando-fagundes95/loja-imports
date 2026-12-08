👋 Olá, eu sou o Fernando Fagundes!

🚀 Desenvolvedor Web Full Stack | Estudante de Análise e Desenvolvimento de Sistemas (UniFil)
📍 Londrina, PR — Foco em aplicações web completas, do banco de dados à interface final.

🛍️ Projeto em Destaque: Bella Fagundes Imports (E-commerce & Gestão)

Aplicação web completa desenvolvida para uma loja real de perfumes importados e skincare. Abaixo está o funcionamento detalhado de como cada parte do sistema opera na prática:

1. Experiência do Cliente (Vitrine e Navegação)

• Carregamento Dinâmico (index.php): Ao acessar a loja, o PHP consulta o banco de dados MySQL e renderiza automaticamente os produtos disponíveis, separando os itens em destaque, promoções e categorias (Árabes, Franceses e Skincare), sem necessidade de editar código HTML a cada novo produto.

• Busca Inteligente em Tempo Real: O usuário digita o nome da fragrância ou marca na barra de pesquisa e o sistema filtra os resultados instantaneamente, exibindo foto, preço e disponibilidade.

• Página de Detalhes (produto.php): Ao clicar em um item, o sistema carrega via parâmetro na URL (ID do produto) as especificações completas, notas olfativas, volume e opções de compra.

2. Fluxo de Compra e Checkout Integrado

• Sacola Interativa (JavaScript): O cliente adiciona ou remove itens da sacola, ajusta quantidades e acompanha o cálculo automático do valor total diretamente no navegador, sem recarregar a página.

• Fechamento via WhatsApp: Ao finalizar o pedido, o sistema coleta todos os itens selecionados na sacola, monta uma mensagem estruturada com o resumo do pedido e valor total, e redireciona o cliente diretamente para o WhatsApp da loja pronto para concluir o pagamento e a entrega.

3. Painel Administrativo e Regra de Negócio (CRUD Completo)

Para que o lojista tenha autonomia total sem depender de suporte técnico, desenvolvi uma área administrativa (admin.php) conectada ao MySQL:

• Cadastro (salvar-produto.php): Formulário para inserir novos perfumes com nome, marca, categoria, preço, descrição e upload da imagem do produto.

• Listagem e Controle (listar-produtos.php): Visualização em tabela de todo o catálogo cadastrado no banco de dados para conferência rápida de preços e status.

• Edição (editar-produto.php / atualizar-produto.php): Permite alterar valores, corrigir descrições ou atualizar promoções de itens já existentes em tempo real.

• Exclusão (excluir-produto.php): Remove produtos esgotados ou fora de linha diretamente do banco de dados, atualizando a vitrine pública no mesmo instante.

🛠️ Stack Tecnológica

• Front-End: HTML5, CSS3 (Layout responsivo para celular e desktop), JavaScript e Google Fonts.
• Back-End: PHP (Arquitetura modular separando visualização e processamento de ações).
• Banco de Dados: MySQL (Persistência de produtos, categorias e preços).
• Versionamento & Deploy: Git, GitHub e hospedagem em produção.



📫 Vamos nos conectar?

• 🔗 Loja no ar: https://bellafagundesimports.com.br/

• 💼 LinkedIn: https://www.linkedin.com/in/fernando-henrique-souza-fagundes-377527454/

• 🐙 GitHub: https://github.com/fernando-fagundes95
