<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercicio n°8</title>
</head>
<body>
    <main class="container mt-5 text-center">
        <h1 class="display-3"> POO - FILMES </h1>
        <hr>

        <?php
        require_once "Filme.php";

        $filme1 = new Filme();
        $filme2 = new Filme();
        $filme3 = new Filme();

        $filme1 -> titulo = "Interestelar";
        $filme1 -> genero = "Ficção Científica";
        $filme1 -> duracaoMinutos = 169;
        $filme1 -> notaAvaliacao = 9.5;

        $filme2 -> titulo = "O Poderoso Chefão";
        $filme2 -> genero = "Drama";
        $filme2 -> duracaoMinutos = 175;
        $filme2 -> notaAvaliacao = 9.2;

        $filme3 -> titulo = "Toy Story";
        $filme3 -> genero = "Animação";
        $filme3 -> duracaoMinutos = 141;
        $filme3 -> notaAvaliacao = 8.3;

        echo '<h3>' . "$filme1->Exibir()" . '</h3>' . '<br>';
        echo '<h3>' . "$filme2->Exibir()" . '</h3>' . '<br>';
        echo '<h3>' . "$filme3->Exibir()" . '</h3>' . '<br>';
        ?>

    </main>
    
</body>
</html>