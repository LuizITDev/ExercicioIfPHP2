
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>EXEMPLO07</title>
    
</head>
<body> 
    <div class="container">
     <h2>Verifique o sálario </h2>

    <form action="#" method="post">
        

        <label for = "numero">Número</label>
        <input type="number" name="numero"    required>
        <button type="submit"> Verificar </button> 
       



<?php

if($_SERVER["REQUEST_METHOD"]=="POST"){
    $salario = $_POST["numero"];
    $imposto = $salario * .275;
    
   
if($salario < 2000) {

        echo"isento";
 }else {
        echo "$imposto";

    }
        
        

    
}


?>









    </form>
    </div>
    
</body>
</html>