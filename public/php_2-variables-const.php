<?php
    // O`zgaruvchilar - Variables
    // O`zgarmaslar - Constants "define()"

    $name = "IT LIVE Academy"; 
    //    $7even = 77; // error
    $my_name = "Abdullayev Mansurbek";

    echo $name . "<br>";
    echo $my_name . "<br>";

    define("SITE_NAME", 200);  // O`zgartirib bo`lmaydigan qiymat
    echo SITE_NAME;

    const My_constant = 400;
    echo "<br>" . My_constant;
?>