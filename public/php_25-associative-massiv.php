<?php
    // associative massiv

    // $countries = [
    //     'Uzbekistan' => 'Toshkent',
    //     'USA' => 'Washington',
    //     'Russia' => 'Moskva',
    // ];

    // echo "<pre>";
    // print_r($countries);
    // echo "</pre>";

    // echo $countries['USA']; // Washington
    // echo "<br>";
    // echo $countries['Russia']; // Moskva
    // echo "<br>";
    // echo $countries['Uzbekistan']; // Toshkent
    // echo "<br>";

    // Foreach

    // foreach ($countries as $country => $value) {
    //     print_r($country."=>".$value."<br>");
    // }

    $cars = array(
        "Volvo" => "XC90",
        "BMW" => "X5",
        "Toyota" => "Highlander"
    );

    echo "<pre>";
    print_r($cars);
    echo "</pre>";

    foreach ($cars as $model => $car) {
        echo $model . '=>' . $car . "<br>";
    }