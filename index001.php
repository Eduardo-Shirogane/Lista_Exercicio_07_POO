<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <title>Exercicio n°1</title>
</head>
<body>
    <main class="container mt-5 text-center">
        <h1 class="display-3 text-center"> POO - LIVRO</h1>
        <hr>

        <?php
        require_once "Livro.php";
        $l1 = new Livro();
        $l2 = new Livro();

        $l1 -> titulo = "Senhora";
        $l1 -> autor = "José de Alencar";
        $l1 -> numPagina = 292;
        $l1 -> preco = 17.90;

        $l2 -> titulo = "Amor de perdição";
        $l2 -> autor = "Camillo Castello Branco";
        $l2 -> numPagina = 128;
        $l2 -> preco = 35.25;

        /*
        echo "<p> {$l1->titulo} de {$l1->autor} | {$l1->numPagina} páginas | R$ {$l1->preco} </p>";
        echo "<p> {$l2->titulo} de {$l2->autor} | {$l2->numPagina} páginas | R$ {$l2->preco} </p>";
        */

        echo '<h3>' . $l1->imprimir() . '</h3>';
        echo '<h3>' . $l2->imprimir() . '</h3>';

        ?>
    </main>
</body>
</html>