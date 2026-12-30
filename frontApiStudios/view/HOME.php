<?php
# abaixo podemos colocar arquivos.html... Nunca se colocar arquivo.html acima do php
# depois podemos mesclar o php com o html
?>
<html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        
        <!--- CONFIGURA PAGINA PARA OBTER OS ICONS --->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
        
        <!--- OBTEM NOSSOS ARQUIVOS DE ESTILIZACAO --->
        <link rel="stylesheet" href=<?=BASE_PATH_CSS."/home.css"?>>

        <!--- CONFIGURAÇÕES DA ABA --->
        <title>Bella Agenda</title>
    <head>

    <body>

        <nav>
            <ul>
                <li><a href=<?="#"?>>Home</a></li>
                <li><a href=<?="#"?>>Agendas</a></li>
                <li><a href=<?="#"?>>Quem Somos</a></li>
            </ul>
        </nav>

        <!--- Vamos Definir os Elementos Principais --->
        <main>
            
            <!--- Primeira Session --->
            <section>
                <p><?="Hellow Word! Conteudo Principal"?></p>
            </section>

            <!--- Segunda Session --->
            <section>
                <p><?="Session Dois Aqui... Abaixo e enchecao de linguiça"?></p>
            </section>

            <!--- Exemplos Aleatorios --->
            <section>
                <h2>Java</h2>
                <article>
                    <h3>Curso de JavaServer Faces</h3>
                    <p>Neste curso você aprenderá a desenvolver aplicações com JSF.</p>
                </article>
                <article>
                    <h3>Curso de Spring</h3>
                    <p>Neste curso você aprenderá utilizar o framework Spring.</p>
                </article>
            </section>
            <section>
                <h2>PHP</h2>
                <article>
                    <h3>Curso básico de PHP</h3>
                    <p>Conheça a linguagem de programação PHP.</p>
                </article>
                <article>
                    <h3>Curso de PDO</h3>
                    <p>Aprenda a acessar bancos de dados com PHP Data Objects.</p>
                </article>
            </section>            
        </main>
        <!--- Footer da Pagina --->
        <footer>
            <p>Roda pe</p>
        </footer>
    
    </body>
</html>