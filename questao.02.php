<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method="POST">
    <label id="opcao" for="opcao">Digite uma letra (A, B ou C):<br><br>Opções: Letra A, Letra B, Letra C </label><br><br>
    <input type="text" name="opcao">
    <button type="submit">Enviar</button><br><br>
    <?php  
    /*2. Crie um algoritmo que solicite ao usuário que digite uma letra (A, B ou C). Com base na letra
    informada, o programa deverá executar uma das seguintes ações:
    a) Letra A: Você escolheu a letra A – Avatar!
    b) Letra B: Você escolheu a letra B – Batman!
    c) Letra C: Você escolheu a letra C – Chaves*/
    if (isset($_POST['opcao'])) {
        $opcao = strtoupper($_POST['opcao']);
    //Utilizando a função match ele define os valores para A, B e C;//
        $escolha = match ($opcao) {
             "A" => "Avatar",
             "B" => "Batman",
             "C" => "Chaves",
             default => "Letra inválida"
             
        };
    echo "Você escolheu a letra $opcao - $escolha!";
    }
    ?>  
</body>
</html>