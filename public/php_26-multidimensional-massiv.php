<?php
    // Multidimensional massiv

    $countries = [
        'Uzbekistan' => ['Toshkent', 'Samarkand', 'Bukhara'],
        'USA' => ['Washington', 'New York', 'Los Angeles'],
        'Russia' => ['Moskva', 'Saint Petersburg', 'Novosibirsk'],
    ];

    echo "<pre>";
    print_r($countries);
    echo "</pre>";

    foreach ($countries as $country => $cities) {
        echo "<ol>";
        echo "<li>" . $country . "</li>";
        foreach ($cities as $city) {
            echo "<ol>" . $city . "</ol>";
        }
        echo "</ol>";
    }