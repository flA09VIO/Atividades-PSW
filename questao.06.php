<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method="post">
        <label id="ano" for="ano"><br>Digite o ano que deseja saber se é bissexto</label><br><br>
        <input type="number" name="ano">
        <button type="submit">verificar</button><br><br>
    </form>
    <?php 
    /* 6. Um ano bissexto é aquele que tem 366 dias, em vez dos 365 dias de um ano comum.
    Portanto, Solicite um ano e verifique se ele é bissexto.
    (Dica: um ano é bissexto se for divisível por 4 e não por 100, ou se for divisível por 400.)
    Exemplos de entrada e saída
     Entrada: 2020 → Saída: O ano 2020 é bissexto.
     Entrada: 1900 → Saída: O ano 1900 não é bissexto.
     Entrada: 2000 → Saída: O ano 2000 é bissexto.*/
    if (isset($_POST['ano'])) {
        $ano = (int)$_POST['ano'];

        //Verificação do ano
        if (($ano % 400 == 0) || (($ano % 4 == 0) && ($ano % 100 !=0 ))) {
            echo "O ano é $ano é bissexto";
        } else {
            echo "O ano $ano não é bissexto";
        }
    }
    
    ?>
</body>
</html>