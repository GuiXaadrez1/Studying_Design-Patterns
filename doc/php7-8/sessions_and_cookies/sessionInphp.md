# Introdução

Vamos ver sobre sessions e como funciona na linguagem de programação PHP

## O que é uma Session?

As variáveis ​​de sessão armazenam informações sobre um único usuário e estão disponíveis em todas as páginas de um aplicativo. 

Quando você usa um aplicativo, você o abre, faz algumas alterações e depois o fecha Isso é muito parecido com uma sessão. 

O computador sabe quem você é. Ele sabe quando você inicia o aplicativo e quando o fecha. Mas na internet existe um problema: o servidor web não sabe quem você é ou o que você faz, porque o endereço HTTP não mantém estado. 

As variáveis ​​de sessão resolvem esse problema armazenando informações do usuário para serem usadas em várias páginas (por exemplo, logins de usuário, carrinhos de compras, etc.). Por padrão, as variáveis ​​de sessão permanecem ativas até que o usuário feche o navegador.

## Como Funciona? Como o PHP sabe que sou eu?

quando um usuário visita uma página que chama a função `session_start()`, o PHP verifica se existe um ID de sessão no navegador do usuário. 

Se nenhum ID de sessão for encontrado, o PHP gera um ID único e aleatório. Esse ID (armazenado em um cookie chamado `PHPSESSID`) é a única informação armazenada no lado do cliente. 

Os dados da sessão são armazenados com segurança no servidor, geralmente em um arquivo temporário. 

No próximo carregamento da página, o servidor obtém o ID da sessão do cookie e o utiliza para carregar os dados da sessão na superglobal `$_SESSION` do PHP. 

Os dados da sessão ficam então disponíveis para o script atual em todos os escopos.

**obs1.:** variáveis  Superglobais -> são variáveis nativas do PHP disponíveis em todos os escopos da aplicação, sem necessidade de declarar global.

## Gráfico ACSII

