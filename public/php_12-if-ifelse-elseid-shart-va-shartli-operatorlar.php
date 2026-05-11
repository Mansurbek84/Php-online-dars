<?php
    // Shart va shartli operatorlar, Tarmoqlanuvchi operator

    // == shart operatori qa`tiy axborot turiga bog`liq emas

    // echo 5 == '5'; // ha true

    // === shart operatori qa`tiy axborot turiga bog`liq

    // echo 5 === '5'; // yo`q false

    // if, if-else operatori

    // syntax
    // if (condition) {
    //      //ish
    // }

    // if(5 == 6) {
    //     echo "IF ni ichida";
    // }elseif(true) {
    //     echo "ELSEIF ni ichida";
    // } else {
    //     echo "ELSE ni ichida";
    // }

    $data = 1;
    $res = "";
    
    if($data == 1){
        $res = "Monday";
    } elseif($data == 2){
        $res = "Tuesday";
    } elseif($data == 3){
        $res = "Wednesday";
    } elseif($data == 4){
        $res = "Thursday";
    } elseif($data == 5){
        $res = "Friday";
    } elseif($data == 6){
        $res = "Saturday";
    } elseif($data == 7){
        $res = "Sunday";
    } else {
        $res = "Bunday hafta kuni yo`q";
    }