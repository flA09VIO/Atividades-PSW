<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php 
    /*
    O programa deve:
    - Criar uma tabela HTML com 10 linhas e 3 colunas. 
    - Utilizar estruturas de repetição (for ou while) para construir a tabela dinamicamente.
    - Trabalhar com 3 imagens diferentes (ex: img1.jpg, img2.jpg, img3.jpg). 
    - Preencher a tabela seguindo a seguinte lógica: A primeira linha deve exibir as imagens em ordem crescente: img1, img2, img3
    - A próxima linha deve seguir em ordem regressiva: img3, img2, img1. 
    - As demais linhas devem seguir a lógica da primeira e segunda linha. */
    echo "<table border='1' cellpadding='10'>";
        
    for ($linha = 1; $linha <= 10; $linha++) {
        echo "<tr>";
        if ($linha % 2 != 0) {
            echo "<td> <img src='img1.jpg' width='80'></td>";
            echo "<td> <img src='img2.jpg' width='80'></td>";
            echo "<td> <img src='img3.jpg' width='80'></td>";
        } else {
            echo "<td> <img src='img3.jpg' width='80'></td>";
            echo "<td> <img src='img2.jpg' width='80'></td>";
            echo "<td> <img src='img1.jpg' width='80'></td>";
            
        }
        echo "</t>";
    }
    ?>
    
</body>
</html>