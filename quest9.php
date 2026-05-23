<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <section>
    <?php 
    //Crie um script que exiba todos os números de 1 a 100 que são múltiplos de 3 e 5 ao mesmo tempo.//
    for ($cont = 1; $cont <= 100; $cont++) {
        if ($cont % 3 == 0 && $cont % 5 == 0) {
            echo $cont. "<br>";
        }
    }
    
    ?>
    </section>
</body>
</html>