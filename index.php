<?php


function checkLenght($string){
    if (strlen($string) >= 8) {
        return true;
    }
    echo "La password non è valida, dev'essere lunga almeno 8 caratteri \n";
    return false;
}


function checkUpper($string){
    for ($i=0; $i < strlen($string); $i++) {
        if(ctype_upper($string[$i])){
            return true;
        }
    }
    echo "La password non è valida, manca una lettera maiuscola \n";
    return false;
}


function checkNumber($string){
    for ($i=0; $i < strlen($string); $i++){
        if(is_numeric($string[$i])){
            return true;
        }
    }
    echo "La password non è valida, manca un numero \n";
    return false;
}


function checkSpecial($string){
    $specialChars = ['!', '@', '?', '&', '$'];
    for ($i=0; $i < strlen($string); $i++) {
        if(in_array($string[$i], $specialChars)){
            return true;
        }
    }
    echo "La password non è valida, manca un carattere speciale \n";
    return false;
}


function result($string){
    $firstcheck = checkLenght($string);
    $secondcheck = checkUpper($string);
    $thirdcheck = checkNumber($string);
    $fourthcheck = checkSpecial($string);
    if($firstcheck && $secondcheck && $thirdcheck && $fourthcheck){
        echo "La password è valida \n";
    }

    return $firstcheck && $secondcheck && $thirdcheck && $fourthcheck;
}
