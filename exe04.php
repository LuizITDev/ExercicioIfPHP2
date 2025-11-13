<?php
if($_SERVER["REQUEST_METHOD"]=="POST"){
    $numero = $_POST["numero"];
    if($numero > 35) {
       echo "Você está com febre ";

    }else {
        echo "você está bem ";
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
        <input type="number" name="numero"  max="100"  required>
        <button type="submit"> Verificar </button> 
        















    </form>
    </div>
    
</body>
</html>