# 🍔 Sistema de Vendas para Lanchonete

Um sistema web completo para gerenciamento de vendas de lanchonete, desenvolvido com Laravel 12 e Tailwind CSS.

## ✨ Funcionalidades

### 📊 Dashboard
- **Resumo de Vendas**: Diário, semanal e mensal
- **Formas de Pagamento**: Total por Dinheiro, Cartão e PIX
- **Produtos Mais Vendidos**: Top 10 produtos do mês
- **Receita por Categoria**: Desempenho de cada categoria
- **Vendas Recentes**: Lista das últimas 10 vendas

### 🏷️ Categorias de Produtos
- **Bebidas**: Refrigerantes, sucos, água
- **Alimentação**: Lanches, pratos, sobremesas
- **Promoções**: Combos e ofertas especiais
- **Outros**: Extras, condimentos

### 📦 Produtos
- Cadastro completo com nome, categoria, preço e descrição
- Controle de status ativo/inativo
- Organização por categorias

### 💰 Vendas
- **Registro de Vendas**: Interface intuitiva para adicionar produtos
- **Múltiplos Produtos**: Adicione quantos produtos quiser por venda
- **Formas de Pagamento**: Dinheiro, Cartão (Crédito/Débito), PIX
- **Cálculo Automático**: Subtotal e total calculados automaticamente
- **Histórico Completo**: Todas as vendas com detalhes

### 📈 Relatórios
- **Por Período**: Filtre por datas específicas
- **Por Categoria**: Desempenho de cada categoria
- **Por Forma de Pagamento**: Análise dos métodos de pagamento
- **Produtos**: Ranking de produtos mais vendidos

## 🚀 Instalação

### Pré-requisitos
- PHP 8.2 ou superior
- Composer
- Node.js e NPM
- Banco de dados (MySQL, PostgreSQL ou SQLite)

### Passos

1. **Clone o repositório**
```bash
git clone <url-do-repositorio>
cd lanchonete
```

2. **Instale as dependências PHP**
```bash
composer install
```

3. **Instale as dependências Node.js**
```bash
npm install
```

4. **Configure o ambiente**
```bash
cp .env.example .env
php artisan key:generate
```

5. **Configure o banco de dados no arquivo `.env`**
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=lanchonete
DB_USERNAME=seu_usuario
DB_PASSWORD=sua_senha
```

6. **Execute as migrações e seeders**
```bash
php artisan migrate:fresh --seed
```

7. **Compile os assets**
```bash
npm run build
```

8. **Inicie o servidor**
```bash
php artisan serve
```

## 🔐 Acesso ao Sistema

Após a instalação, você pode acessar o sistema com:

- **URL**: http://localhost:8000
- **Email**: admin@lanchonete.com
- **Senha**: password

## 📱 Como Usar

### 1. Dashboard
- Acesse a página inicial para ver o resumo geral
- Visualize vendas do dia, semana e mês
- Acompanhe produtos mais vendidos e receita por categoria

### 2. Gerenciar Categorias
- Vá em "Categorias" no menu
- Crie novas categorias para organizar produtos
- Edite ou desative categorias existentes

### 3. Cadastrar Produtos
- Acesse "Produtos" no menu
- Crie novos produtos selecionando a categoria
- Defina preço, descrição e status

### 4. Registrar Vendas
- Clique em "Vendas" → "Nova Venda"
- Selecione categoria e produto
- Defina quantidade (o sistema calcula automaticamente)
- Escolha forma de pagamento
- Finalize a venda

### 5. Gerar Relatórios
- Acesse "Relatórios" no menu
- Escolha o tipo de relatório desejado
- Filtre por período quando necessário

## 🎨 Tecnologias Utilizadas

- **Backend**: Laravel 12 (PHP)
- **Frontend**: Tailwind CSS
- **Banco de Dados**: MySQL/PostgreSQL/SQLite
- **Autenticação**: Laravel Breeze
- **Ícones**: Heroicons (SVG)

## 📁 Estrutura do Projeto

```
lanchonete/
├── app/
│   ├── Http/Controllers/     # Controladores
│   ├── Models/              # Modelos Eloquent
│   └── Providers/           # Provedores de serviço
├── database/
│   ├── migrations/          # Migrações do banco
│   └── seeders/            # Seeders para dados iniciais
├── resources/
│   ├── views/              # Views Blade
│   ├── css/                # Estilos CSS
│   └── js/                 # JavaScript
└── routes/
    └── web.php             # Rotas web
```

## 🔧 Personalização

### Adicionar Novas Categorias
1. Acesse o seeder `DatabaseSeeder.php`
2. Adicione novas categorias no array `$categories`
3. Execute `php artisan db:seed`

### Modificar Produtos
1. Edite o seeder para adicionar/remover produtos
2. Execute `php artisan db:seed` novamente

### Alterar Estilos
1. Modifique os arquivos em `resources/css/`
2. Execute `npm run build` para compilar

## 📊 Exemplos de Uso

### Venda Típica
1. Cliente pede: 2 X-Burgers + 1 Batata + 1 Refri
2. Atendente seleciona cada produto e quantidade
3. Sistema calcula: R$ 24,00 + R$ 8,00 + R$ 5,50 = R$ 37,50
4. Cliente paga com cartão de crédito
5. Venda é registrada com todos os detalhes

### Relatório Diário
1. Acesse "Relatórios" → "Por Período"
2. Selecione data de hoje
3. Veja total de vendas, receita e ticket médio
4. Analise formas de pagamento utilizadas

## 🚨 Importante

- **Não edite vendas**: Por questões de auditoria, vendas não podem ser editadas após registro
- **Backup regular**: Faça backup do banco de dados regularmente
- **Usuários**: Crie usuários específicos para cada atendente
- **Senhas**: Altere as senhas padrão em produção

## 🤝 Suporte

Para dúvidas ou problemas:
1. Verifique a documentação do Laravel
2. Consulte os logs em `storage/logs/`
3. Verifique as migrações e seeders

## 📝 Licença

Este projeto é de uso livre para fins educacionais e comerciais.

---

**Desenvolvido com ❤️ usando Laravel e Tailwind CSS**
