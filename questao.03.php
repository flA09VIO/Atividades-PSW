<!DOCTYPE html>
<hr lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
   
</head>
<body>
    <!--Formulário simples que o usuário escolhe o produto e a quantidade-->
     <form action="" method="post">
        <br><label id="escolha">Escolha a opção desejada</label><br>
        <select name="produto">
            <option value="100">Detergente</option>
            <option value="101">Esponja</option>
            <option value="102">Lá de aço</option>
        </select><br><br>
        <label id="quantidade">Digite a quantidade únitaria: </label><br>
        <input type="text" name="quantidade">
        <button type="submit">Enviar</button><br><br>
            
    </form>
    <?php 
    /*Suponha que você esteja desenvolvendo um programa para o caixa da mercearia da sua
    localidade. Esse programa deve ser capaz de calcular o valor total da compra daquele
    produto com base no valor unitário e no seu respectivo código identificador. Considere a
    tabela abaixo e utilize a tag <select> para construção for formulário. Deverá ser utilizada a
    estrutura match.
    código Produto Valor Unitário
    100 Detergente R$ 2,40
    101 Esponja R$ 4,59     
    */
    /*Converte o código do produto no valor correspondente*/
    if (isset($_POST['produto']) && isset($_POST['quantidade'])) {
        $produto = $_POST['produto'];
        $quantidade = $_POST['quantidade'];
        $valor = match ($produto) {
            "100"=> 2.40,
            "101"=> 4.59,
            "102"=> 1.79,
            default => null
        };
        /*Converte o código do produto no nome correspondente*/
        $produton = match ($produto) {
            "100"=> "Detergente",
            "101"=> "Esponja",
            "102"=> "Lá de aço",
            default => null
        };
        if ($valor === null){
            echo "Produto inválido";
        }else {
            $total = $valor * $quantidade;
            /*Mostra o valor total, a quantidade e o nome do produto*/ 
        echo "Você pagará um total de R$ " . number_format($total, 2, ',', '.') . " ao comprar " . $quantidade . " unidade(s) do produto " . $produton . ".";
        }
        }

    ?>
    
    
</body>
</html>