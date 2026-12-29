# FLUXO COMPLETO DA COMUNICACAO FRONT-END AO BACK-END

```bash
┌─────────────────────────────────────────────────────────────────────────────────┐
│                          NAVEGADOR (outra máquina na Ethernet)                   │
│                                                                                 │
│  ┌───────────────────────────────────────────────────────────────────────────┐  │
│  │  URL: http://192.168.1.X/?rota=login                                     │  │
│  │                                                                           │  │
│  │  HTML (view/login.php)                                                   │  │
│  │  ├── <form> (só estrutura visual — NUNCA envia)                         │  │
│  │  ├── <script src="/assets/js/login.js">                                  │  │
│  │  │                                                                       │  │
│  │  │  login.js:                                                            │  │
│  │  │    1. valida campos (email, senha)                                    │  │
│  │  │    2. fetch('?endpoint=login', { method:'POST', body: JSON })         │  │
│  │  │    3. recebe { success: true }                                        │  │
│  │  │    4. window.location = '?rota=dashboard'                             │  │
│  │  │                                                                       │  │
│  │  Cookie no navegador: PHPSESSID=a3f8c2... (SÓ UM ID, não contém token)  │  │
│  └───────────────────────────────────────────────────────────────────────────┘  │
└─────────────────────────────────────────────────────────────────────────────────┘
         │
         │  HTTP Request (porta 80)
         │  Cookie: PHPSESSID=a3f8c2...
         │  Body: {"email":"...","password":"..."}
         │
         ▼
┌─────────────────────────────────────────────────────────────────────────────────┐
│                        APACHE (porta 80) — SEU PC                              │
│                                                                                 │
│  DocumentRoot: /frontApiStudios/public/                                         │
│                                                                                 │
│  ┌───────────────────────────────────────────────────────────────────────────┐  │
│  │  public/index.php  (ponto de entrada ÚNICO)                              │  │
│  │                                                                           │  │
│  │  1. require core/appSettings.php                                         │  │
│  │       │                                                                   │  │
│  │       ├── require core/api.php                                           │  │
│  │       │       │                                                           │  │
│  │       │       ├── session_start()                                        │  │
│  │       │       │                                                           │  │
│  │       │       ├── GUARD: isset($_GET['endpoint'])?                       │  │
│  │       │       │       │                                                   │  │
│  │       │       │       ├── NÃO → return (deixa Router renderizar)         │  │
│  │       │       │       │                                                   │  │
│  │       │       │       └── SIM → executa cURL → exit                      │  │
│  │       │       │                                                           │  │
│  │       │       ├── endpoint=login → cURL POST → Laravel /api/login        │  │
│  │       │       │       → $_SESSION['api_token'] = "abc123"                │  │
│  │       │       │       → echo '{"success":true}' → exit                   │  │
│  │       │       │                                                           │  │
│  │       │       ├── endpoint=logout → unset($_SESSION['api_token'])        │  │
│  │       │       │                                                           │  │
│  │       │       └── endpoint=outros → cURL (com Bearer) → Laravel          │  │
│  │       │                                                                   │  │
│  │       ├── require route/Router.php  (só define a classe)                 │  │
│  │       │                                                                   │  │
│  │       └── define BASE_PATH_CSS / IMG / JS                                │  │
│  │                                                                           │  │
│  │  2. $router = new Router($uri)                                           │  │
│  │     $router->redirect()                                                  │  │
│  │       │                                                                   │  │
│  │       ├── checa AUTH_REQUIRED (dashboard)                                │  │
│  │       │       └── sem token → 302 → ?rota=login                         │  │
│  │       │                                                                   │  │
│  │       └── require view/{rota}.php  (renderiza HTML)                      │  │
│  └───────────────────────────────────────────────────────────────────────────┘  │
│                                                                                 │
│  ┌───────────────────────────────────────────────────────────────────────────┐  │
│  │  Sessão PHP no disco: /var/lib/php/sess_a3f8c2...                        │  │
│  │  Conteúdo: [api_token] => "abc123"                                       │  │
│  │  ← O TOKEN VIVE AQUI. NUNCA VAI PRO NAVEGADOR.                           │  │
│  └───────────────────────────────────────────────────────────────────────────┘  │
└─────────────────────────────────────────────────────────────────────────────────┘
         │
         │  cURL (localhost:8000) — SÓ DENTRO DO SEU PC
         │  Header: Authorization: Bearer abc123
         │
         ▼
┌─────────────────────────────────────────────────────────────────────────────────┐
│  LARAVEL (porta 8000, 127.0.0.1) — INACESSÍVEL PELA REDE                       │
│                                                                                 │
│  • API PURA (só JSON)                                                           │
│  • Sanctum valida o Bearer token                                               │
│  • Não serve HTML, não tem Blade, não tem sessão                               │
│  • Não sabe que existe front-end PHP                                            │
└─────────────────────────────────────────────────────────────────────────────────┘  
```

