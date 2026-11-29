<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>desafio de PHP</title>
</head>
<body>
    <?php
    $numero = $_GET['num'] ?? 0;
    ?>
    <main>
        <h1>informe um numero</h1>
        <form action="<?= $_SERVER['PHP_SELF'] ?>" method="get">
            <label for="num">numero</label>
            <input type="number" name="num" id="num" value="<?= $numero ?>">
            <input type="submit" value="enviar">
    </main>
    <section>
        <h2>resultado final</h2>
        <?php
        $rq = sqrt($numero);
        echo "<p><ul><li>o valor da raiz quadrada de $numero é <strong>" . number_format($rq, 3 , "," , ".") . "</strong></li></ul></p>";
        $rc = $numero ** (1/3);
        echo "<p><ul>
            <li>o valor da raiz cubica de $numero é <strong>" . number_format($rc, 3 , "," , ".") . "</strong></li>
        </ul></p>";
        ?>
    </section>
</body>
</html>