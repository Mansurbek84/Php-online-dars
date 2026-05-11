<?php
    // local, global va static o'zgaruvchilar

    // function login() {
    //     $x = 10;  // local o'zgaruvchi
    //     echo $x;
    // }
    // login();
    // echo $x; // xato, chunki $x local o'zgaruvchi


    // global o'zgaruvchi

    // function globalVar() {
    //     global $y; // global o'zgaruvchini chaqirish
    //     $y = 20;
    //     echo $y;
    // }
    // globalVar();
    // echo $y; 

    // static

    function myVar() {
        static $e = 30;
        echo $e."<br>";
        $e ++;
    }
    myVar();
    myVar();