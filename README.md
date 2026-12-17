# Organizze

> Simplifique sua vida financeira, organize suas contas e conquiste seus objetivos.

O **Organizze** é uma aplicação web de gestão financeira pessoal, inspirada nas plataformas Contas Online, Organizze e CafeControl, desenvolvida com o objetivo de proporcionar uma experiência simples, intuitiva e eficiente no gerenciamento das finanças pessoais.

A proposta é centralizar as informações financeiras em um único ambiente, permitindo acompanhar receitas, despesas, contas bancárias, cartões de crédito, orçamentos e metas financeiras.

O projeto também tem como objetivo aprofundar conhecimentos em desenvolvimento web moderno, arquitetura de software, boas práticas de programação e qualidade de código.

## Status do projeto

🚧 Em desenvolvimento.

## Funcionalidades previstas

### Autenticação e usuários

- [ ] Cadastro de usuários
- [ ] Login e logout
- [ ] Recuperação de senha
- [ ] Verificação de e-mail
- [ ] Gerenciamento de perfil
- [ ] Autenticação em dois fatores
- [ ] Preferências do usuário

### Dashboard financeiro

- [ ] Visão geral das finanças
- [ ] Saldo consolidado das contas
- [ ] Resumo mensal de receitas e despesas
- [ ] Gráfico de evolução patrimonial
- [ ] Gráfico de despesas por categoria
- [ ] Próximos vencimentos
- [ ] Últimas movimentações
- [ ] Previsão de saldo

### Contas financeiras

- [ ] Cadastro de contas bancárias
- [ ] Cadastro de carteiras
- [ ] Contas de investimento
- [ ] Saldo inicial e ajustes de saldo
- [ ] Transferências entre contas
- [ ] Extrato de movimentações
- [ ] Conciliação bancária
- [ ] Arquivamento de contas

### Receitas e despesas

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

### Cartões de crédito

- [ ] Cadastro de cartões de crédito
- [ ] Controle de limite disponível
- [ ] Configuração de fechamento e vencimento
- [ ] Compras parceladas
- [ ] Gerenciamento de faturas
- [ ] Pagamento de faturas
- [ ] Antecipação de parcelas
- [ ] Histórico de faturas

### Categorias e etiquetas

- [ ] Categorias de receitas e despesas
- [ ] Subcategorias personalizadas
- [ ] Etiquetas para movimentações
- [ ] Personalização de cores e ícones
- [ ] Categorização automática

### Planejamento financeiro

- [ ] Orçamentos mensais
- [ ] Limites de gastos por categoria
- [ ] Metas financeiras
- [ ] Reserva de emergência
- [ ] Acompanhamento de progresso
- [ ] Projeção de receitas e despesas
- [ ] Alertas de orçamento

### Relatórios e indicadores

- [ ] Fluxo de caixa
- [ ] Demonstrativo de receitas e despesas
- [ ] Relatórios por categoria
- [ ] Relatórios por conta
- [ ] Comparativo mensal e anual
- [ ] Evolução patrimonial
- [ ] Indicadores financeiros
- [ ] Exportação para PDF
- [ ] Exportação para Excel e CSV

### Importação e integração

- [ ] Importação de extratos OFX
- [ ] Importação de arquivos CSV
- [ ] Identificação de lançamentos duplicados
- [ ] Associação de movimentações importadas
- [ ] Exportação de dados financeiros

### Notificações

- [ ] Lembretes de vencimentos
- [ ] Alertas de contas atrasadas
- [ ] Avisos de fechamento de faturas
- [ ] Alertas de limites de gastos
- [ ] Notificações por e-mail
- [ ] Central de notificações

### Interface e experiência do usuário

- [ ] Interface responsiva
- [ ] Tema claro e escuro
- [ ] Dashboard personalizável
- [ ] Formatação monetária brasileira
- [ ] Internacionalização
- [ ] Atalhos de teclado
- [ ] Recursos de acessibilidade

## Tecnologias utilizadas

### Backend

| Tecnologia | Finalidade |
|---|---|
| [PHP 8.4](https://www.php.net/) | Linguagem de programação |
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
flowchart TD
    A[Usuário] --> B[Navegador]
    B --> C[Laravel]
    C --> D[Rotas e Middlewares]
    D --> E[Controllers]
    E --> F[Regras de negócio]
    F --> G[Eloquent ORM]
    G --> H[(PostgreSQL)]
    F --> I[(Redis)]
    E --> J[Inertia.js]
    J --> K[Vue 3 + TypeScript]
    K --> L[Tailwind CSS]
    L --> B
```

## Boas práticas

O desenvolvimento do projeto busca seguir as seguintes práticas:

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

## Inspirações

Este projeto utiliza como referências funcionais as seguintes plataformas de gestão financeira:

- Contas Online
- Organizze
- CafeControl

Trata-se de um projeto independente, desenvolvido para fins de aprendizado e utilização pessoal, sem vínculo oficial com as plataformas mencionadas.

## Autor

Desenvolvido por **José Carlos**.

[![GitHub](https://img.shields.io/badge/GitHub-carlos0ff-181717?style=for-the-badge&logo=github)](https://github.com/carlos0ff)

---

<p align="center">
    Desenvolvido com Laravel, Vue.js e TypeScript.
</p>
