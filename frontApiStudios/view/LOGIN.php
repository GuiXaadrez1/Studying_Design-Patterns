<?php
    // Tela de login html e css
?>

<!DOCTYPE html>
<html>

    <head>
        
        <!--- META CONFIGURAÇÕES DO ARQUIVO HTML --->

        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        
        <!--- CONFIGURA PAGINA PARA OBTER OS ICONS --->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
        
        <link rel="stylesheet" href=<?=BASE_PATH_CSS."/login.css"?>>
        
        <!--- CONFIGURAÇÕES DA ABA --->
        <title>Login Bella Agenda</title>

    </head>
    <body>  
        
        <!--- DIV PRINCIPAL --->
        <main class="container">
            <!--- FORMULARIO DENTRO DA DIV -->
            <form>
                <h1>Login Bella Agenda</h1>
                <div class="input-box">
                    <i class="fa-regular fa-user"></i>
                    <input placeholder="user@gstack.com.br" type="email">
                </div>
                <div class="input-box">
                    <i class="fa-solid fa-key"></i>
                    <input placeholder="Digite sua Senha..." type="password">
                </div>
                
                <label><strong>OBS:</strong> Se esqueceu sua senha entre em contato com o administrador</label>
                <button type="submit">Entrar</button>
            
            </form>
        </main>
    </body>

</html>