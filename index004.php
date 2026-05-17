<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercicio n°4</title>
</head>
<body>
    <main class="container mt-5 text-center">
        <h1 class="display-3"> POO - FUNCIONÁRIO </h1>
        <hr>
       <?php
        require_once "Funcionario.php";

        $funcionario1 = new Funcionario();
        $funcionario2 = new Funcionario();

        $funcionario1 -> nome = "Viviane Filho";
        $funcionario1 -> cargo = "Contadora";
        $funcionario1 -> salario = 5525.40;

        $funcionario2 -> nome = "Nelson Aguiar";
        $funcionario2 -> cargo = "Gerente";
        $funcionario2 -> salario = 7000.00;
        
        echo "{$funcionario1->Exibir()}\n";
        echo "{$funcionario2->Exibir()}";
       ?>     
    </main>
</body>
</html>