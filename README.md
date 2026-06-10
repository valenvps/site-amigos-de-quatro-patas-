# Sistema de Adoção de Animais — Amigos de Quatro Patas 🐾

Este é um sistema web completo em PHP e MySQL desenvolvido para gerenciar o processo de adoção de animais em uma ONG. O projeto possui operações CRUD completas para **Animais**, **Adotantes** e **Solicitações de Adoção** (Bônus).

---

## 🛠️ Tecnologias Utilizadas

- **Linguagem**: PHP 7.x / 8.x
- **Banco de Dados**: MySQL / MariaDB (com chaves estrangeiras e integridade referencial)
- **Persistência**: PDO (PHP Data Objects) com *Prepared Statements* contra SQL Injection
- **Interface**: HTML5, CSS3 integrado com o design original, Javascript para confirmações.

---

## 🏗️ Requisitos do Sistema

Para rodar o projeto localmente, você precisará de um servidor web local com PHP e MySQL.
Recomendamos o **XAMPP** ou o **Laragon**.

---

## 🚀 Instruções de Instalação e Execução

### Opção 1: Rodando no XAMPP (Windows/Linux/macOS)

1. **Copiar os arquivos**:
   Copie a pasta inteira do projeto (`site-adocao-main`) para o diretório `htdocs` do seu XAMPP:
   - No Windows: `C:\xampp\htdocs\site-adocao-main`
   - No Linux: `/opt/lampp/htdocs/site-adocao-main`
   - No macOS: `/Applications/XAMPP/xamppfiles/htdocs/site-adocao-main`

2. **Iniciar o Servidor**:
   Abra o painel de controle do XAMPP e ative os módulos **Apache** e **MySQL**.

3. **Importar o Banco de Dados**:
   - Acesse o phpMyAdmin em seu navegador: [http://localhost/phpmyadmin/](http://localhost/phpmyadmin/)
   - Crie um banco de dados chamado `adocao_animais` com a colação (collation) `utf8mb4_general_ci`.
   - Clique na aba **Importar**, escolha o arquivo `banco.sql` localizado na raiz do projeto e clique em **Executar** (ou **Go**).
   - *Alternativa rápida via terminal (no Windows):*
     ```powershell
     C:\xampp\mysql\bin\mysql.exe -u root -e "source C:\xampp\htdocs\site-adocao-main\banco.sql"
     ```

4. **Acessar a Aplicação**:
   Abra o navegador e acesse o endereço:
   [http://localhost/site-adocao-main/index.php](http://localhost/site-adocao-main/index.php)

---

### Opção 2: Rodando no Laragon (Windows)

1. **Copiar os arquivos**:
   Copie a pasta inteira do projeto (`site-adocao-main`) para a pasta `www` do Laragon:
   - Local: `C:\laragon\www\site-adocao-main`

2. **Iniciar os Serviços**:
   Abra o painel do Laragon e clique no botão **Start All** para iniciar o Apache e o MySQL.

3. **Importar o Banco de Dados**:
   - Clique no botão **Database** no painel do Laragon para abrir o HeidiSQL (ou acesse o phpMyAdmin).
   - Crie uma base de dados chamada `adocao_animais`.
   - Clique com o botão direito no banco criado, selecione **Carregar arquivo SQL** e selecione o arquivo `banco.sql` da raiz do projeto, então execute o script.

4. **Acessar a Aplicação**:
   Se o Laragon estiver com a opção "Auto Virtual Hosts" ativa, você pode acessar pelo domínio virtual criado:
   [http://site-adocao-main.test/](http://site-adocao-main.test/)
   Caso contrário, acesse por:
   [http://localhost/site-adocao-main/index.php](http://localhost/site-adocao-main/index.php)

---

## 🗄️ Estrutura de Arquivos

```
/site-adocao-main/
├── index.php                  ← Página inicial (Home)
├── suporte.php                ← Página de suporte/Fale Conosco
├── db.php                     ← Conexão com o banco de dados via PDO
├── banco.sql                  ← Script de banco de dados e sementes iniciais
├── README.md                  ← Manual de instalação e instruções
│
├── /animais/                  ← Módulo de Animais (CRUD)
│   ├── listar.php             ← Visualização e gerenciamento administrativo
│   ├── detalhe.php            ← Visualização detalhada do animal
│   ├── cadastrar.php          ← Formulário e ação de cadastro
│   ├── editar.php             ← Formulário e ação de edição
│   └── deletar.php            ← Ação de exclusão segura
│
├── /adotantes/                ← Módulo de Adotantes (CRUD)
│   ├── listar.php             ← Tabela de adotantes cadastrados
│   ├── cadastrar.php          ← Formulário de cadastro de adotante
│   ├── editar.php             ← Formulário de edição de adotante
│   └── deletar.php            ← Ação de exclusão com integridade
│
├── /adocoes/                  ← Módulo de Adoções (CRUD Bônus)
│   ├── listar.php             ← Painel administrativo de solicitações
│   ├── solicitar.php          ← Formulário de solicitação de adoção
│   ├── atualizar_status.php   ← Ação para aprovar ou recusar solicitações
│   └── cancelar.php           ← Ação para cancelar e excluir solicitações
│
├── /includes/                 ← Componentes e layouts compartilhados
│   ├── header.php             ← Cabeçalho e barra de navegação comum
│   └── footer.php             ← Rodapé e dados dos integrantes
│
├── /Style/                    ← Estilos CSS (Adições na parte inferior de adocao.css)
│   ├── adocao.css             ← Contém estilos das tabelas, formulários e badges
│   ├── home.css
│   └── suporte.css
│
├── /Assets/                   ← Imagens estáticas originais do site
└── /uploads/                  ← Fotos enviadas pelos usuários (com .gitkeep)
```

---

## 📋 Integrantes do Grupo

*As informações dos integrantes do grupo são renderizadas no rodapé de todas as páginas:*
- **Nome Completo**: `[Nome Completo do Integrante]`
- **Matrícula**: `[Matrícula]`
- **Turma**: `[Turma]`

*(Você pode editar estas informações editando diretamente o arquivo [includes/footer.php](file:///c:/xampp/htdocs/site-adocao-main/includes/footer.php).)*
