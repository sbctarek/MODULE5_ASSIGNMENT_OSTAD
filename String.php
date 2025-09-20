<?php

$strings=["Bangladesh","Laravel","PHP","Assignment"];

foreach($strings as $value){
    $uppercase_value=strtoupper($value);
    $lower=strtolower($value);
    $count=0;
    for($i=0;$i<strlen($lower);$i++){
        if(!in_array($lower[$i],['a','e','i','o','u'])){
            $count++;
        }
    }
    echo "Original Sting:{$value}, Consonant Count:$count, Uppercase String: $uppercase_value \n";

}
?>