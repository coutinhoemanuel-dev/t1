<?php
include("conexão.php");
if (isset($_POST['Usuario']) && isset($_POST['Senha'])) {
    
if(strlen($_POST["Usuario"]) == 0){
        echo "preencha seu e-mail";
 } else 
if(strlen($_POST["Senha"]) == 0){
    echo "Preencha sua senha";
} else{
    
}

}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method="POST"></form>
    <p>
        <label for="">Usuario</label>
        <input type="text" name="Usuario">
    </p>
    <p>
        <label>Senha</label>
        <input type="password" name=""Senha>
    </p>
    <p>
        <button type="submit">Entrar</button>
    </p>
</body>
</html>