<!DOCTYPE html>
<html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width,initial-scale=1.0">
        <title>Dados</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
        <h1>Pagina de Processamento</h1>
        <?php
        $nome=$_POST['nome_usuario'];
        $pass=$_POST['senha'];
        if(strlen($pass)<8){
            echo "Senha Invalida. Senha menor que 8 caracteres";
            echo '<a href="index.html" class="botao"> Voltar </a>';
        }
        else{
            echo "Senha Válida";
        }
        ?>
</body>
</html>

