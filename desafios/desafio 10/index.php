<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>desafio PHP</title>
</head>
<body>
    <header>
        <h1>maquina do tempo</h1>
    </header>
    <?php 
        $anoNascimento = $_GET["numero"];
        $anodesejado = $_GET["numero2"];

        $anoatual = date("Y");
    ?>
    <main>
        <form action="<?= $_SERVER["PHP_SELF"] ?>" method="get">
            <label for="numero">quando voce nasceu?</label>
            <input type="number" name="numero" id="numero" required min="1906" max="2026" placeholder="Digite o ano do seu nascimento" value="1906">
            <label for="numero2">quer saber sua idade em que ano?</label>
            <input type="number" name="numero2" id="numero2" required min="1906" placeholder="Digite o ano que deseja saber sua idade" value="<?= $anoatual ?>">
            <button type="submit">qual seria minha idade?</button>
    </main>
    <section>
        <h2>resultado</h2>
        <?php
        
        $resultado = $anodesejado - $anoNascimento;
        echo "<p>seu ano de nascimento é <strong>$anoNascimento</strong> e voce quer saber sua idade em <strong>$anodesejado</strong>, então voce terá <i>$resultado</i> anos</p>";
        ?>
    </section>
</body>
</html>