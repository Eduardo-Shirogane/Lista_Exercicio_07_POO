<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <title>Exercicio n°2</title>
</head>
<body>
    <main class="container mt-5 text-center">
        <h1 class="display-3"> POO - ALUNOS</h1>
        <hr>

        <?php
          require_once "Aluno.php";
          $aluno1 = new Aluno();
          $aluno2 = new Aluno();

          $aluno1 -> nome = "Kyoko Kirigiri";
          $aluno1 -> matricula = "0000001";
          $aluno1 -> nota1 = 9.0;
          $aluno1 -> nota2 = 8.0;

          $aluno2 -> nome = "Makoto Naegi";
          $aluno2 -> matricula = "0000015";
          $aluno2 -> nota1 = 7.5;
          $aluno2 -> nota2 = 5.4;

          echo '<h3>' . $aluno1->Imprimir() . '</h3>' . '<br>';
          echo '<h3>' . $aluno2->Imprimir() . '</h3>' . '<br>';
        ?>
      
    </main>
</body>
</html>