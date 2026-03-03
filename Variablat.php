<?php

//Variabla lokale
function variablalokale(){
    $mesazhi = "Pershendetje";
    echo $mesazhi;
}

variablalokale();

//echo $meazhi; Error

//Variabla Globable
echo "<br> <br>";
$emri="ERZA";
print_r($emri);

function shfaqemrin(){
    global $emri;

    echo"Emri i studentes eshte:".$emri;
}

shfaqemrin();

//Variabla statike

echo "<br> <br>";
function numerostatike(){
    static $x=0;
    echo $x;
    $x++;
}

numerostatike();
numerostatike();

?>