# Responsabilidade de Cada Arquivo

```bash
frontApiStudios/
│
├── route/
│   └── Router.php
│       │
│       │  RESPONSABILIDADE:
│       │  • Mapear ?rota=X para view/X.php
│       │  • Proteger rotas autenticadas (checar $_SESSION)
│       │  • Redirecionar URL vazia → home
│       │  • Tratar 404
│       │
│       │  CONCEITO: "Controller" do front-end.
│       │  Decide QUAL view renderizar e SE o usuário pode ver.
│       │  Não sabe de API, não sabe de Laravel.
│       │
│       │  DEPENDÊNCIAS: $_SESSION (já iniciada pelo api.php)
│       │
│
├── core/
│   │
│   ├── appSettings.php
│   │   │
│   │   │  RESPONSABILIDADE:
│   │   │  • Definir constantes globais (BASE_PATH_*)
│   │   │  • Orquestrar os imports (api.php + Router.php)
│   │   │
│   │   │  CONCEITO: "Bootstrap" / "Config".
│   │   │  É o arquivo que prepara o ambiente antes de qualquer
│   │   │  lógica rodar. Não tem lógica própria — só configura.
│   │   │
│   │   │  DEPENDÊNCIAS: nenhuma (é o primeiro a rodar)
│   │   │
│   │
│   └── api.php
│       │
│       │  RESPONSABILIDADE:
│       │  • Iniciar sessão (session_start)
│       │  • Guard: separar request de página vs request de API
│       │  • Login: cURL POST → Laravel → salvar token em $_SESSION
│       │  • Logout: destruir token da sessão
│       │  • Proxy genérico: injetar Bearer → cURL → devolver JSON
│       │
│       │  CONCEITO: "BFF" (Backend For Frontend) / "Proxy".
│       │  É a ÚNICA ponte entre o navegador e o Laravel.
│       │  O navegador nunca fala com o Laravel diretamente.
│       │  O token nasce aqui (via cURL) e morre aqui (via unset).
│       │
│       │  DEPENDÊNCIAS: $_SESSION, cURL, Laravel na porta 8000
│       │
│
├── view/
│   ├── home.php         → pública
│   ├── login.php        → pública
│   ├── dashboard.php    → protegida (AUTH_REQUIRED)
│   └── 404.php
│   │
│   │  RESPONSABILIDADE:
│   │  • HTML + CSS + JS da tela
│   │  • Pode LER $_SESSION (ex: mostrar nome do usuário logado)
│   │  • NUNCA escreve em $_SESSION (só o api.php faz isso)
│   │
│   │  CONCEITO: "Template" / "View".
│   │  Apresentação pura. Não tem lógica de negócio.
│   │
│
└── public/              ← DocumentRoot (ÚNICO acessível pelo Apache)
    │
    ├── index.php
    │   │
    │   │  RESPONSABILIDADE:
    │   │  • Ponto de entrada ÚNICO (Front Controller)
    │   │  • Importar appSettings.php
    │   │  • Extrair $uri de $_GET['rota']
    │   │  • Instanciar Router e chamar redirect()
    │   │
    │   │  CONCEITO: "Front Controller" (mesmo padrão do Laravel,
    │   │  Symfony, etc.). Todo request passa por aqui.
    │   │
    │
    └── assets/
        ├── css/
        ├── js/
        └── img/   
```

# CONCEITO ARQUITETURAL

