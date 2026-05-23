<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body?>
    <?php 
    //Implemente um programa que imprima na tela os números de 100 a 300 utilizando a estrutura while.  Ao atingir o valor 200, deverá ser impresso uma linha separando os valores menores que 200 e os maiores. Utilize o <hr>.//
    $cont = 100;
    while ($cont <= 300) {
        if ($cont == 200) {
            echo "<hr>";
        }
        echo $cont . "<br>";
        $cont ++;
    }
    ?>
</body>
</html>