# Gestão de Empréstimos

Sistema web para controle de empréstimos de equipamentos institucionais, desenvolvido em PHP com banco de dados MySQL.

---

## Funcionalidades

- Autenticação de usuários com sessão PHP
- Cadastro de novos usuários pela tela de login
- CRUD completo de empréstimos (cadastrar, listar, editar, excluir)
- CRUD completo de categorias
- CRUD completo de usuários
- Filtros por situação e categoria na listagem
- Busca por nome, número de série ou descrição
- Paginação na listagem de empréstimos
- Validação de dados no servidor
- Consultas parametrizadas (proteção contra SQL Injection)
- Interface responsiva com sidebar e tema azul

---

## Tecnologias

| Camada | Tecnologia |
|--------|------------|
| Back-end | PHP 8.2 |
| Banco de dados | MySQL 8.0 |
| Front-end | HTML5, CSS3, JavaScript |
| Ícones | Tabler Icons (CDN) |
| Fonte | Inter (Google Fonts) |
| Servidor | Apache 2 |
| Containers | Docker + Docker Compose |

---

## Estrutura de arquivos

```
projeto_simples/
├── login.php               # Autenticação e cadastro de conta
├── logout.php              # Encerramento de sessão
├── index.php               # Dashboard com estatísticas
├── emprestimos.php         # Listagem com busca e filtros
├── emprestimo_form.php     # Formulário de cadastro e edição
├── categorias.php          # CRUD de categorias
├── usuarios.php            # CRUD de usuários
├── banco.sql               # Script de criação do banco
├── Dockerfile              # Imagem PHP 8.2 + Apache
├── docker-compose.yml      # MySQL + App + phpMyAdmin
├── assets/
│   └── style.css           # Estilos globais
└── includes/
    ├── conexao.php         # Conexão PDO com o banco
    ├── auth.php            # Guard de sessão
    ├── header.php          # Sidebar e topbar reutilizáveis
    ├── footer.php          # Rodapé com modal e scripts
    └── badge_situacao.php  # Helper de etiqueta de situação
```

---

## Banco de dados

O sistema utiliza três tabelas relacionadas:

**usuarios** — armazena os usuários do sistema com senha criptografada via `password_hash()`.

**categorias** — tabela simples com `id` (PK) e `categoria`. Relacionada com empréstimos.

**emprestimos** — tabela principal com `nome_produto`, `descricao`, `categoria_id` (FK), `numero_serie` e `situacao` (ENUM: disponivel, emprestado, manutencao).

---

## Como executar

### Com Docker (recomendado)

**Pré-requisito:** [Docker Desktop](https://www.docker.com/products/docker-desktop/) instalado.

```bash
# 1. Entre na pasta do projeto
cd projeto_simples

# 2. Suba os containers
docker compose up --build

# 3. Acesse o sistema
http://localhost:8080

# 4. Acesse o phpMyAdmin (opcional)
http://localhost:8081
```

O banco de dados é criado automaticamente pelo `banco.sql` na primeira execução.

Para recriar o banco do zero:

```bash
docker compose down -v
docker compose up --build
```

---

### Com XAMPP (alternativa local)

1. Instale o [XAMPP](https://www.apachefriends.org/pt_br/index.html)
2. Copie a pasta `projeto_simples` para `C:\xampp\htdocs\`
3. Abra o phpMyAdmin em `http://localhost/phpmyadmin`
4. Crie o banco `sistema_emprestimos` e importe o arquivo `banco.sql`
5. Acesse `http://localhost/projeto_simples/login.php`

---

## Acesso padrão

| Campo | Valor |
|-------|-------|
| E-mail | admin@email.com |
| Senha | admin123 |

---

## Campos do formulário de empréstimo

| Campo | Tipo | Obrigatório |
|-------|------|-------------|
| Nome do produto | `input text` | Sim |
| Descrição | `textarea` | Sim |
| Categoria | `select` | Sim |
| Nº de série / Patrimônio | `input text` | Sim |
| Situação | `radio button` | Sim |

Situações disponíveis: **Disponível**, **Emprestado**, **Em manutenção**.

---

## Segurança

- Todas as páginas (exceto login) verificam autenticação via sessão PHP
- Senhas armazenadas com `password_hash()` e verificadas com `password_verify()`
- Todas as queries usam `PDO::prepare()` com parâmetros — sem concatenação de SQL
- Todos os dados exibidos passam por `htmlspecialchars()` — proteção contra XSS
- `session_regenerate_id()` executado após login bem-sucedido
