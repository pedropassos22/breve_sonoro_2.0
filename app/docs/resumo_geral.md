# BREVE SONORO — CONTEXTO DO SISTEMA (RESUMO PORTÁVEL)

## 🎯 Objetivo

Sistema web para acompanhamento de músicas/álbuns (inspiração: TV Time, porém musical).

**Não é um site. É um sistema.**

Stack atual:

* PHP puro estruturado
* MySQL
* Arquitetura em camadas
* Responsivo desde a base

---

## 🧱 Arquitetura do Projeto

Estrutura:

breve-sonoro/
│
├── app/                # Backend da aplicação
│   ├── Core/
│   ├── Models/
│   ├── Controllers/
│
├── config/
│   └── config.php      # NÃO possui credenciais
│
├── storage/
│   └── logs/
│
├── public/             # ÚNICA pasta pública
│   ├── index.php
│   ├── login.php
│   ├── admin.php
│   └── assets/
│
├── bootstrap.php       # Inicialização global
├── .env                # Variáveis sensíveis
├── schema.sql          # Banco descartável
├── .gitignore
└── .htaccess

---

## 🔐 Regras Arquiteturais

### Camadas

* public = interface web
* app = backend
* storage = arquivos internos
* config = configuração

### Paths Globais (definidos no bootstrap)

* APP_PATH
* PUBLIC_PATH
* STORAGE_PATH

Nunca usar caminhos relativos frágeis.

---

## 🔑 Segurança Implementada

✔ `.env` fora do `/public`
✔ `.env` ignorado pelo Git
✔ `.htaccess` bloqueando acesso direto
✔ erros PHP ocultos do usuário
✔ logs direcionados para `/storage`

.gitignore:

```
/.env
/storage/
/vendor/
```

.htaccess:

```
<Files ".env">
    Require all denied
</Files>

<Files "bootstrap.php">
    Require all denied
</Files>
```

---

## ⚙️ Bootstrap do Sistema

Responsável por:

* definir paths globais
* carregar `.env`
* carregar config
* iniciar sessão

Todas as páginas públicas iniciam com:

```php
require_once dirname(__DIR__) . '/bootstrap.php';
```

---

## 🗄️ Banco de Dados (DESCARTÁVEL)

O sistema deve ser recriado apenas com:

repositório + schema.sql

Nunca depender de um único banco existente.

---

### Tabela usuarios

* id
* nome
* email (UNIQUE)
* senha (hash)
* tipo ENUM('admin','usuario')
* criado_em

---

### Tabela bandas

* id
* nome
* slug (UNIQUE)
* imagem
* ano_formacao
* cidade
* criado_em

---

### Tabela albuns

* id
* banda_id (FK → bandas)
* titulo
* ano
* capa
* criado_por (FK → usuarios)
* criado_em

Regras:

* apagar banda remove álbuns automaticamente
* apagar usuário mantém álbum (SET NULL)

---

## 🧩 Páginas do Sistema

### login.php

Login + Cadastro

### index.php

Lista pública de álbuns
Menu:

* login/logout
* dash (futuro)
* admin (apenas admin)

### admin.php

Painel administrativo protegido por sessão.

---

## 🧠 Filosofia do Projeto

* O usuário não programa, apenas decide arquitetura.
* O ChatGPT escreve o código.
* Sempre explicar:

  * o que apagar
  * o que colar
  * onde colar

---

## 🚀 Estado Atual do Sistema

✅ Arquitetura em camadas
✅ Bootstrap central
✅ ENV seguro
✅ Banco relacional estruturado
✅ Sistema pronto para autenticação
✅ Base preparada para MVC real

---

## 🔜 Próximos Passos Planejados

1. Autoload automático (PSR-4)
2. Camada Models
3. Sistema completo de autenticação
4. Middleware de permissões
5. Dashboard
6. Painel Admin de cadastro de bandas e álbuns
7. Design system responsivo
