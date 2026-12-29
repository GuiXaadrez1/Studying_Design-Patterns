<?php
//
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="description" content="Página não encontrada. Erro 404.">
    <title>404</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: "Segoe UI", Arial, sans-serif;
            background: linear-gradient(135deg, #FF007F, #C71585);
            color: #fff;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 20px;
        }

        .codigo {
            font-size: clamp(80px, 20vw, 160px);
            font-weight: 700;
            line-height: 1;
            letter-spacing: 4px;
            text-shadow: 0 8px 24px rgba(0, 0, 0, .35);
        }

        .titulo {
            font-size: clamp(20px, 4vw, 32px);
            margin-top: 12px;
            font-weight: 600;
        }

        .texto {
            margin-top: 10px;
            font-size: 16px;
            opacity: .9;
            max-width: 420px;
        }

        .botao {
            display: inline-block;
            margin-top: 28px;
            padding: 14px 32px;
            background: #fff;
            color: #FF007F;
            text-decoration: none;
            font-weight: 600;
            border-radius: 50px;
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .botao:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, .3);
        }
    </style>
</head>

<body>
    <main class="container">
        <h1 class="codigo">404</h1>
        <p class="titulo">Página não encontrada</p>
        <p class="texto">A página que você procura não existe ou foi movida.</p>
        <a href="/frontApiStudios" class="botao">Voltar para o início</a>
    </main>
</body>

</html>