<?php
    //  Array methods - Massiv funksiyalari

    // is_array()
    // in_array()
    // array_search()
    // array_column()
    // count()
    // sizeof()
    
    // is_array()

    // $lang = ['html', 'css', 'js', 'php', 'python'];

    // if(is_array($lang)){
    //     echo "Bu massiv";
    // }else{
    //     echo "Bu massiv emas";
    // }

    // echo "<br>";

    // // in_array()

    // if(in_array("html",$lang)){
    //     echo "Bor";
    // } else{
    //     echo "Yo'q";
    // }

    // array_search()

    // $lang = ['html', 'css', 'js', 'php', 'python'];

    // $index = array_search("php", $lang);
    // echo $index; 

    // array_column()

    // $person = array(
    //     array(
    //         'id' => 1,
    //         'name' => 'John',
    //         'age' => 25
    //     ),
    //     array(
    //         'id' => 2,
    //         'name' => 'Jane',
    //         'age' => 30
    //     ),
    //     array(
    //         'id' => 3,
    //         'name' => 'Doe',
    //         'age' => 22
    //     )
    // );

    // echo "<pre>";
    // print_r($person);
    // echo "</pre>";

    // $column = array_column($person, 'name');
    // echo "<pre>";
    // print_r($column);
    // echo "</pre>";

    // count() va sizeof()

    $lang = ['html', 'css', 'js', 'php', 'python'];
    echo count($lang);
    echo "<br>";
    echo sizeof($lang);