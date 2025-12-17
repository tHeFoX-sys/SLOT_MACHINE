<?php

echo "<h2 align = center>Refresh the page in order</h2><br>";

class machinee{

protected $num = null;
protected $num2 = null;
protected $num3 = null;

public function __construct($num,$num2,$num3){

    $this->$num = $num;
    $this->$num = $num2;
    $this->$num = $num3;

}

public function slot($num,$num2,$num3){

    $num = rand(0,10);
    $num2 = rand(0,10);
    $num3 = rand(0,10);

    echo "<h2 align = center>{$num} " . "{$num2} ". "{$num3} </h2>";

    if($num === $num2){
        echo "<h2 align = center>SUCΗ A PITTY you only got two</h2>";
    }else if($num === $num2 && $num === $num3 && $num2 === $num3){
        echo "<h2 align = cenetr>YOU WON!!!!</h2>";
    }

}

}



