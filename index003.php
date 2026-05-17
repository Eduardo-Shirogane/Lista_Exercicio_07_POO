<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercicio n°3</title>
</head>
<body>
    <main class="container mt-5 text-center">
        <h1 class="display-3"> POO - RETÂNGULO</h1>
        <hr>

        <?php
        require_once "Retangulo.php";

        $retangulo1 = new Retangulo();
        $retangulo2 = new Retangulo();

        $retangulo1 -> id = 1;
        $retangulo1 -> altura = 5.0;
        $retangulo1 -> largura = 3.0;

        $retangulo2 -> id = 2;
        $retangulo2 -> altura = 10.0;
        $retangulo2 -> largura = 4.5;

        echo '<h3>' . $retangulo1->Imprimir() . '</h3>' . '<br>';
        echo '<h3>' . $retangulo2->Imprimir() . '</h3>' . '<br>';
        ?>
    </main>
</body>
</html>