# Netos Leão

Sistema web para gestão de locações imobiliárias. O Netos Leão reúne em um só lugar o cadastro de imóveis, proprietários e inquilinos, o acompanhamento dos contratos e a operação financeira das locações.

## Funcionalidades

- **Painel de controle:** visão geral da operação.
- **Imóveis:** cadastro e acompanhamento de imóveis e sua disponibilidade.
- **Proprietários e inquilinos:** cadastro e consulta dos dados das partes.
- **Contratos de locação:** criação e edição dos termos, acompanhamento da vigência, geração de parcelas e finalização da locação.
- **Impressão e PDF:** visualização do contrato em formato de impressão e download em PDF.
- **Faturas e repasses:** acompanhamento de cobranças, registro de pagamentos e controle dos valores a repassar ao proprietário.
- **Manutenção:** registro e acompanhamento de solicitações de manutenção e vistorias.

## Tecnologias

- PHP 8.3 ou superior
- Laravel 13
- SQLite por padrão (também há configuração para MySQL e outros bancos suportados pelo Laravel)
- Tailwind CSS 4 e Vite
- DomPDF para geração de contratos em PDF

## Requisitos

- PHP e extensões exigidas pelo Laravel
- Composer
- Node.js e npm

## Instalação local

Clone o repositório e entre na pasta do projeto. Em seguida, instale as dependências:

```bash
composer install
npm install
```

Configure o ambiente e inicialize o banco SQLite:

```bash
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
```

O arquivo `.env.example` usa SQLite por padrão. Se preferir outro banco, ajuste as variáveis `DB_*` no `.env` antes de executar as migrações.

Compile os recursos do frontend:

```bash
npm run build
```

Inicie a aplicação:

```bash
php artisan serve
```

Acesse `http://localhost:8000`.

Para desenvolver com o Vite em modo de observação, execute `npm run dev` em outro terminal.

## Dados de demonstração

Para preencher o banco com os dados de demonstração:

```bash
php artisan db:seed
```

O seeder inclui registros de exemplo e uma conta padrão para desenvolvimento. Revise `database/seeders/DatabaseSeeder.php` antes de executar em qualquer ambiente compartilhado ou de produção; não use as credenciais padrão em produção.

## Testes

Execute a suíte automatizada com:

```bash
php artisan test
```

## Estrutura do projeto

- `app/Models` — modelos e relações do domínio.
- `app/Http/Controllers` — controladores das telas e operações.
- `app/Services` — serviços de apoio, como conversão de valores por extenso.
- `resources/views` — telas Blade, incluindo documentos de contrato.
- `routes/web.php` — rotas da aplicação.
- `database/migrations` e `database/seeders` — estrutura e dados iniciais do banco.
- `tests/Feature` e `tests/Unit` — testes automatizados.
# netosleao