```bash
+======================================================================+
|                  PHP: SESSÕES E SUPERGLOBAIS                          |
|                    Cookies vs Sessions                                |
+======================================================================+

┌─────────────────────────────────────────────────────────────────────┐
│  O QUE É UMA SESSION?                                               │
├─────────────────────────────────────────────────────────────────────┤
│ • Armazena informações do usuário disponíveis em todas as páginas  │
│ • Resolve o problema de HTTP sem estado                            │
│ • Dados ficam no SERVIDOR (arquivos temporários)                   │
│ • Por padrão, permanece ativa até fechar o navegador               │
└─────────────────────────────────────────────────────────────────────┘
Fluxo de Funcionamento
USUÁRIO                    SERVIDOR
   │                          │
   │  1. Acessa página        │
   ├─────────────────────────>│
   │                          │  2. session_start() verifica
   │                          │     se existe ID de sessão
   │                          │
   │  3. Se NÃO existe:       │
   │     PHP gera ID único    │
   │<─────────────────────────┤
   │                          │
   │  4. Cookie PHPSESSID     │
   │     é enviado ao cliente │
   │<─────────────────────────┤
   │                          │
   │  5. Dados da sessão      │
   │     salvos no servidor   │
   │                          │
   │  6. Próximas páginas:    │
   ├─────────────────────────>│
   │  Cookie PHPSESSID        │
   ├─────────────────────────>│
   │                          │  7. Carrega dados em $_SESSION
   │                          │
DIFERENÇA: Cookies vs Sessions
┌──────────────────────────┬──────────────────────────────────────────┐
│        COOKIES           │           SESSIONS                       │
├──────────────────────────┼──────────────────────────────────────────┤
│ Armazenados no           │ Armazenados no SERVIDOR                  │
│ NAVEGADOR (cliente)      │ (ID no cookie, dados no servidor)       │
├──────────────────────────┼──────────────────────────────────────────┤
│ Menor segurança          │ Maior segurança                          │
│ (dados visíveis)         │ (só o ID fica no cliente)               │
├──────────────────────────┼──────────────────────────────────────────┤
│ Limite ~4KB por cookie   │ Limite muito maior (limitado pelo        │
│                          │ servidor/disco)                          │
├──────────────────────────┼──────────────────────────────────────────┤
│ Expiração por data       │ Expira quando fecha o navegador          │
│ configurada              │ (padrão) ou por timeout                  │
├──────────────────────────┼──────────────────────────────────────────┤
│ Enviados a cada          │ Só o ID (PHPSESSID) é enviado            │
│ requisição automática    │ automaticamente                          │
├──────────────────────────┼──────────────────────────────────────────┤
│ Ex: preferências,        │ Ex: login, carrinho de compras,          │
│ rastreamento             │ estado da navegação                      │
└──────────────────────────┴──────────────────────────────────────────┘
VARIÁVEIS SUPERGLOBAIS
┌─────────────────────────────────────────────────────────────┐
│ DEFINIÇÃO: Variáveis nativas do PHP, disponíveis em TODOS  │
│ os escopos, sem declarar global. Introduzidas no PHP 4.1.0 │
├─────────────────────────────────────────────────────────────┤
│                                                             │
│  As 9 superglobais:                                         │
│                                                             │
│  $_GET       $_POST      $_COOKIE     $_FILES              │
│  $_SERVER    $_SESSION   $_ENV        $_REQUEST            │
│  $_GLOBALS                                                 │
│                                                             │
│  Não podem ser definidas pelo desenvolvedor                 │
│  Comportamento afetado por: variables_order,               │
│  register_globals                                           │
└─────────────────────────────────────────────────────────────┘
SUPERGLOBAIS vs GLOBAIS
┌────────────────────┬────────────────────────────────────────────┐
│  SUPERGLOBAIS      │  GLOBAIS                                   │
├────────────────────┼────────────────────────────────────────────┤
│ Nativas do PHP     │ Comuns, definidas no escopo global         │
│ Disponíveis em     │ Precisam de 'global $x' para acesso       │
│ todos os escopos   │ em funções                                 │
├────────────────────┼────────────────────────────────────────────┤
│ Ex: $_SESSION,     │ Ex: $handle_log, $factor                   │
│ $_SERVER           │                                            │
├────────────────────┼────────────────────────────────────────────┤
│ Não sofrem com     │ Funcionam com variáveis variáveis          │
│ variáveis variáveis│ (dentro da função, com 'global')           │
│ em escopos locais  │                                            │
└────────────────────┴────────────────────────────────────────────┘
Quando Usar Cada Uma?
┌─────────────────────────────────────────────────────────────────┐
│ SUPERGLOBAIS → Use quando precisar de valores nativos do PHP    │
│                ($_SESSION, $_SERVER, $_GET, etc.)               │
├─────────────────────────────────────────────────────────────────┤
│ GLOBAIS → Use quando uma função precisar de valores externos    │
│           que não fazem sentido passar como parâmetro           │
│           Ex: $handle_log para uma função add()                 │
├─────────────────────────────────────────────────────────────────┤
│ EVITAR → Múltiplas funções acessando a mesma global             │
│          (difícil de rastrear e testar)                         │
└─────────────────────────────────────────────────────────────────┘
Relação entre Session e Cookie
┌────────────────────────────────────────────────────────────────────┐
│  session_start()                                                   │
│         │                                                          │
│         ├─→ Verifica cookie PHPSESSID no navegador                │
│         │                                                          │
│         ├─→ Se NÃO existe:                                         │
│         │    ├─ Gera ID único aleatório                            │
│         │    ├─ Salva dados em arquivo no SERVIDOR                 │
│         │    └─ Envia cookie PHPSESSID ao cliente                  │
│         │                                                          │
│         ├─→ Se EXISTE:                                             │
│         │    ├─ Lê cookie PHPSESSID                                │
│         │    ├─ Carrega dados do arquivo no servidor               │
│         │    └─ Popula $_SESSION em todos os escopos               │
│         │                                                          │
│         └─→ Dados disponíveis via $_SESSION['usuario']            │
└────────────────────────────────────────────────────────────────────┘
```

