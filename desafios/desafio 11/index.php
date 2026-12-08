<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>desafio PHP</title>
</head>
<body>
    <main>
        <?php 
        
        ?>
        <h1>
            reajustador de preços
        </h1>
        <form action="<?= $_SERVER ["PHP_SELF"] ?>" method="get">
            <label for="preco">preço do produto(R$)</label>
            <input type="number" name="preco" id="preco" required step="0,01" min="0,10" placeholder="Digite o preço do produto" value="<?= $preco?>">

            <label for="reaj">qual será o percentual ajuste?(<strong><span id="p">?</span></strong>)</label>

            <input type="range" name="reaj" id="reaj" min="0" max="100" step="1" value="50" oninput="atualizarValor()">

            <input type="submit" value="reajustar">
    </main>
    <section>
        <h2>resultado do reajuste</h2>

        <?php 
            $preco = $_GET["preco"] ?? 0;
            $reaj = $_GET["reaj"] ?? 50;

            $resultado = $preco + ($preco * ($reaj / 100));
            echo "<p>o preço do produto é <strong>R$ " . number_format($preco, 2, ",", ".") . "</strong> e o percentual de reajuste é <strong>$reaj%</strong>, então o novo preço do produto será <i>R$ " . number_format($resultado, 2, ",", ".") . "</i></p>";
        ?>
    </section>

    <script>
        atualizarValor();

        function atualizarValor() {
            const rangeInput = document.getElementById("reaj");
            const pElement = document.getElementById("p");
            pElement.textContent = rangeInput.value + "%";
        }

    </script>
</body>
</html>