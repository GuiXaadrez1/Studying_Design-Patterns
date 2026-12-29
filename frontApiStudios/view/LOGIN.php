<?php
    // Tela de login html e css
?>

<!DOCTYPE html>
<html lang="pt-br">

    <head>
        
        <!--- META CONFIGURAÇÕES DO ARQUIVO HTML --->

        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        
        <!--- CONFIGURA PAGINA PARA OBTER OS ICONS --->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
        
        <!--- OBTEM NOSSOS ARQUIVOS DE ESTILIZACAO --->
        <link rel="stylesheet" href=<?=BASE_PATH_CSS."/login.css"?>>

        <!--- CONFIGURAÇÕES DA ABA --->
        <title>Login Bella Agenda</title>

    </head>
    <body>  
        
        <!--- DIV PRINCIPAL --->
        <main class="container">

            <!--- FORMULARIO DENTRO DA DIV -->
            <form action='#' method="post">
                <h1>Login Bella Agenda</h1>

                <!--- Os dois inputs sao obrigatorios --->
                <div class="input-box">
                    <i class="fa-regular fa-user"></i>
                    <input placeholder="user@gstack.com.br" type="email" name="userEmail" require>
                </div>
                <div class="input-box">
                    <i class="fa-solid fa-key"></i>
                    <input placeholder="Digite sua Senha..." type="password" name="senha" require>
                </div>
                
                <!--- Label que vai informar ao usuario se a senha esta certa ou errada --->
                <label id="validateFields"></label>
                
                <!--- Label que vai aparecer junto com o de cima --->
                <label id="observation"><strong>OBS:</strong> Se esqueceu senha entre em contato com o administrador do sistema</label>
                
                <button type="submit" name="login">Entrar</button>
            
            </form>
        </main>

    <!--- Importando javascript --->
        <script src=<?=BASE_PATH_JS."/login.js"?>></script>
    </body>

</html>