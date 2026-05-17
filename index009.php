<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercicio n°9</title>
</head>
<body>
    <main class="container mt-5 text-center">
        <h1 class="display-3"> POO - AGENDA </h1>
        <hr>

        <?php
        require_once "Agenda.php";

        $contato1 = new Agenda();
        $contato2 = new Agenda();
        $contato3 = new Agenda();
        $contato4 = new Agenda();
        $contato5 = new Agenda();

        $contato1 -> nomeContato = "Francisco Mendes Duarte";
        $contato1 -> telefone = "(87) 98231-8704";
        $contato1 -> email = "francisco.duarte573@hotmail.com";
        $contato1 -> favorito = false;

        $contato2 -> nomeContato = "Dr. Lorenzo Macedo";
        $contato2 -> telefone = "(83) 98925-4501";
        $contato2 -> email = "dr..macedo692@gmail.com";
        $contato2 -> favorito = true;

        $contato3 -> nomeContato = "Antonio Duarte Souza";
        $contato3 -> telefone = "(37) 95843-7102";
        $contato3 -> email = "antonio.souza267@uol.com.br";
        $contato3 -> favorito = false;

        $contato4 -> nomeContato = "Eduarda Carvalho";
        $contato4 -> telefone = "(61) 97977-4203";
        $contato4 -> email = "eduarda.carvalho45@gmail.com";
        $contato4 -> favorito = true;

        $contato5 -> nomeContato = "Pedro Vieira Miranda";
        $contato5 -> telefone = "(63) 92595-0002";
        $contato5 -> email = "pedro.miranda362@yahoo.com.br";
        $contato5 -> favorito = false;

        echo '<h3>' . "$contato1->exibirContato()" . '</h3>' . '<br>';
        echo '<h3>' . "$contato2->exibirContato()" . '</h3>' . '<br>';
        echo '<h3>' . "$contato3->exibirContato()" . '</h3>' . '<br>';
        echo '<h3>' . "$contato4->exibirContato()" . '</h3>' . '<br>';
        echo '<h3>' . "$contato5->exibirContato()" . '</h3>' . '<br>';
        ?>
    </main>
</body>
</html>