<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Home</title>
</head>

<body>
    <header>
        <h3>BlitCar®</h3>
        <h1>Bem vindo a pagina inicial!</h1>
    </header>

    <section>
        <?php
        $nome = $_GET["nome"] ?? "Sem nome";
        $sobrenome = $_GET["sobrenome"] ?? "Desconhecido";

        echo "<p>Olá <strong>$nome $sobrenome</strong>, este é o blitCar!</p>"
        ?>
    </section>
</body>

</html>