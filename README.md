<h1 align="center">Finora</h1>

<p align="center">
  Simplifique sua vida financeira, organize suas contas e conquiste seus objetivos.
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Status-Em%20Desenvolvimento-F59E0B?style=for-the-badge" alt="Status">
  <img src="https://img.shields.io/badge/Vers%C3%A3o-0.1.0-2563EB?style=for-the-badge" alt="Versão">
</p>

<p align="center">
  <a href="#sobre-o-projeto">Sobre</a> ·
  <a href="#funcionalidades-previstas">Funcionalidades</a> ·
  <a href="#instalação-e-execução-local">Instalação</a> ·
  <a href="#uso-diário">Uso diário</a> ·
  <a href="#comandos-úteis">Comandos</a> ·
  <a href="#tecnologias-utilizadas">Tecnologias</a> ·
  <a href="#arquitetura">Arquitetura</a> ·
  <a href="#roadmap">Roadmap</a> ·
  <a href="#autor">Autor</a>
</p>

<p align="center">
  <img src="https://img.shields.io/github/last-commit/carlos0ff/organizze?style=flat-square&label=%C3%9Altimo%20commit" alt="Último commit">
  <img src="https://img.shields.io/github/commit-activity/m/carlos0ff/organizze?style=flat-square&label=Commits" alt="Commits">
  <img src="https://img.shields.io/github/repo-size/carlos0ff/organizze?style=flat-square&label=Tamanho" alt="Tamanho do repositório">
  <img src="https://img.shields.io/github/issues/carlos0ff/organizze?style=flat-square&label=Issues" alt="Issues">
  <img src="https://img.shields.io/github/stars/carlos0ff/organizze?style=flat-square&label=Stars" alt="Stars">
</p>

## Sobre o projeto

O **Finora** é um projeto de finanças pessoais em desenvolvimento. A proposta é reunir contas, cartões e lançamentos em uma única tela para responder a três perguntas do dia a dia. Quanto tenho disponível? Quais contas vencem em breve? Quanto posso guardar para uma meta?

O projeto também serve como espaço de aprendizado em desenvolvimento web, arquitetura de software e testes. As referências funcionais são Contas Online, Organizze e CafeControl. O Finora é independente dessas plataformas.

## Funcionalidades previstas

Abra uma categoria para consultar as tarefas planejadas.

<details>
<summary><strong>Autenticação e usuários</strong></summary>

- [ ] Cadastro de usuários
- [ ] Login e logout
- [ ] Recuperação de senha
- [ ] Verificação de e-mail
- [ ] Gerenciamento de perfil
- [ ] Autenticação em dois fatores
- [ ] Preferências do usuário

</details>

<details>
<summary><strong>Dashboard financeiro</strong></summary>

- [ ] Visão geral das finanças
- [ ] Saldo consolidado das contas
- [ ] Resumo mensal de receitas e despesas
- [ ] Gráfico de evolução patrimonial
- [ ] Gráfico de despesas por categoria
- [ ] Próximos vencimentos
- [ ] Últimas movimentações
- [ ] Previsão de saldo

</details>

<details>
<summary><strong>Contas financeiras</strong></summary>

- [ ] Cadastro de contas bancárias
- [ ] Cadastro de carteiras
- [ ] Contas de investimento
- [ ] Saldo inicial e ajustes de saldo
- [ ] Transferências entre contas
- [ ] Extrato de movimentações
- [ ] Conciliação bancária
- [ ] Arquivamento de contas

</details>

<details>
<summary><strong>Receitas e despesas</strong></summary>

- [ ] Cadastro de receitas
- [ ] Cadastro de despesas
- [ ] Lançamentos recorrentes
- [ ] Lançamentos parcelados
- [ ] Contas a pagar
- [ ] Contas a receber
- [ ] Confirmação de pagamentos e recebimentos
- [ ] Anexos de comprovantes
- [ ] Filtros e pesquisa de movimentações
- [ ] Duplicação de lançamentos
- [ ] Edição em lote

</details>

<details>
<summary><strong>Cartões de crédito</strong></summary>

- [ ] Cadastro de cartões de crédito
- [ ] Controle de limite disponível
- [ ] Configuração de fechamento e vencimento
- [ ] Compras parceladas
- [ ] Gerenciamento de faturas
- [ ] Pagamento de faturas
- [ ] Antecipação de parcelas
- [ ] Histórico de faturas

</details>

<details>
<summary><strong>Categorias e etiquetas</strong></summary>