```bash
┌─────────────────────────────────────────────────────────────────────┐
│  PADRÃO: BFF (Backend For Frontend) + Front Controller              │
└─────────────────────────────────────────────────────────────────────┘

  Front Controller (index.php)
    │
    │  "Todo request entra por aqui. Eu decido o que fazer."
    │
    ├── BFF / Proxy (api.php)
    │     │
    │     │  "Eu sou a ponte. O browser fala comigo,
    │     │   eu falo com o backend. O token fica comigo."
    │     │
    │     └──→ Laravel (API pura, porta 8000, 127.0.0.1)
    │
    └── Router (Router.php)
          │
          │  "Eu decido qual view renderizar
          │   e se o usuário tem permissão."
          │
          └──→ view/*.php (HTML)   
```

## Por que BFF e não o browser falar direto com o Laravel?

Aspecto	Browser → Laravel direto	Browser → PHP Proxy → Laravel
Token visível no DevTools?	Sim (localStorage/cookie)	Não (fica em $_SESSION)
XSS rouba token?	Sim	Não
CORS necessário?	Sim (origem diferente)	Não (mesmo domínio)
Laravel exposto na rede?	Sim (precisa ser acessível)	Não (só 127.0.0.1)
Front e back separados?	Sim	Sim (separação física)

## O que é o "Guard" no api.php

```php
if (!isset($_GET['endpoint'])) {
    return;
}   
```

Conceitualmente é um middleware de roteamento. Ele pergunta:

"Esse request é do JS chamando a API (?endpoint=...) ou é o usuário abrindo a página (?rota=...)? Se for página, eu não faço nada e deixo o Router trabalhar."

É a mesma lógica de um if ($request->is('api/*')) no Laravel, só que feito à mão.

## O que é a Sessão PHP neste contexto

```bash
Navegador                    Servidor PHP
─────────                    ────────────
Cookie: PHPSESSID=abc  ───→  Carrega sess_abc do disco
                              $_SESSION = ['api_token' => 'xyz']

                              (processa request)

                              Salva sess_abc no disco
                              ←─── Resposta HTTP   
```

O navegador só sabe o ID (PHPSESSID=abc). O conteúdo (o token) só existe no servidor. É como um guarda-chuva: você tem o número do gancho, mas a chave está no armário do gerente.

## Fluxo de autenticação (passo a passo)

1. Usuário abre ?rota=login
   → api.php: guard → return (sem endpoint)
   → Router: 'login' é pública → renderiza view/login.php

2. Usuário preenche e clica "Entrar"
   → login.js: fetch('?endpoint=login', POST, JSON)

3. Apache recebe ?endpoint=login
   → api.php: guard → PASSA (tem endpoint)
   → cURL POST → Laravel /api/login
   → Laravel: valida credenciais → retorna { token: "xyz" }
   → api.php: $_SESSION['api_token'] = "xyz"
   → api.php: echo '{"success":true}' → exit

4. login.js recebe { success: true }
   → window.location = '?rota=dashboard'

5. Usuário abre ?rota=dashboard
   → api.php: guard → return (sem endpoint)
   → Router: 'dashboard' é AUTH_REQUIRED
   → Router: $_SESSION['api_token'] existe? SIM
   → Router: renderiza view/dashboard.php

6. dashboard.js: fetch('?endpoint=agendamentos', GET)
   → api.php: guard → PASSA
   → api.php: $_SESSION['api_token'] existe? SIM
   → cURL GET → Laravel /api/agendamentos (Bearer xyz)
   → Laravel: valida token → retorna JSON
   → api.php: echo JSON → exit

7. Usuário clica "Sair"
   → fetch('?endpoint=logout')
   → api.php: unset($_SESSION['api_token'])
   → window.location = '?rota=login'   

## Diagrama de Dependências (quem importa quem)

```bash
index.php
  │
  └──→ appSettings.php
         │
         ├──→ api.php          (executa: session_start + guard + proxy)
         │
         └──→ Router.php       (define classe, sem efeito colateral)

index.php (continua)
  │
  └──→ new Router($uri)
       └──→ $router->redirect()
              └──→ view/{rota}.php  (HTML)   
```

Regra: dependências apontam para baixo. view/ não importa core/. core/ não importa view/. index.php é o único que orquestra.