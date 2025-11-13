<?php
if($_SERVER["REQUEST_METHOD"]=="POST"){
    $numero = $_POST["numero"];
    if($numero >= 100) {
       echo "Você ganhou um desconto ";

    }else {
        echo "Você não ganhou desconto adicione mais itens no carrinho ";
    } 

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>EXEMPLO03</title>
    <link rel="stylesheet" href="style.css">
</head>
<body> 
    <div class="container">
     <h2>Verifique o número </h2>

    <form action="#" method="post">
        <label for = "numero">Número</label>
        <input type="number" name="numero" min="-0"   required>
        <button type="submit"> Verificar </button> 
        















    </form>
    </div>
    
</body>
</html>