<?php

    /**
     * Roteia as views do sistema.
     * Protege rotas autenticadas checando $_SESSION['api_token'].
     */
    class Router {

        private readonly string $baseUrl;
        private readonly string $url;
        private readonly string $viewsPath;

        // Rotas que exigem login
        private const AUTH_REQUIRED = [
            'dashboard'
        ];

        // Rotas públicas (qualquer pessoa acessa)
        private const PUBLIC_ROUTES = [
            'home', 'login'
        ];

        public function __construct(string $uri) {
            
            $this->baseUrl = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
            $this->url = $uri;
            $this->viewsPath = dirname(__DIR__) . '/view';
        }

        public function redirect(): void {

            // URL vazia → home
            if (empty($this->url)) {
                header("Location: {$this->baseUrl}/home", true, 301);
                exit;
            }

            $page = strtolower($this->url);

        # --- PROTEÇÃO DE ROTA ---
            
            // Rota protegida e sem token → manda pro login
            if (in_array($page, self::AUTH_REQUIRED)) {
                
                if (!isset($_SESSION['api_token'])) {
                    header("Location: {$this->baseUrl}/login", true, 302);
                    exit;
                }
            
            }

            // ─── RENDERIZAÇÃO ───
            $viewFile = $this->viewsPath . '/' . $page . '.php';

            if (file_exists($viewFile)) {
                require_once $viewFile;
                return;
            }

            // 404
            http_response_code(404);
            require_once $this->viewsPath . '/404.php';
            exit;
        }
}   