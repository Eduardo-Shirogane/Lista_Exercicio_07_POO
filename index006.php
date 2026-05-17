<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercicio n°6</title>
</head>
<body>
    <main class="container mt-5 text-center">
        <h1 class="display-3"> POO - CIRCULO </h1>
        <hr>

        <?php
        require_once "Circulo.php";

        $circulo1 = new Circulo();
        $circulo2 = new Circulo();

        $circulo1 -> id = 1;
        $circulo1 -> raio = 5.0;

        $circulo2 -> id = 2;
        $circulo2 -> raio = 3.0;

        echo '<h3>' . "{$circulo1->Imprimir()}" . '<h3>' . '<br>';
        echo '<h3>' . "{$circulo2->Imprimir()}" . '<h3>' . '<br>';

        ?>
    </main>
</body>
</html>