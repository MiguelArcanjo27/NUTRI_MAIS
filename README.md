# 🥗 Nutri+ — Plataforma de Gestão e Acompanhamento Nutricional

<p align="center">
  <strong>Uma solução digital para integrar acompanhamento nutricional, gestão de pacientes e evolução física.</strong>
</p>

<p align="center">
  PHP • Vue.js 3 • JavaScript • MySQL • Tailwind CSS • Vite
</p>

---

## 📌 Sobre o projeto

O **Nutri+** é uma plataforma web desenvolvida com o objetivo de centralizar e facilitar o acompanhamento nutricional, conectando profissionais da nutrição aos seus pacientes por meio de ferramentas digitais.

A aplicação permite organizar informações de usuários, pacientes, dietas, refeições, treinos e evolução física em um único ambiente.

O projeto está sendo desenvolvido individualmente, abrangendo desde a estruturação do banco de dados até a implementação das funcionalidades de front-end e back-end.

## 🎯 Objetivos

- Facilitar o gerenciamento de pacientes e profissionais.
- Centralizar informações nutricionais.
- Organizar dietas e refeições.
- Permitir o acompanhamento da evolução física.
- Disponibilizar painéis administrativos.
- Desenvolver uma aplicação organizada, intuitiva e preparada para futuras integrações.

## 🚀 Funcionalidades

### 👤 Usuários e autenticação
- Cadastro de usuários.
- Login e autenticação.
- Gerenciamento de acesso.
- Proteção de rotas da aplicação.

### 🩺 Gestão de pacientes e profissionais
- Cadastro e gerenciamento de pacientes.
- Vínculo entre nutricionistas e pacientes.
- Centralização das informações dos usuários.

### 🥗 Gestão nutricional
- Controle de dietas.
- Organização de refeições.
- Gerenciamento de informações nutricionais.

### 📈 Acompanhamento de evolução
- Módulo de acompanhamento da evolução física.
- Organização de informações relacionadas ao progresso dos pacientes.

### 📊 Dashboard administrativo
- Painel para visualização de informações.
- Resumo de atividades e indicadores.
- Exibição de informações sobre treinos recentes.

> **Observação:** alguns indicadores do dashboard, como calorias, passos e frequência cardíaca, ainda utilizam dados demonstrativos. A integração com fontes reais de dados está prevista para etapas futuras.

## 🖥️ Demonstração da interface

Confira algumas telas da aplicação Nutri+.

### 🔐 Tela de Login

Interface de autenticação com opções para entrar na plataforma ou criar uma nova conta.

![Tela de Login do Nutri+](docs/imagens/login.png)

### 📊 Dashboard

Painel principal com resumo das atividades, indicadores de acompanhamento físico e informações sobre os treinos recentes.

![Dashboard do Nutri+](docs/imagens/dashboard.png)

## 🛠️ Tecnologias utilizadas

| Tecnologia | Aplicação |
|---|---|
| PHP | Desenvolvimento do back-end |
| Vue.js 3 | Construção das interfaces |
| JavaScript | Lógica e interatividade |
| MySQL | Gerenciamento do banco de dados |
| Tailwind CSS | Estilização das interfaces |
| Vite | Ambiente de desenvolvimento do front-end |
| HTML5 e CSS3 | Estrutura e apresentação |
| Git e GitHub | Versionamento e gerenciamento do código |

## 🏗️ Arquitetura do projeto

O Nutri+ possui uma arquitetura dividida entre front-end e back-end, separando as responsabilidades e facilitando a manutenção e evolução da aplicação.

```text
NUTRI_MAIS/
│
├── backend/
│   ├── config/
│   │   ├── database.php
│   │   └── cors.php
│   ├── models/
│   ├── api/
│   └── database/
│       └── schema.sql
│
├── frontend/
│   ├── src/
│   │   ├── views/
│   │   ├── router/
│   │   ├── services/
│   │   └── assets/
│   ├── package.json
│   └── vite.config.js
│
├── docs/
│   └── images/
│       ├── login.png
│       └── dashboard.png
│
├── .env.example
├── .gitignore
└── README.md
```

### Back-end

Desenvolvido em PHP, responsável pelo processamento das informações, comunicação com o banco de dados e disponibilização de endpoints no formato JSON.

