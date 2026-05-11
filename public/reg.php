<?php
    // echo "<pre>";
    // print_r($_GET);
    // echo "</pre>";      

    // Post
    echo "<pre>";
    print_r($_POST);
    echo "<pre>";


    $name = $_POST['username'];
    $password = $_POST['password'];
    $gender = $_POST['gender'];

    echo $name;
    echo "<br>";
    echo $password;
    echo "<br>";
    echo $gender;
    echo "<br>";