<?php

$password = readline("inserire la password qui: ");

function checkLenght($psw) {
    if (strlen($psw) >= 8) {
        return true;
    }
    return false;
}

function checkNumber($psw) {
    for ($i=0; $i < strlen($psw); $i++) { 
        if (is_numeric($psw[$i])) {
            return true;
        }
    }    
    return false;
}

function checkUpper($psw){
    for ($i=0; $i < strlen($psw); $i++) { 
        if (ctype_upper($psw[$i])) {
            return true;
        break;
        }
    }
    return false;
}

$special = false;

function checkChars($psw){
    $specialChars = ['!', '@', '#', '$', '%', '^', '&', '*', ';', ',', '.'];
    
    for ($i=0; $i < strlen($psw); $i++) { 
        if (in_array($psw[$i], $specialChars)) {
            return true;
            break;
        }
    }
    return false;
}
            
function result($string){
    if(checkLenght($string) && checkNumber($string) && checkUpper($string) && checkChars($string)){
        echo "la password e ok";
        return true;
    }else if(!checkLenght($string)){
        echo "la password deve essere lunga minimo 8 caratteri \n";
    }else if(!checkNumber($string)){
        echo "la password deve contenere almeno un numero \n";
    }else if (!checkUpper($string)) {
        echo "la password deve contenere una lettera maiuscola \n";
    }else if (!checkChars($string)) {
        echo "la password deve contenere uno dei seguenti caratteri speciali: ! @ # $ % ^ & * ; , . \n";
    }
    return false;
}