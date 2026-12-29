<?php
/**
 * 
 * AUTH: Guilherme Henrique Almeida da Silva
 * OBJECTIVE: Criar script principal do nosso sistema
 *  Nesse script vamos obter da uri via query sstring do Apache
 *  a Rota que o usuario quer, caso esteja vazio vamos redirecionar 
 *  automaticamente para a páginas Home
 * 
 */

    # Obtendo configurações gerais da nossa aplicacao
    require_once dirname(__DIR__) . DIRECTORY_SEPARATOR . DIRECTORY_SEPARATOR . "core" . DIRECTORY_SEPARATOR . "appSettings.php";
    
    # obtendo uri via metodo get e obtendo string vazia caso a uri seja vazio
    $uri = $_GET['rota'] ?? '';

    # Agora vamos materializar o nosso Roteador para Escolher Automaticamente
    # a página que será renderizada... Respeitando o SPA - Single Application Page 
    
    $router = new Router($uri);
    $router->redirect();

?>