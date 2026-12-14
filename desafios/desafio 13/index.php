<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>desafio PHP</title>
    <style>
        img.nota {
            width: 150px;
            height: 75px;
            
        }
    </style>
</head>
<body>
    <main>
        <form action="<?= $_SERVER["PHP_SELF"] ?>" method="get">
            <h1>caixa eletronico</h1>
            <label for="valor">Digite o valor:(R$)<sup>*</sup></label>
            <input type="number" name="valor" id="valor" placeholder="Digite o valor" step="5"  value="<?= $_REQUEST['valor'] ?? 0 ?>">
            <input type="submit" value="Calcular" id="calcular">
            <p><strong>notas disponiveis: 5,10,50 e 100 R$</strong></p>
        </form>
    </main>
    <?php 
    $dinheiro = $_REQUEST['valor'] ?? 0;

    $resto = $dinheiro;
    //nota de 5 reais

    $nota5 = floor($resto / 5);
    $resto = $resto % 5;

    //nota de 10 reais

    $nota10 = floor($resto / 10);
    $resto = $resto % 10;

    //nota de 50 reais

    $nota50 = floor($resto / 50);
    $resto = $resto % 50;

    //nota de 100 reais

    $nota100 = floor($resto / 100);
    $resto = $resto % 100;

    ?>
    <section>
        <h2>saque de <?= number_format($dinheiro , 2 , "," , ".") ?> realizado em...</h2>
        <p>o caixa eletronico entrega aas seguintes notas</p>
        <ul>
            <li><img src="imagens/5-reais.jpg" alt="nota de 5 reais" class="nota"> <?= "$nota5" ?></li>
            <br>
            <li><img src="imagens/10-reais.jpg" alt="nota de 10 reais" class="nota"> <?= "$nota10" ?></li>
            <br>
            <li><img src="imagens/50-reais.jpg" alt="nota de 50 reais" class="nota"> <?= "$nota50" ?></li>
            <br>
            <li><img src="imagens/100-reais.jpg" alt="nota de 100 reais" class="nota"> <?= "$nota100" ?></li>
        </ul>
    </section>
</body>
</html>