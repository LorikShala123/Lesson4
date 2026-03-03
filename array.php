<?php
    $sports = ["Futboll","Basketboll","Tenis"];

    echo $sports[0] . "  ";
    echo $sports[1] . "  ";
    echo $sports[2]. "  ";

    echo "<br>";
    echo end($sports);

    echo "<br>";

    echo count($sports);

    echo "<br>";

    array_push($sports , "Volleyboll");
    print_r($sports);
    echo "<br> <br>";
    
    array_pop($sports);
    print_r($sports);
    echo"<br><br>";


    array_unshift($sports,"Hendboll");
    print_r($sports);
    echo"<br><br>";

    array_shift($sports);
    print_r($sports);
    echo"<br><br>";


    $ndarja-array_slice($sports,0,2);
    print_r($ndarja);

    echo "<br><br>";

    $numra=[10,20,30,40];
    echo array_sum($numra);

    //Index Array
    $fruta=["Molle","Banane","Dardha"];

    echo $fruta[0];

    //Associative Array

    $studenti = [
        "emri" => "Erza",
        "mosha" => 20,
        "qyteti" => "Prishtine"
    ];

    echo $studenti ["emri"];
    echo "<br> <br>";
    echo $studenti ["mosha"];

    //Multidimensional Array
    echo "<br> <br>"
    $nxenesit =[
        ["Erza",25],
        ["Lorik",16]
    ];

    echo $nxenesit [0][0];

    
    

 

?>