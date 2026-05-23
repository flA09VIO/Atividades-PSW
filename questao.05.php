<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method="post">
         <h2><label id="medidas" for="medidas">Triângulo Válido</label></h2><br>
      
        <label id="medidas" for="medida1">Digite a prímeira medida:</label><br><br>
        <input type="number" name="medida1"><br><br>
        
        <label id="medidas" for="medida2">Digite a segunda medida:</label><br><br>
        <input type="number" name="medida2"><br><br>
        
        <label id="medidas" for="medida3">Digite a terceira medida:</label><br><br>
        <input type="number" name="medida3"><br><br>

        <button type="submit">Enviar</button><br><br>

            
    </form>

    
    <?php 
    /*  Triângulo Válido: Peça ao usuário 3 lados de um triângulo. Verifique se é possível formar
    um triângulo com essas medidas.
    (Dica: a soma de dois lados deve ser maior que o terceiro.)
    */
    if (isset($_POST['medida1'], $_POST['medida2'], $_POST['medida3'])) {
        $medida1 = $_POST['medida1'];
        $medida2 = $_POST['medida2'];
        $medida3 = $_POST['medida3'];
        
        if ($medida1 < $medida2 + $medida3 &&
            $medida2 < $medida1 + $medida3 &&
            $medida3 < $medida1 + $medida2) {
            echo "Com base nos valores dados foi possivel definir que é um triangulo";
        } else {
            echo "Com base nos valores dados foi possivel definir que não é um triangulo";
        };
        }
    
    ?>
    
</body>
</html>