<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>desafio PHP</title>
</head>
<body>
    <?php 
    
    $num = $_GET["num"] ?? 0;

    $v1 = $_GET["v1"] ?? '';
    $p1 = $_GET["p1"] ?? '';
    $v2 = $_GET["v2"] ?? '';
    $p2 = $_GET["p2"] ?? '';
    
    ?>
    <main>
        <form action="<?= $_SERVER["PHP_SELF"]?>" method="get">
        <label for="v1">1 valor</label>
        <input type="number" name="v1" id="v1" required value="<?= $v1 ?>">
        <label for="p1">1 peso</label>
        <input type="number" name="p1" id="p1" min="1" required value="<?= $p1 ?>">
        <label for="v2">2 valor</label>
        <input type="number" name="v2" id="v2" required value="<?= $v2 ?>">
        <label for="p2">2 peso</label>
        <input type="number" name="p2" id="p2" min="1" required value="<?= $p2 ?>">
        <input type="submit" value="calcular medias">
        </form>

    </main>
    <section>
        <h2>calculo das medias</h2>
        <h2>analisando os valores <?= $v1 ?> e <?= $v2 ?></h2>
        <?php
        $ma = ($v1 + $v2) / 2;
        $mp = ($v1 * $p1 + $v2 * $p2) / ($p1 + $p2);
        ?>
        <ul>
            <li>a media aritmetica entre <?= $v1 ?> e <?= $v2 ?> é <strong><?= number_format($ma, 2, ",", ".") ?></strong></li>
            <li>a media ponderada entre <?= $v1 ?> e <?= $v2 ?>,com pesos <?= $p1 ?> e <?= $p2 ?>  é <strong><?= number_format($mp, 2, ",", ".") ?></strong> </li>
        </ul>
    </section>
</body>
</html>