### Front-end

Construído com Vue.js 3 e Vite, responsável pela interface do usuário, navegação entre os módulos e comunicação com o back-end por meio de requisições HTTP.

### Banco de dados

MySQL utilizado para armazenar e organizar os dados da aplicação.

## 🔐 Autenticação e segurança

A aplicação utiliza mecanismos de autenticação e controle de acesso:

- Sessões nativas do PHP (`$_SESSION`).
- Cookies de sessão para manutenção da autenticação.
- Rotas protegidas no Vue Router.
- Verificação da autenticação por meio do endpoint `/api/auth/eu.php`.
- Comunicação entre front-end e back-end utilizando credenciais de sessão.

## ⚙️ Como executar o projeto

### 1. Pré-requisitos

Antes de iniciar, certifique-se de possuir:

- PHP instalado e configurado.
- MySQL.
- Node.js e npm.
- Git.
- Extensão `pdo_mysql` habilitada no PHP.

### 2. Clonar o repositório

```bash
git clone https://github.com/MiguelArcanjo27/NUTRI_MAIS.git
```

Entre na pasta do projeto:

```bash
cd NUTRI_MAIS
```

### 3. Configurar o banco de dados

Crie o banco de dados:

```sql
CREATE DATABASE nutriplus;
```

Execute o arquivo de estrutura:

```bash
mysql -u root -p nutriplus < backend/database/schema.sql
```

### 4. Configurar a conexão

Configure as credenciais do banco de dados no arquivo:

```text
backend/config/database.php
```

O projeto disponibiliza também o arquivo `.env.example` como referência para as variáveis de conexão.

Exemplo:

```env
DB_HOST=localhost
DB_PORT=3306
DB_NAME=nutriplus
DB_USER=root
DB_PASS=
```

**Importante:** não compartilhe senhas ou credenciais reais no repositório.

### 5. Iniciar o back-end

Entre na pasta:

```bash
cd backend
```

Execute o servidor PHP:

```bash
php -S localhost:8000
```

### 6. Instalar as dependências do front-end

Em outro terminal, entre na pasta:

```bash
cd frontend
```

Instale as dependências:

```bash
npm install
```

### 7. Iniciar o front-end

Execute:

```bash
npm run dev
```

A aplicação estará disponível em:

```text
http://localhost:5173
```

O front-end utiliza o back-end disponível em:

```text
http://localhost:8000
```

Caso a porta do back-end seja alterada, ajuste a variável `BASE_URL` em `frontend/src/services/api.js` e a origem permitida em `backend/config/cors.php`.

## 📌 Status do desenvolvimento

O Nutri+ está em desenvolvimento contínuo.

### Implementações existentes

- Estrutura inicial do front-end e back-end.
- Integração com banco de dados MySQL.
- Módulo de autenticação por sessões.
- Proteção de rotas.
- Módulos de gerenciamento nutricional.
- Estrutura de acompanhamento de evolução.
- Painéis administrativos.

### Próximas melhorias planejadas

- Implementação de comunicação entre pacientes e profissionais.
- Sistema de gamificação e acompanhamento de metas.
- Integração com dispositivos e plataformas de monitoramento físico.
- Marketplace de serviços.
- Implementação de planos premium.
- Integração de dados reais aos indicadores do dashboard.

## 👨‍💻 Desenvolvedor

**Miguel Arcanjo**

Estudante de Análise e Desenvolvimento de Sistemas e desenvolvedor Full Stack em formação.

Projeto desenvolvido individualmente como iniciativa prática de aplicação de conhecimentos em desenvolvimento web, integração de sistemas e gerenciamento de bancos de dados.

- **GitHub:** [@MiguelArcanjo27](https://github.com/MiguelArcanjo27)
- **Repositório:** [Nutri+](https://github.com/MiguelArcanjo27/NUTRI_MAIS)
- **LinkedIn:** [Miguel Arcanjo](https://linkedin.com/in/miguel-arcanjo-633345353)

---

<p align="center">
  Desenvolvido com dedicação por Miguel Arcanjo.
</p>

<p align="center">
  <strong>Nutri+ — Sua evolução, organizada.</strong>
</p>
