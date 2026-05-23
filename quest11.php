<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="quest11.css">
</head>
<body>
    <div class="corpo">
        <?php
        $numero = 1;
        echo "<table border='1' cellpadding='10'>";
        for ($cont = 1; $cont <=5; $cont++ ) {
            echo "<tr>"; 
            
            for ($colunas = 1; $colunas <= 4; $colunas++) {
                echo "<td>$numero</td>"; 
                $numero ++;

            }
        }
            echo "</td>";
        ?>
        </div>
    
    <!-- /*Desenvolva um programa que gere dinamicamente uma tabela HTML utilizando uma estrutura de repetição.
    O programa deve:
    - Criar uma tabela HTML com 5 linhas e 4 colunas.
    - Utilizar uma estrutura de repetição (como for ou while) para construir as linhas (<tr>) e colunas (<td>).
    - Preencher cada célula da tabela com um valor numérico sequencial, começando em 1 e incrementando a cada célula.
    -  Exibir a tabela formatada no navegador, com bordas visíveis. */
-->

<h3></h3>
</body>
</html>