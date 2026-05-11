<?php
    // Sik operatori ya`ni loop
    // while, do-while sikl operatorlari

    // syntax

    // while (condition) {
    //     // ish
    // }

    // $i = 1;
    // while ($i <= 10) {
    //     echo $i."<br>";
    //     $i++;
    // }

    // $i = 1;

    // while ($i <= 20) {
    //     if ($i % 2 == 0) {
    //         echo $i."- Juft"."<br>";
    //     }
    //     $i++;
    // }

    // $n = 10;
    // $i = 1; 
    // $res = 0;
    // while ($n > 1) {
    //     if ($n % 2 == 0){
    //         $n = $n /2;
    //         $res ++;
    //     } else {
    //         $n = $n + 1;
    //         $res ++;
    //     }
    //     $i++;
    // }
    // echo "Natija: ".$res;

    $bochka = 100;
    $chelak = 3;
    $suv = 0;

    $i = 0;

    while ($suv <  $bochka) {
        $suv = $suv + $chelak;
        $i++;
    }
    echo $i;