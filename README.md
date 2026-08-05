# Sistema de Login em PHP

Sistema de autenticação completo, desenvolvido do zero como projeto de estudo, aplicando boas práticas de segurança e organização de código.

##  Funcionalidades

- Cadastro de usuários com validação de senha e verificação de e-mail duplicado
- Login com sessões (`$_SESSION`)
- Proteção de páginas restritas
- Logout
- Edição de perfil (nome e e-mail)
- Upload de foto de perfil
- Troca de senha com confirmação da senha atual
- Mensagens de erro estilizadas (flash messages via sessão)

##  Tecnologias utilizadas

- PHP 8 (Orientação a Objetos)
- PDO com Prepared Statements
- MySQL
- Bootstrap 4
- JavaScript (manipulação de DOM)
- Hash de senha com `password_hash()` / `password_verify()`

##  Boas práticas de segurança aplicadas

- Senhas nunca armazenadas em texto puro (hash bcrypt)
- Prepared Statements em todas as queries (proteção contra SQL Injection)
- Dados sensíveis de sessão (`id` do usuário) nunca dependem de input do usuário
- Nomes de arquivos de upload gerados de forma única, evitando sobrescrita e ataques

##  Estrutura do projeto

\`\`\`
sistema_login/
├── assets/
│   ├── css/
│   └── uploads/
├── config/
│   └── conexao.php
├── controllers/
│   ├── CadastroController.php
│   ├── LoginController.php
│   ├── PerfilController.php
│   ├── processarCadastro.php
│   ├── processarLogin.php
│   ├── processarEdicao.php
│   └── processarTrocaSenha.php
├── index.php
├── login.php
├── cadastro.php
├── perfil.php
└── logout.php
\`\`\`

## Como rodar localmente

1. Clone este repositório dentro da pasta `htdocs` do XAMPP
2. Crie o banco de dados `sistema_login` no phpMyAdmin
3. Importe a estrutura da tabela (veja `database.sql`)
4. Ajuste as credenciais em `config/conexao.php`, se necessário
5. Acesse `http://localhost/sistema_login/`

## Screenshots

*(adicionar prints das telas de login, cadastro e perfil aqui)*

## Aprendizados

Este projeto foi construído em etapas, com foco em entender profundamente cada conceito antes de avançar: conexão com banco, orientação a objetos em PHP, hash de senha, sessões, upload de arquivos e organização de código em camadas (config/controllers).