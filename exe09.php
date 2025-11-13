<?php
if($_SERVER["REQUEST_METHOD"]=="POST"){
    $viagem = $_POST["numero"];
    $curta = $viagem * 0.50;
    $longa = $viagem * 0.35;


    

}



?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>EXEMPLO03</title>
  
</head>
<body> 
    <div class="container">
     <h2>escolha a viagem  </h2>

    <label for="viagem">viagem</label>
    <input type="number" id="viagem"  name="viagem"  required> <br><br>




    <label for="trip">distancia</label>
    <select name="trip" id="trip">
        <option value="">Selecione ....</option> <br>

            <option value="curta">curta</option>
            <option value="longa">longa</option>
    
        
</select>

<button type="submit" > Vereficar </button> 


</html>

   
    
</body>

</html>