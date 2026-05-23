<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php 
    //Desenvolva um script que calcule e mostre a soma de todos os números pares entre 1 e 100 utilizando do...while.
    $cont = 2;
    $total = 0;
    do {
        if ( $cont % 2 == 0){
            $total += $cont;
        }
        $cont++;
    } while ($cont < 100);
    echo "O resultado é igual a " . $total;
    ?>

</body>
</html> 