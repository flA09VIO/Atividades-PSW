<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<form method="post" action="">
    <label>Digite um número inteiro</label>
    <input type="number" name="numero">
    <button type="submit">Enviar</button>
</form>
<br>
    <?php 
    if (isset($_POST['numero'])) {
    $numero = $_POST['numero'];
    for ($cont = 0; $cont <= 10; $cont++) {
        echo ($numero * $cont) . "<br>";
    }

    }
    //Elabore um programa que receba um número inteiro via $_POST  e exiba a tabuada da multiplicação desse número de 1 a 10 utilizando for.
    
    ?>

</body>
</html>