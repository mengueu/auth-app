## Como Rodar o Projeto na Sua Máquina Local

Siga os passos abaixo para clonar o projeto do GitHub e configurá-lo para rodar localmente.

###  Pré-requisitos

Antes de começar, você vai precisar ter instalado em sua máquina:
* **Git**
* **PHP** (Versão 8.2 ou superior)
* **Composer**
* **Node.js** & **NPM**
* Um banco de dados (Ex: **MySQL** ou **PostgreSQL**)

---

### 🛠️ Passo a Passo de Configuração e Instalação

#### 1. Clonar o Repositório
Abra o terminal na pasta onde deseja salvar o projeto e rode o comando:
```bash
git clone https://github.com/mengueu/auth-app
```
#### 2. Entrar na Pasta do Projeto
```bash
cd auth-app
```
#### 3. Instalar as Dependências do PHP (Composer)
```bash
composer install
```
#### 4. Instalar as Dependências do Front-end (NPM)
```bash
npm install
```
#### 5. Configurar o Arquivo de Ambiente (.env)
O Laravel precisa de um arquivo .env para gerenciar as senhas e acessos. Copie o arquivo de exemplo de ambiente:
```bash
cp .env.example .env
```
#### 6. Gerar a Chave da Aplicação
```bash
php artisan key:generate
```
#### 7. Configurar o Banco de Dados
Abra o projeto no seu editor de código (como o VS Code) e abra o arquivo .env, procure pelas linhas abaixo e ajuste com as credenciais do seu banco de dados local:
```bash
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=auth_app
DB_USERNAME=root
DB_PASSWORD=
```
#### * Nota: Se você criou uma nova base de dados vazia no seu gerenciador de banco (como phpMyAdmin ou DBeaver), coloque o nome dela em DB_DATABASE.

#### 8. Rodar as Migrations (Criar as Tabelas)
Com o banco configurado e ativo, rode o comando para criar a estrutura das tabelas:
```bash
php artisan migrate
```
#### 9. Criar o Link Simbólico do Storage (Para Imagens/Uploads)
Como o projeto trabalha com upload de imagens, é obrigatório criar o link de armazenamento para que elas fiquem públicas:
```bash
php artisan storage:link
```
### 🏁 Inicializando a Aplicação
Agora que está tudo configurado, você precisará de dois terminais rodando juntos:

Terminal 1: Para rodar o compilador do Tailwind/Vite (Modo Desenvolvimento):
```bash
npm run dev
```

Terminal 2: Para rodar o servidor local do PHP:
```bash
php artisan serve
```
O projeto estará disponível no endereço: http://127.0.0.1:8000