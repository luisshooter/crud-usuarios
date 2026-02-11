# 🚀 CRUD de Usuários - Laravel MVC + MySQL

Sistema completo de CRUD (Create, Read, Update, Delete) para gerenciamento de usuários desenvolvido com **Laravel 10** seguindo a arquitetura **MVC** (Model-View-Controller) e banco de dados **MySQL**.

![Laravel](https://img.shields.io/badge/Laravel-10.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.1+-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-5.7+-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)

## 📋 Índice

- [Funcionalidades](#-funcionalidades)
- [Tecnologias](#️-tecnologias-utilizadas)
- [Pré-requisitos](#-pré-requisitos)
- [Instalação](#-instalação)
- [Estrutura do Projeto](#-estrutura-do-projeto)
- [Rotas da Aplicação](#️-rotas-da-aplicação)
- [Banco de Dados](#️-banco-de-dados)
- [Uso](#-como-usar)
- [Capturas de Tela](#-capturas-de-tela)

## ✨ Funcionalidades

- ✅ **Listar Usuários**: Visualize todos os usuários cadastrados com paginação
- ✅ **Cadastrar Usuário**: Adicione novos usuários ao sistema
- ✅ **Visualizar Detalhes**: Veja informações completas de um usuário
- ✅ **Editar Usuário**: Atualize dados de usuários existentes
- ✅ **Excluir Usuário**: Remova usuários do sistema com confirmação
- ✅ **Validação de Dados**: Validações robustas em português
- ✅ **Mensagens de Feedback**: Alertas de sucesso e erro
- ✅ **Máscara de Telefone**: Formatação automática do telefone
- ✅ **Interface Responsiva**: Design adaptável a todos os dispositivos
- ✅ **Busca e Filtros**: Ordenação e paginação de resultados

## 🛠️ Tecnologias Utilizadas

### Backend
- **Laravel 10.x** - Framework PHP moderno
- **PHP 8.1+** - Linguagem de programação
- **Eloquent ORM** - Mapeamento objeto-relacional
- **Blade** - Template engine do Laravel

### Frontend
- **Bootstrap 5.3** - Framework CSS responsivo
- **Bootstrap Icons** - Biblioteca de ícones
- **JavaScript** - Validações e máscaras

### Banco de Dados
- **MySQL 5.7+** - Sistema de gerenciamento de banco de dados

## 📦 Pré-requisitos

Antes de começar, certifique-se de ter instalado:

- **PHP >= 8.1**
  ```bash
  php -v
  ```
- **Composer** (Gerenciador de dependências do PHP)
  ```bash
  composer -v
  ```
- **MySQL >= 5.7** ou **MariaDB >= 10.2**
  ```bash
  mysql --version
  ```
- **Servidor Web** (Apache, Nginx) ou use o servidor embutido do PHP

## 🔧 Instalação

### 1. Clone ou Baixe o Projeto

```bash
# Se estiver usando Git
git clone https://github.com/seu-usuario/crud-usuarios-laravel.git
cd crud-usuarios-laravel

# Ou simplesmente extraia o arquivo ZIP
unzip crud-usuarios-laravel.zip
cd crud-usuarios
```

### 2. Instale as Dependências

```bash
composer install
```

### 3. Configure o Arquivo de Ambiente

```bash
# Copie o arquivo de exemplo
cp .env.example .env

# Gere a chave da aplicação
php artisan key:generate
```

### 4. Configure o Banco de Dados

Edite o arquivo `.env` com suas credenciais:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=crud_usuarios
DB_USERNAME=root
DB_PASSWORD=sua_senha_aqui
```

### 5. Crie o Banco de Dados

```bash
# Opção 1: Usando o arquivo SQL fornecido
mysql -u root -p < database.sql

# Opção 2: Criando manualmente
mysql -u root -p
```

```sql
CREATE DATABASE crud_usuarios CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
EXIT;
```

### 6. Execute as Migrations

```bash
php artisan migrate
```

### 7. Inicie o Servidor

```bash
php artisan serve
```

🎉 **Pronto!** Acesse: http://localhost:8000

## 📁 Estrutura do Projeto

```
crud-usuarios/
│
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       └── UsuarioController.php    # Controller (Lógica de negócio)
│   │
│   └── Models/
│       └── Usuario.php                   # Model (Representação da tabela)
│
├── database/
│   └── migrations/
│       └── 2024_01_01_000000_create_usuarios_table.php
│
├── resources/
│   └── views/                            # Views (Interface do usuário)
│       ├── layout.blade.php              # Layout base
│       └── usuarios/
│           ├── index.blade.php           # Listagem
│           ├── create.blade.php          # Formulário de criação
│           ├── edit.blade.php            # Formulário de edição
│           └── show.blade.php            # Visualização
│
├── routes/
│   └── web.php                           # Rotas da aplicação
│
├── public/
│   └── index.php                         # Ponto de entrada
│
├── .env                                  # Configurações do ambiente
├── composer.json                         # Dependências do projeto
├── database.sql                          # Script SQL do banco
└── README.md                             # Este arquivo
```

### 🏗️ Arquitetura MVC

**Model (Modelo)**
- Arquivo: `app/Models/Usuario.php`
- Responsável pela lógica de dados e comunicação com o banco

**View (Visão)**
- Arquivos: `resources/views/usuarios/*.blade.php`
- Responsável pela interface e apresentação dos dados

**Controller (Controlador)**
- Arquivo: `app/Http/Controllers/UsuarioController.php`
- Responsável pela lógica de negócio e mediação entre Model e View

## 🛣️ Rotas da Aplicação

| Método HTTP | URI                    | Ação                      | Nome da Rota       |
|-------------|------------------------|---------------------------|--------------------|
| GET         | `/`                    | Redireciona para lista    | -                  |
| GET         | `/usuarios`            | Listar todos os usuários  | usuarios.index     |
| GET         | `/usuarios/create`     | Exibir form de cadastro   | usuarios.create    |
| POST        | `/usuarios`            | Salvar novo usuário       | usuarios.store     |
| GET         | `/usuarios/{id}`       | Exibir detalhes           | usuarios.show      |
| GET         | `/usuarios/{id}/edit`  | Exibir form de edição     | usuarios.edit      |
| PUT/PATCH   | `/usuarios/{id}`       | Atualizar usuário         | usuarios.update    |
| DELETE      | `/usuarios/{id}`       | Excluir usuário           | usuarios.destroy   |

Para ver todas as rotas:
```bash
php artisan route:list
```

## 🗄️ Banco de Dados

### Estrutura da Tabela `usuarios`

| Campo            | Tipo         | Descrição                        | Restrições        |
|------------------|--------------|----------------------------------|-------------------|
| id               | BIGINT       | Identificador único              | PK, Auto-increment|
| nome             | VARCHAR(100) | Nome completo                    | NOT NULL          |
| email            | VARCHAR(100) | Email do usuário                 | NOT NULL, UNIQUE  |
| telefone         | VARCHAR(20)  | Telefone de contato              | NULL              |
| data_nascimento  | DATE         | Data de nascimento               | NULL              |
| status           | ENUM         | Status (ativo/inativo)           | NOT NULL          |
| created_at       | TIMESTAMP    | Data de criação                  | NULL              |
| updated_at       | TIMESTAMP    | Data de atualização              | NULL              |

### Índices

- **PRIMARY KEY**: `id`
- **UNIQUE**: `email`
- **INDEX**: `email`, `status`, `created_at`

## 📖 Como Usar

### Cadastrar um Novo Usuário

1. Acesse http://localhost:8000
2. Clique em **"Novo Usuário"** ou acesse `/usuarios/create`
3. Preencha o formulário:
   - **Nome** (obrigatório)
   - **Email** (obrigatório e único)
   - **Telefone** (opcional)
   - **Data de Nascimento** (opcional)
   - **Status** (obrigatório: Ativo ou Inativo)
4. Clique em **"Cadastrar Usuário"**

### Visualizar Usuários

1. Acesse http://localhost:8000 ou `/usuarios`
2. Veja a lista completa com paginação
3. Clique no ícone 👁️ para ver detalhes

### Editar um Usuário

1. Na listagem, clique no ícone ✏️
2. Modifique os dados desejados
3. Clique em **"Atualizar Usuário"**

### Excluir um Usuário

1. Na listagem ou visualização, clique no ícone 🗑️
2. Confirme a exclusão
3. O usuário será removido permanentemente

## 🎨 Capturas de Tela

### Tela de Listagem
- Tabela responsiva com todos os usuários
- Paginação automática (10 registros por página)
- Botões de ação: Visualizar, Editar, Excluir
- Badge de status colorido

### Tela de Cadastro
- Formulário com validações
- Máscara automática no telefone
- Mensagens de erro em português
- Design limpo e intuitivo

### Tela de Visualização
- Todos os dados do usuário
- Informações de criação e atualização
- Ações rápidas: Editar ou Excluir

## ✅ Validações Implementadas

### Campo Nome
- ✔️ Obrigatório
- ✔️ Máximo 100 caracteres
- ✔️ Tipo string

### Campo Email
- ✔️ Obrigatório
- ✔️ Formato de email válido
- ✔️ Único no banco de dados
- ✔️ Máximo 100 caracteres

### Campo Telefone
- ✔️ Opcional
- ✔️ Máximo 20 caracteres
- ✔️ Formatação automática

### Campo Data de Nascimento
- ✔️ Opcional
- ✔️ Formato de data válido
- ✔️ Deve ser anterior a hoje

### Campo Status
- ✔️ Obrigatório
- ✔️ Valores aceitos: "ativo" ou "inativo"

## 🔐 Segurança

- **Proteção CSRF**: Tokens em todos os formulários
- **Mass Assignment Protection**: Campos fillable definidos
- **SQL Injection**: Prevenido pelo Eloquent ORM
- **XSS Protection**: Blade escapa automaticamente

## 🚀 Comandos Úteis

```bash
# Limpar cache
php artisan cache:clear
php artisan config:clear
php artisan view:clear

# Verificar rotas
php artisan route:list

# Criar migration
php artisan make:migration nome_da_migration

# Executar migrations
php artisan migrate

# Reverter última migration
php artisan migrate:rollback

# Criar controller
php artisan make:controller NomeController

# Criar model
php artisan make:model NomeModel

# Servidor de desenvolvimento
php artisan serve --port=8080
```

## 🐛 Solução de Problemas

### Erro: "SQLSTATE[HY000] [1049] Unknown database"
**Solução**: Certifique-se de que o banco `crud_usuarios` foi criado.

### Erro: "Access denied for user"
**Solução**: Verifique as credenciais no arquivo `.env`.

### Erro: "Class 'PDO' not found"
**Solução**: Habilite a extensão PDO no `php.ini`:
```ini
extension=pdo_mysql
```

### Erro: "419 Page Expired"
**Solução**: Certifique-se de que o token CSRF está presente nos formulários:
```blade
@csrf
```

### Porta 8000 já em uso
**Solução**: Use outra porta:
```bash
php artisan serve --port=8080
```

## 📚 Recursos Adicionais

- [Documentação Oficial do Laravel](https://laravel.com/docs)
- [Laravel Bootcamp](https://bootcamp.laravel.com)
- [Laracasts - Video Tutorials](https://laracasts.com)
- [Bootstrap Documentation](https://getbootstrap.com/docs)

## 📝 Licença

Este projeto está sob a licença MIT. Sinta-se livre para usar, modificar e distribuir.

## 👨‍💻 Autor

Desenvolvido com ❤️ usando Laravel MVC

---

**⭐ Se este projeto foi útil, considere dar uma estrela!**
