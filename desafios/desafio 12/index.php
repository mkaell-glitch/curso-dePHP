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
    $total_segundos = $_REQUEST["segundos"] ?? 0;
    
    ?>
    <main>
        <h1>maquina do tempo</h1>
        <form action = "<?= $_SERVER["PHP_SELF"] ?>" method = "get">
            <label>total de segundos?</label>
            <input type = "number" name = "segundos"  id="segundos" min = "0" step = "1" value = "<?= $total_segundos ?>">
            <input type = "submit" value = "calcular">

        </form>
    </main>
    <?php
    $sobra = $total_segundos;

    $total_semanas = (int)($total_segundos / 604_800);
    $sobra = $sobra % 604_800;
    $total_dias = (int)($total_segundos / 86_400);
    $sobra = $sobra % 86_400;
    $total_horas = (int)($total_segundos / 3_600);
    $sobra = $sobra % 3_600;
    $total_minutos = (int)($total_segundos / 60);
    $sobra = $sobra % 60;
    $total_segundos_restantes = $sobra;
    ?>
    <section>
        <h2>totalizando tudo</h2>
        <p>analisando o valor que voce digitou, <strong><?= number_format($total_segundos, 0 , "," , ".") ?> em segundos</strong> equivalem a um total de:</p>
        <ul>
            <li><?= $total_semanas ?> semanas</li>
            <li><?= $total_dias ?> dias</li>
            <li><?= $total_horas ?> horas</li>
            <li><?= $total_minutos ?> minutos</li>
            <li><?= $total_segundos_restantes ?> segundos</li>
        </ul>
    </section>
</body>
</html>