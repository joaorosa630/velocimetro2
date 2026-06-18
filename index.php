<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP + HTML + JS</title>
</head>
<body>

    <!-- Parte HTML -->
    <h1><?php echo "Mensagem vinda do PHP!"; ?></h1>
    <button id="meuBotao">Clique em mim</button>

    <!-- Conexão com JavaScript -->
    <script>
        document.getElementById("meuBotao").addEventListener("click", function() {
            alert("Você clicou no botão usando JavaScript!");
        });
    </script>
    
</body>
</html>