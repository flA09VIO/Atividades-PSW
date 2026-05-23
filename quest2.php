<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method="post">
        <label>Digite um número maior que 0</label>
        <input for="numero" type="text" name="numero">
        <button type="submit">Enviar</button>
    </form>
    <?php 
    if(isset($_POST['numero'])){
        $valor = $_POST['numero'];
        $cont = 0;

        if ($valor > 0) {
        do {
            echo $cont. "<br>";
            $cont ++;

        } while ($cont <= $valor);  
    
    } else {    
        echo "Digite um valor maior que 0";
    }
    }
    //Crie um programa que solicite ao usuário um número maior que 0.  O programa deverá imprimir a contagem até alcançar o valor informado. Utilize do...while./
    ?>
    
</body>
</html>