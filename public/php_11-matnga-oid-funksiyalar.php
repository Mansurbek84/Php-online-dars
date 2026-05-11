<?php
    // Matnga oid funksiyalar


    $matn = 'IT LIVE ACADEMY';
    echo $matn;
    echo "<br>";

    echo strlen($matn);
    echo "<br>";

    echo strtolower($matn);
    echo "<br>";

    echo strtoupper($matn);
    echo "<br>";

    echo ucfirst(strtolower($matn));
    echo "<br>";

    echo substr($matn, 3, 4);
    echo "<br>";

    echo strpos($matn, "ACADEMY");
    echo "<br>";

    echo strrpos($matn, "LIVE");
    echo "<br>";

    echo str_shuffle($matn);
    echo "<br>";

    echo str_replace("ACADEMY", "SCHOOL", $matn);
    echo "<br>";

    echo md5($matn);
    echo "<br>";

    echo htmlspecialchars("<a href='#'>IT LIVE ACADEMY</a>");
    echo "<br>";

    $tag = "<p>IT <b>LIVE</b> ACADEMY</p>";
    echo strip_tags($tag);
    echo "<br>";

    echo substr_count($matn, "A ");
    echo "<br>";

    $text = "     IT LIVE ACADEMY     ";
    echo trim($text);
    echo "<br>";

    echo str_word_count($matn);
    echo "<br>";

    echo strstr($matn, "L");
    echo "<br>"; 