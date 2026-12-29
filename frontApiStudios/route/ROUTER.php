<?php

/**
 * Classe com a principal função de rotear as views do nosso sitemas
 */
class Router{   

    // readonly: instância, atributos que sao setado uma vez no construtor
    private readonly string $baseUrl;
    private readonly string $url;
    private readonly string $absoluteRelativePath;

    public function __construct(string $uri)
    {   
        # $_SERVER['SCRIPT_NAME'] == é o caminho do script em execução, a partir da raiz do documento (o que o navegador viu na URL), não o caminho físico no disco.
        $this->baseUrl = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
        $this->url = $uri;
        $this->absoluteRelativePath = dirname(__DIR__).DIRECTORY_SEPARATOR."view";
    }


    public function redirect():void{

        # se a url for vazia, vamos redirecionar para home automaticamente para página HOME.php
        if (empty($this->url)){

            $redirectHome = $this->baseUrl . '/home';

            header(
                "Location: $redirectHome",
                true,
                301 # move permanentemente...
            );

            exit; 
        }

        # Agora vamos obter da URL a pagina  solicitada (recurso sendo acessado) 
        # e procurar se ela existe no sistema de arquivos interno fora do public para 
        # redenrizar...s

        foreach (scandir($this->absoluteRelativePath) as $file) {

            if ($file === '.' || $file === '..') {
                continue;
            }

            if ( strtolower($file) === strtolower($this->url) . '.php'
            ) {
                require_once $this->absoluteRelativePath . DIRECTORY_SEPARATOR. $file;
                return;
            }
    
        }

        # se nao encontrarmos nada... vamos inficar como recurso nao encontrado!
        http_response_code(404);

        # criar no futuro uma tela de recurso nao encontrado!
        # echo "Recurso não encontrado 404";

        require_once $this->absoluteRelativePath . DIRECTORY_SEPARATOR. '404.php';
        exit;

    }

}

?>