- [ ] Categorias de receitas e despesas
- [ ] Subcategorias personalizadas
- [ ] Etiquetas para movimentações
- [ ] Personalização de cores e ícones
- [ ] Categorização automática

</details>

<details>
<summary><strong>Planejamento financeiro</strong></summary>

- [ ] Orçamentos mensais
- [ ] Limites de gastos por categoria
- [ ] Metas financeiras
- [ ] Reserva de emergência
- [ ] Acompanhamento de progresso
- [ ] Projeção de receitas e despesas
- [ ] Alertas de orçamento

</details>

<details>
<summary><strong>Relatórios e indicadores</strong></summary>

- [ ] Fluxo de caixa
- [ ] Demonstrativo de receitas e despesas
- [ ] Relatórios por categoria
- [ ] Relatórios por conta
- [ ] Comparativo mensal e anual
- [ ] Evolução patrimonial
- [ ] Indicadores financeiros
- [ ] Exportação para PDF
- [ ] Exportação para Excel e CSV

</details>

<details>
<summary><strong>Importação e integração</strong></summary>

- [ ] Importação de extratos OFX
- [ ] Importação de arquivos CSV
- [ ] Identificação de lançamentos duplicados
- [ ] Associação de movimentações importadas
- [ ] Exportação de dados financeiros

</details>

<details>
<summary><strong>Notificações</strong></summary>

- [ ] Lembretes de vencimentos
- [ ] Alertas de contas atrasadas
- [ ] Avisos de fechamento de faturas
- [ ] Alertas de limites de gastos
- [ ] Notificações por e-mail
- [ ] Central de notificações

</details>

<details>
<summary><strong>Interface e experiência do usuário</strong></summary>

- [ ] Interface responsiva
- [ ] Tema claro e escuro
- [ ] Dashboard personalizável
- [ ] Formatação monetária brasileira
- [ ] Internacionalização
- [ ] Atalhos de teclado
- [ ] Recursos de acessibilidade

</details>

## Instalação e execução local

O projeto utiliza Laravel Sail para gerenciar o ambiente de desenvolvimento por meio de contêineres Docker.

### Pré-requisitos

Antes de começar, certifique-se de possuir as seguintes ferramentas instaladas:

- [Git](https://git-scm.com/)
- [Docker](https://www.docker.com/)
- [Docker Compose](https://docs.docker.com/compose/)
- [PHP 8.3 ou superior](https://www.php.net/)
- [Composer](https://getcomposer.org/)

Para usuários Windows, recomenda-se utilizar o WSL 2 com Ubuntu e Docker Desktop integrado à distribuição Linux.

### 1. Clonar o repositório

```bash
git clone https://github.com/carlos0ff/organizze.git
```

Acesse o diretório do projeto:

```bash
cd organizze
```

### 2. Configurar as variáveis de ambiente

Crie o arquivo de configuração local a partir do exemplo disponível no repositório.

```bash
cp -n .env.example .env
```

O comando preserva um `.env` existente. Em uma instalação nova, ajuste os valores abaixo. Se já usa um banco local, mantenha o nome e as credenciais dele.

```dotenv
APP_NAME=Finora
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8001
APP_PORT=8001

APP_LOCALE=pt_BR
APP_FALLBACK_LOCALE=en
APP_FAKER_LOCALE=pt_BR

DB_CONNECTION=pgsql
DB_HOST=pgsql
DB_PORT=5432
DB_DATABASE=finora
DB_USERNAME=sail
DB_PASSWORD=troque_por_uma_senha_local

REDIS_CLIENT=phpredis
REDIS_HOST=redis
REDIS_PASSWORD=null
REDIS_PORT=6379

FORWARD_REDIS_PORT=6380

VITE_PORT=5174
```

> As credenciais apresentadas são destinadas exclusivamente ao ambiente local de desenvolvimento. Nunca versione o arquivo `.env`.

### 3. Instalar as dependências PHP

```bash
composer install
```

Esse comando instala as dependências PHP definidas no `composer.lock`, incluindo o Laravel Sail.

### 4. Iniciar os contêineres Docker

Com o Docker em execução, confira as portas publicadas pelos outros contêineres.

```bash
docker ps --format "table {{.Names}}\t{{.Ports}}"
```

| Serviço | Porta interna | Porta externa |
|---|---:|---:|
| Laravel | 80 | 8001 |
| Vite | 5174 | 5174 |
| PostgreSQL | 5432 | 5432 |
| Redis | 6379 | 6380 |
| MySQL | 3306 | 3306 |

O PostgreSQL é o banco de dados principal da aplicação.

A comunicação entre os contêineres utiliza os nomes dos serviços e suas respectivas portas internas.

> [!IMPORTANT]
> O Compose atual inicia MySQL e PostgreSQL. Ambos usam `FORWARD_DB_PORT` para publicar portas. Deixe essa variável **sem definir** se as portas padrão estiverem livres. Se outro projeto ocupar 3306 ou 5432, configure portas externas distintas para cada serviço no Compose antes de continuar. Mantenha `DB_HOST=pgsql` e `DB_PORT=5432` para a comunicação interna.

Na raiz do projeto, inicie os serviços em segundo plano.

```bash
./vendor/bin/sail up -d
```

Na primeira execução, o processo poderá levar alguns minutos devido ao download das imagens e à construção dos contêineres.

Verifique o estado dos serviços:

```bash
./vendor/bin/sail ps
```

### 5. Gerar a chave da aplicação

Gere a chave apenas se `APP_KEY` estiver vazia. Trocar uma chave existente pode impedir a leitura de dados criptografados.

```bash
./vendor/bin/sail artisan key:generate
```

### 6. Executar as migrations

Confirme que o `.env` aponta para o banco local do Finora. As migrations alteram a estrutura desse banco.

```bash
./vendor/bin/sail artisan migrate
```

### 7. Instalar as dependências do frontend

O npm usa o `package-lock.json` e recria a pasta `node_modules`.

```bash
./vendor/bin/sail npm ci
```

### 8. Iniciar o servidor de desenvolvimento

```bash
./vendor/bin/sail npm run dev
```

Mantenha esse terminal em execução durante o desenvolvimento.

### 9. Verificar o ambiente

Abra `/up` para confirmar que o Laravel responde. Consulte `./vendor/bin/sail artisan route:list` para identificar as páginas disponíveis.

| Serviço | Endereço |
|---|---|
| Endereço base | http://localhost:8001 |
| Verificação de saúde do Laravel | http://localhost:8001/up |
| Vite | http://localhost:5174 |

## Uso diário

Na raiz do projeto, inicie os serviços e mantenha o Vite aberto no terminal.

```bash
./vendor/bin/sail up -d
./vendor/bin/sail npm run dev
```

Para encerrar, pressione **Ctrl + C** no terminal do Vite e execute `./vendor/bin/sail down`. Os volumes nomeados são preservados.

> [!WARNING]
> A opção `-v` de `sail down` também remove os volumes do projeto e pode apagar os dados locais.

### Atalho opcional para o Sail

Os exemplos a seguir usam `sail` como abreviação de `./vendor/bin/sail`. Para ativar o atalho, adicione a linha abaixo ao arquivo `~/.zshrc` (Zsh) ou `~/.bashrc` (Bash) e abra um novo terminal.

```bash
alias sail='./vendor/bin/sail'
```

## Comandos úteis

### Laravel Sail

| Comando | Descrição |
|---|---|
| `sail up -d` | Inicia os contêineres em segundo plano |
| `sail down` | Encerra e remove os contêineres, preservando os volumes nomeados |
| `sail stop` | Interrompe os contêineres |
| `sail restart` | Reinicia os contêineres |
| `sail ps` | Exibe o estado dos serviços |
| `sail logs` | Exibe os logs dos serviços |
| `sail logs -f` | Acompanha os logs em tempo real |
| `sail shell` | Acessa o terminal do contêiner da aplicação |

### Laravel Artisan

| Comando | Descrição |
|---|---|
| `sail artisan about` | Exibe informações da aplicação |
| `sail artisan route:list` | Lista as rotas registradas |
| `sail artisan migrate` | Executa as migrations pendentes |
| `sail artisan migrate:status` | Consulta o estado das migrations |
| `sail artisan db:seed` | Executa os seeders |
| `sail artisan tinker` | Abre o console interativo do Laravel |
| `sail artisan optimize:clear` | Limpa os caches da aplicação |

### Frontend

| Comando | Descrição |
|---|---|
| `sail npm ci` | Reinstala as dependências conforme o arquivo de lock |
| `sail npm install` | Instala as dependências do frontend |
| `sail npm run dev` | Inicia o servidor de desenvolvimento |
| `sail npm run build` | Compila os arquivos para produção |

### Qualidade de código

| Comando | Descrição |
|---|---|
| `sail npm run lint` | Analisa e corrige problemas pelo ESLint |
| `sail npm run prettier:analyse` | Verifica a formatação dos arquivos |
| `sail npm run prettier:execute` | Aplica a formatação do Prettier |
| `sail pint` | Formata o código PHP |
| `sail pint --test` | Verifica a formatação do código PHP |

> Os comandos de correção automática podem modificar arquivos do projeto. Revise as alterações antes de realizar um commit.

### Testes automatizados

Execute os testes da aplicação:

```bash
sail artisan test
```

Execute apenas os testes unitários:

```bash
sail artisan test --testsuite=Unit
```

Execute apenas os testes de funcionalidades:

```bash
sail artisan test --testsuite=Feature
```

Utilize sempre um banco de dados exclusivo para testes.

## Solução de problemas

### Porta já utilizada

Caso ocorra o erro `port is already allocated`, verifique os contêineres ativos:

```bash
docker ps
```

Confirme se as portas externas configuradas estão disponíveis antes de iniciar o ambiente.

### Alterações no arquivo .env não são reconhecidas

Limpe o cache de configuração:

```bash
sail artisan config:clear
```

Caso tenham sido alteradas portas ou variáveis utilizadas pelo Docker Compose, recrie os contêineres:

```bash
sail down
sail up -d
```

### Verificar a conexão com o PostgreSQL

```bash
sail artisan migrate:status
```

### Verificar o funcionamento do Redis

```bash
sail exec redis redis-cli ping
```

Resultado esperado:

```text
PONG
```

## Tecnologias utilizadas

<p align="center">
  <img src="https://img.shields.io/badge/PHP-8.6-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP">
  <img src="https://img.shields.io/badge/Laravel-13-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel">
  <img src="https://img.shields.io/badge/Inertia.js-3-9553E9?style=for-the-badge&logo=inertia&logoColor=white" alt="Inertia.js">
  <img src="https://img.shields.io/badge/Vue.js-3-4FC08D?style=for-the-badge&logo=vuedotjs&logoColor=white" alt="Vue.js">
  <img src="https://img.shields.io/badge/TypeScript-6-3178C6?style=for-the-badge&logo=typescript&logoColor=white" alt="TypeScript">
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Tailwind_CSS-4-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white" alt="Tailwind CSS">
  <img src="https://img.shields.io/badge/Vite-646CFF?style=for-the-badge&logo=vite&logoColor=white" alt="Vite">
  <img src="https://img.shields.io/badge/PostgreSQL-18-4169E1?style=for-the-badge&logo=postgresql&logoColor=white" alt="PostgreSQL">
  <img src="https://img.shields.io/badge/Redis-FF4438?style=for-the-badge&logo=redis&logoColor=white" alt="Redis">
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Docker-2496ED?style=for-the-badge&logo=docker&logoColor=white" alt="Docker">
  <img src="https://img.shields.io/badge/Laravel_Sail-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel Sail">
  <img src="https://img.shields.io/badge/ESLint-4B32C3?style=for-the-badge&logo=eslint&logoColor=white" alt="ESLint">
  <img src="https://img.shields.io/badge/Prettier-F7B93E?style=for-the-badge&logo=prettier&logoColor=black" alt="Prettier">
</p>

### Backend

| Tecnologia | Finalidade |
|---|---|
| [PHP 8.6 no Sail](https://www.php.net/) | Linguagem de programação |
| [Laravel 13](https://laravel.com/) | Framework backend |
| [Inertia.js 3](https://inertiajs.com/) | Integração entre backend e frontend |
| [Composer](https://getcomposer.org/) | Gerenciamento de dependências PHP |

### Frontend

| Tecnologia | Finalidade |
|---|---|
| [Vue.js 3](https://vuejs.org/) | Construção de interfaces reativas |
| [TypeScript](https://www.typescriptlang.org/) | Tipagem estática |
| [Tailwind CSS](https://tailwindcss.com/) | Estilização da interface |
| [Vite](https://vite.dev/) | Compilação e servidor de desenvolvimento |
| [Node.js](https://nodejs.org/) | Ambiente de execução JavaScript |
| [npm](https://www.npmjs.com/) | Gerenciamento de dependências frontend |

### Banco de dados e cache

| Tecnologia | Finalidade |
|---|---|
| [PostgreSQL](https://www.postgresql.org/) | Banco de dados relacional |
| [Redis](https://redis.io/) | Cache, filas e sessões |

### Infraestrutura e ambiente de desenvolvimento

| Tecnologia | Finalidade |
|---|---|
| [Docker](https://www.docker.com/) | Conteinerização dos serviços |
| [Docker Compose](https://docs.docker.com/compose/) | Orquestração do ambiente local |
| [Laravel Sail](https://laravel.com/docs/sail) | Gerenciamento do ambiente Docker |
| [WSL 2](https://learn.microsoft.com/pt-br/windows/wsl/) | Ambiente Linux no Windows |
| [Ubuntu 24.04 LTS](https://ubuntu.com/) | Sistema operacional de desenvolvimento |

### Qualidade de código

| Tecnologia | Finalidade |
|---|---|
| [ESLint](https://eslint.org/) | Análise estática de JavaScript e TypeScript |
| [Prettier](https://prettier.io/) | Formatação automática de código |
| [Prettier Plugin Tailwind CSS](https://github.com/tailwindlabs/prettier-plugin-tailwindcss) | Ordenação das classes Tailwind CSS |
| [Laravel Pint](https://laravel.com/docs/pint) | Padronização de código PHP |
| [PHPUnit](https://phpunit.de/) | Testes automatizados |

## Arquitetura

O projeto adota uma arquitetura de monólito moderno, utilizando Laravel, Inertia.js e Vue 3.

O Laravel gerencia as regras de negócio, autenticação, validações, rotas e persistência dos dados. O Vue 3 é responsável pela interface e pela experiência do usuário.

O Inertia.js conecta essas tecnologias, permitindo construir uma aplicação com experiência de SPA (Single Page Application) sem a necessidade de uma API REST separada para a interface principal.

```mermaid
flowchart LR
    A[Navegador] --> B[Rotas e middleware]
    B --> C[Controllers Laravel]
    C --> D[Regras de negócio]
    D --> E[Eloquent]
    E --> F[(PostgreSQL)]
    D --> G[(Redis)]
    C --> H[Inertia.js]
    H --> I[Vue 3 e TypeScript]
    I --> A
```

## Roadmap

| Etapa | Descrição | Status |
|---|---|---|
| 01 | Configuração do ambiente de desenvolvimento | 🚧 Em andamento |
| 02 | Integração Laravel, Vue e Inertia.js | 🚧 Em andamento |
| 03 | Padronização e qualidade de código | 🚧 Em andamento |
| 04 | Identidade visual e componentes reutilizáveis | ⏳ Planejado |
| 05 | Autenticação e gerenciamento de usuários | ⏳ Planejado |
| 06 | Dashboard financeiro | ⏳ Planejado |
| 07 | Contas e categorias | ⏳ Planejado |
| 08 | Receitas e despesas | ⏳ Planejado |
| 09 | Cartões de crédito | ⏳ Planejado |
| 10 | Planejamento e metas financeiras | ⏳ Planejado |
| 11 | Relatórios e indicadores | ⏳ Planejado |
| 12 | Importação e exportação de dados | ⏳ Planejado |
| 13 | Notificações | ⏳ Planejado |
| 14 | Testes e otimização | ⏳ Planejado |
| 15 | Deploy e publicação | ⏳ Planejado |

## Boas práticas

- Princípios SOLID
- Clean Code
- Separação de responsabilidades
- Componentização e reutilização de interfaces
- Tipagem estática com TypeScript
- Validação de dados no backend
- Controle de acesso e autorização
- Isolamento dos dados financeiros por usuário
- Precisão no tratamento de valores monetários
- Testes automatizados
- Padronização de código
- Versionamento semântico
- Conventional Commits

## Padrão de commits

O projeto utiliza a convenção [Conventional Commits](https://www.conventionalcommits.org/pt-br/v1.0.0/).

| Tipo | Descrição |
|---|---|
| `feat` | Nova funcionalidade |
| `fix` | Correção de erro |
| `docs` | Alterações na documentação |
| `refactor` | Refatoração de código |
| `test` | Criação ou alteração de testes |
| `chore` | Configurações e manutenção do projeto |

### Exemplos

```text
feat(auth): implementa autenticação de usuários
feat(accounts): adiciona cadastro de contas bancárias
feat(transactions): implementa lançamento de despesas
fix(balance): corrige cálculo do saldo disponível
refactor(dashboard): reorganiza componentes financeiros
test(accounts): adiciona testes de transferência entre contas
docs(readme): atualiza documentação do projeto
chore(docker): configura ambiente de desenvolvimento
```

## Autor

Desenvolvido por **José Carlos**.

[![GitHub](https://img.shields.io/badge/GitHub-carlos0ff-181717?style=for-the-badge&logo=github)](https://github.com/carlos0ff)

[Voltar ao topo](#finora)
