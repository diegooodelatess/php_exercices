<?php
function nombre($n) {
    for ($i = 1; $i <= $n; $i++) {     // exemple : ca fait  12345
        for ($j = 1; $j <= $i; $j++) { // après avec le j dans la boucle de i on fait plus 1 à chaque fois
            echo $i;
        }
    }
}
nombre(n:"5");
?>