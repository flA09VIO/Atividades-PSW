<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method="post">
        <br><h3><label for="opcao">Defina sua categoria</label></h3>
        <select id="opcao" name="opcao">
            <option value="">Selecione</option>
            <option value="gestante">Gestante</option>
            <option value="idosa">Idosa</option>
            <option value="deficiente">Deficiente</option>
            <option value="nenhuma das opções">Nenhuma das opções</option>
        </select>

        <button type="submit">Enviar</button><br><br>
    </form>

    <?php 
    /*4. Você foi contratado pelo governo para criar um programa que defina a fila de prioridade. Seu
    programa deve apresentar um menu de opções, perguntando se a pessoa é gestante,
    idosa, deficiente ou nenhuma das alternativas.
    Se ela for gestante, idosa ou deficiente, tem direito a fila prioritária. Se não, não tem direito
    a fila de prioridade.*/
    if (isset($_POST['opcao'])) {
        $opcao = strtolower($_POST['opcao']);
        $prioridade = ["gestante", "idosa", "deficiente"];
        if (in_array($opcao, $prioridade)) {
            echo "Você tem prioridade na fila por ser uma pessoa $opcao .";
            } else {
            echo "Você não tem direito a fila de prioridade.";
            }
        }
        
    
    ?>
    
</body>
</html>