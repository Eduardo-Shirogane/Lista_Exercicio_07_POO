<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercicio n°7</title>
</head>
<body>
    <main class="container mt-5 text-center">
        <h1 class="display-3"> POO - TEMPERATURA </h1>
        <hr>

        <?php
        require_once "Temperatura.php";

        $temperatura1 = new Temperatura();
        $temperatura2 = new Temperatura();
        $temperatura3 = new Temperatura();

        $temperatura1 -> id = 1;
        $temperatura1 -> celsius = 0.00;

        $temperatura2 -> id = 2;
        $temperatura2 -> celsius = 100.00;

        $temperatura3 -> id = 3;
        $temperatura3 -> celsius = -40.00;

        echo '<h3>' . "{$temperatura1->Imprimir()} . '</h3>' . '<br>'";
        echo '<h3>' . "{$temperatura2->Imprimir()} . '</h3>' . '<br>'";
        echo '<h3>' . "{$temperatura3->Imprimir()} . '</h3>' . '<br>'";
        ?>
        
    </main>
</body>
</html>