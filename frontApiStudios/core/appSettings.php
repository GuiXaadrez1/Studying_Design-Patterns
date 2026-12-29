<?php

    # --- IMPORTANDO NOSSO PROXY DE API
    require_once __DIR__ . '/api.php';

    # importando a classe que realiza o redirecionamento das nossas views
    require_once dirname(__DIR__) . DIRECTORY_SEPARATOR . DIRECTORY_SEPARATOR . "route" . DIRECTORY_SEPARATOR . "ROUTER.php";


    # OBTEM CAMINHO ABSOLUTO RELATIVO PARA OBTERMOS OS ESTILOS CSS, IMGS E JAVASCRIPT
    define("BASE_PATH_CSS",rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\').'/assets'.'/css');
    define("BASE_PATH_IMG",rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\').'/assets'.'/img');
    define("BASE_PATH_JS",rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\').'/assets'.'/js');

     
?>
