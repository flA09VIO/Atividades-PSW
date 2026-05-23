<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method="post";
        <br><label id="dia" for="dia">Digite o dia referente ao dia da semana: (1- Domingo , 2- Segunda, etc.)</label><br><br>
        <input type="number" name="dia">
        <button type="submit">Enviar</button><br><br>
    </form>
    <?php
/*1. Com as instrução SWITCH, faça um Programa que leia um número e exiba o dia
correspondente da semana. (1- Domingo , 2- Segunda, etc.) se digitar outro valor deve
aparecer “valor inválido)*/
    if (isset($_POST['dia'])) {
        $valor = $_POST['dia'];
        //Uitlizando switch temos os cases e cada situação resulta em um print diferente;//
    switch ($valor) {
        case 1:
            echo "Domingo";
            break;
        case 2:
            echo "Segunda-Feira";
            break;
        case 3:
            echo "Terça-Feira";
            break;
        case 4:
            echo "Quarta-Feira";
            break;
        case 5:
            echo "Quinta-Feira";
            break;
        case 6:
            echo "Sexta-Feira";
            break;
        case 7:
            echo "Sábado";
            break;
        default:
            echo "Valor inválido ";
    }
}
    
    ?>
    
</body>
</html>