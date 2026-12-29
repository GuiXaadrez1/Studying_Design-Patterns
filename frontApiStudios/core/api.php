<?php

    /**
     * Aqui vamos criar um Proxy de Api...
     * Onde o javascript vai jogar os dados para ca
     * daqui vamos jogar para o Laravel... 
     */

    # --- INICIA UMA SESSION COM O SERVIDOR PHP

        /**
         * Session -> é um mecanismo de armazenar dados no servidor entre requisições
         *  de um mesmo usuário, usando um identificador único (Session ID) enviado pelo
         *  navegador via cookie.
         * 
         * Funcionamento: o PHP gera um ID exclusivo por visitante e carrega os dados
         *  na superglobal $_SESSION, que é um array associativo disponível em todas 
         *  as páginas do site enquanto a sessão estiver ativa.
         * 
         * Armazenamento: diferente dos cookies, os dados ficam no servidor 
         *  (disco ou memória), sendo mais seguros para informações sensíveis como 
         *  login.
         * 
         * Destruição: a sessão expira quando o usuário fecha o navegador ou por 
         * inatividade; pode ser encerrada com session_destroy().
         * 
         */
    
    session_start();

// Se não é chamada de API, para aqui e deixa o Router renderizar a view
    
// ─── GUARD ───
    // Sem ?endpoint= na URL → não é API → deixa o Router renderizar a view.
    if (!isset($_GET['endpoint'])) {
        return;
    }

    $endpoint = $_GET['endpoint'];
    $method   = $_SERVER['REQUEST_METHOD'];
    $laravel  = 'http://127.0.0.1:8000/api';


    // ─── LOGIN (público — não precisa de token) ───
    if ($endpoint === 'login') {

        $body = json_decode(file_get_contents('php://input'), true);

        $ch = curl_init("$laravel/login");
        curl_setopt_array($ch, [
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => json_encode($body),
            CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
            CURLOPT_RETURNTRANSFER => true,
        ]);
        $res = curl_exec($ch);
        curl_close($ch);

        $data = json_decode($res, true);

        if (isset($data['token'])) {
            // Token salvo no servidor. Navegador nunca vê.
            $_SESSION['api_token'] = $data['token'];
            http_response_code(200);
            echo json_encode(['success' => true]);
        } else {
            http_response_code(401);
            echo json_encode(['success' => false, 'error' => 'Credenciais inválidas']);
        }
        exit;
    }


    // ─── LOGOUT ───
    if ($endpoint === 'logout') {

        unset($_SESSION['api_token']);
        http_response_code(200);
        echo json_encode(['success' => true]);
        exit;
    }


    // ─── DEMAIS ENDPOINTS (autenticados) ───

    // Sem token → não autenticado
    if (!isset($_SESSION['api_token'])) {
        http_response_code(401);
        echo json_encode(['error' => 'Não autenticado']);
        exit;
    }

    $ch = curl_init("$laravel/$endpoint");
    curl_setopt_array($ch, [
        CURLOPT_CUSTOMREQUEST  => $method,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER     => [
            'Authorization: Bearer ' . $_SESSION['api_token'],
            'Content-Type: application/json',
            'Accept: application/json',
        ],
    ]);

    // POST / PUT / PATCH → repassa o body do JS
    if (in_array($method, ['POST', 'PUT', 'PATCH'])) {
        curl_setopt($ch, CURLOPT_POSTFIELDS, file_get_contents('php://input'));
    }

    $res  = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    http_response_code($code);
    header('Content-Type: application/json');
    echo $res;


?>