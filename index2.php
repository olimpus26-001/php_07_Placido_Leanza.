<?php

require('index.php');


do {
    $password = readline("inserire password: ");
    
} while (!result($password));