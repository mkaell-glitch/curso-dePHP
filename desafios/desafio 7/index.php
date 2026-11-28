<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>desafio PHP</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php
        $minimo =  1_621.00;
        $salario = $_GET['salario'] ?? $minimo;
    ?>
    <main>
        <h1>informe seu salario</h1>
        <form action="<?= $_SERVER['PHP_SELF'] ?>" method="get">
            <label for="salario">Salario:</label>
            <input type="text" name="salario" placeholder="Digite seu salario" value="<?= $salario ?>" step="0,01">
            <strong>
                <p>"considerando o salario minimo de R$<?= number_format($minimo , 2 , "," , ".") ?>"</p>
            </strong>
            <input type="submit" value="Enviar">
        </form>
        <section>
            <h2>Resultado</h2>
            <?php
            $calc = intdiv($salario , $minimo);
            $dif = $salario % $minimo;   
            

            echo "<p>quem ganha $salario, ganha $calc salarios minimos + R$". number_format($dif , 2 , "," , ".") ."</p>";
            ?>
        </section>
    </main>
</body>
</html>