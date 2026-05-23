<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php 
    /*Desenvolva um programa em PHP que utilize a estrutura de repetição do...while.
    O programa deve gerar letras aleatórias maiúsculas (de A a Z) utilizando a seguinte instrução:
    $var = chr( rand(65, 90) );
    A cada execução do bloco, a letra gerada deve ser exibida na tela.
    O laço deve continuar sendo executado até que seja gerada a letra 'S' (representando “sair”). 

    */
    $total = 0;
    do {
        $var= chr( rand(65, 90) );
        $total++; 
        echo $var . "<br>";
    } while ($var != "S");
    echo "<br> Foi gerado um total de ". $total . " letras até a letra desejada ser encontrada.";
    ?>
</body>
</html>