## EXEMPLO DE CRIAÇÃO DE SESSIONS
```php
<?php

/* 
    metodo nativo do php que configura o session contendo os seguintes parametros:
    function session_set_cookie_params(
        int $lifetime_or_options, # tempo em segundos o tempo de vida util da session...
        ?string $path = null,
        ?string $domain = null,
        ?bool $secure = null,
        ?bool $httponly = null # tem que configurar ativando true para proteger o id da session
        ): bool
*/
session_set_cookie_params(
    lifetime_or_options:1.440,
    httponly:true 
);

# --- METODO NATIVO EXCELENTE PARA COLOCAR QUANDO O USUARIO JA ESTA LOGADO, ELE GERA UMA NOVA SESSION... CRIANDO UM NOVO ID ORIGINAL.
session_regenerate_id();

# --- SEMPRE QUE FOR TRABALHAR COM SESSION COM PHP - COLOQUE NO INICIO DOS ARQUIVOS... 
    # GERALMENTE CRIAMOS UM ARQUIVO DE CONFIGURAÇÃO GLOBAL PARA ISSO


# inicia uma session no nosso servidor php
session_start(
    delete_old_session:true # deleta a session antiga
);

# na variável especial super global ("que é um array assossiativo")
    # definimos um chave/index_nomeado onde vai ser outro array assossiativo
    # com um conjunto de dados com suas chaves e valores... praticamente uma collection.

$_SESSION['data_user'] = [
    "user_name"=>"Guilherme Henrique",
    "token_access"=>"kudaiwn2t471152fe1y38he287r16"
];


# --- VALIDANDO SE OS DADOS EXISTEM DENTRO DA CHAVE data_user
    # isset() e uma funcao que valida se existe dados na chave data_user
if(isset($_SESSION['data_user'])){

    // se existir vamos exibir na tela os dados dentro do data_user
    var_dump($_SESSION['data_user']);
}


# --- OBERVAÇÃO 1:

    # --- TRABALHAR COM SESSION E TRABALHAR COM ARQUIVOS TEMPORARIOS

    # --- ESSES ARQUIVO TEMPORARIOS VAO CRIAR A CHAVE DE ACESSO QUE FICA SALVO NOS COOKIES DO BROWSER/NAVEGADOR DO USUARIO

    # --- E JUSTAMENTE O VALOR QUE ESTA NESTE ARQUIVO QUE FAZ QUE OS DADOS PERSISTIDOS NO SERVIDOR CONHECAM O USUARIO QUE ESTA ACESSANDO A APLICACAO... NESTE CASO, O USUARIO E O BROWSER/NAVEGADOR DO USUARIO FINAL.


# --- OBERVAÇÃO 2:

    # --- QUANDO O USUARIO FINAL FECHA O NAVEGADOR... NAO E POSSIVEL RESGATAR INFORMACOES DO COOKIE QUE ESTAVA SALVO NAQUELE NAVEGADOR... 

    # NESTE CASO O ARQUIVO TEMPORARIO FICA INUTIL E O COLETOR DE LIXO REMOVE O ARQUIVO TEMPORARIO

    # AI O USUARIO TEM QUE LOGAR NOVAMENTE EM OUTRO NAVEGADOR INSTANCIADO PARA CONTINUAR
    # REALIZANDO O PROCESSAMENTO NA APLICACAO


# --- REMOVENDO TODAS AS VARIÁVEIS/CHAVES DA SESSION
session_unset();

# --- DESTRUINDO MANUALMENTE VIA SCRIPT A SESSION
session_destroy();

?>
```

## REFERENCIA DE CONTEUDO

https://www.youtube.com/watch?v=Glg3yea9DWI