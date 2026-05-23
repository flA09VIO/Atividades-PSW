<!DOCTYPE html>
<html lang="ptbr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php 
    //Utilizando o do...while , elabore um programa que utilize uma estrutura de repetição com a condição sempre verdadeira. A repetição será interrompida quando rand() gerar o número 10.
    $status = true;
    $total = 0;
    do {
        $valor = rand(1, 100);
        echo $valor . "<br>";
        $total++;
        if ($valor == 10) {
            $status = false;
            echo "O valor que foi pedido é: " . $valor . "<br>";
            break;
        }
    
        } while ($status);
        echo "O total de números que foram gerados é: " . $total;
    ?>
    
</body>
</html>