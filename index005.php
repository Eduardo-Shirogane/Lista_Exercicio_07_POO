<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercicio n°5</title>
</head>
<body>
    <main class="container mt-5 text-center">
        <h1 class="display-3"> POO - VEÍCULOS </h1>
        <hr>
        <?php
        require_once "Veiculo.php";
        $carro = new Veiculo();

        $carro-> marca = "Toyota";
        $carro-> modelo = "Corolla";
        $carro-> ano = 2022;

        echo '<h3>' . "{$carro->acelerar(40)}" . '</h3>' . '<br>';
        echo '<h3>' . "{$carro->acelerar(40)}" . '</h3>' . '<br>';
        echo '<h3>' . "{$carro->frear(20)}" . '</h3>' . '<br>';
        echo '<h3>' . "{$carro->frear(100)}" . '</h3>' . '<br>';
        ?>
    </main>
</body>
</html>