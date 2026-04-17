<?php

    $url = "desenho.json";
    $response = file_get_contents($url);
    $digi = json_decode($response, true);
echo "<link rel='stylesheet' href='style.css'>";
    foreach ($digi['characters'] as $link) {

        $reponselink = file_get_contents($link);
        $digimon = json_decode($reponselink, true);

        echo "<div class='card'>";

        echo "<h2>" . $digimon['name'] . "</h2>";
        echo "<h3>Nível: " . $digimon['levels'][0]['level'] . "</h3>";
        echo "<p>Fields: " . $digimon['fields'][0]['field'] . "</p>";
        echo "<p>Type: " . $digimon['types'][0]['type'] . "</p>";
        echo "<img src='" . $digimon['images'][0]['href'] . "'><br>";

        foreach ($digimon['skills'] as $casa) {
            echo "<h4>" . $casa['skill'] . "</h4>";
            echo "<p>" . $casa['description'] . "</p>";
        }


echo "</div>";

    }

?>