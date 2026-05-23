<!--
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    /*
    <?php
        /*
        //Desenvolva um programa que percorra os números de 1 a 30 e imprima apenas os números ímpares utilizando continue.//
        $cont = 0;
        while ($cont <= 30) {
            if ($cont % 2 != 0) {
                echo $cont . "<br> ";
            }
            $cont ++;
        }
        */
    ?>
    
</body>
</html
-->
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php 
    for ($cont = 1; $cont <= 30; $cont++) {
        if ($cont % 2 == 0) {
            continue;
        }
        echo $cont . "<br>";
    }
    ?>
    
</body>
</html>

