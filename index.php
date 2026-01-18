<?php














?>



















































































































































































































































































































































































































































































































































































































































































































































































































































<?php

function hisobla($x, $y) {
    if ($x < 0 && $y < 0) {
        // Ikkalasi ham manfiy: kvadratlar yig'indisi
        $natija = ($x * $x) + ($y * $y);
        echo "Ikkalasi manfiy, kvadrat yig'indisi: $natija\n";
    } elseif ($x > 0 && $y > 0) {
        // Ikkalasi ham musbat: ildizlar yig'indisi
        $natija = sqrt($x) + sqrt($y);
        echo "Ikkalasi musbat, ildizlar yig'indisi: $natija\n";
    } else {
        // Aralash holatlar (masalan biri musbat biri manfiy)
        $natija = $x + $y;
        echo "Aralash holat, oddiy yig'indisi: $natija\n";
    }
}

// Misol uchun:
$x = -3;
$y = -4;
hisobla($x, $y);

$x = 9;
$y = 16;
hisobla($x, $y);

$x = -5;
$y = 7;
hisobla($x, $y);

?>
if ($x < 0 && $y < 0) {
    $natija = $x - $y; // ikkalasi manfiy bo‘lsa ayirish
} elseif ($x > 0 && $y > 0) {
    $natija = $x * $y; // ikkalasi musbat bo‘lsa ko‘paytirish
} else {
    $natija = $x + $y; // aralash holat
}

if ($x > $y) {
    $natija = $x - $y; // x katta bo‘lsa ayirish
} elseif ($x < $y) {
    $natija = $y - $x; // y katta bo‘lsa ayirish
} else {
    $natija = $x * 2; // teng bo‘lsa ikki barobar
}

if ($x % $y == 0) {
    $natija = $x / $y; // agar x y ga bo‘linadigan bo‘lsa
} elseif ($y % $x == 0) {
    $natija = $y / $x; // aks holda y x ga bo‘linadigan bo‘lsa
} else {
    $natija = $x + $y; // bo‘linmaydigan holat
}



if ($x > 10 && $y > 10) {
    $natija = $x * $y; // katta bo‘lsa ko‘paytirish
} elseif ($x < 10 && $y < 10) {
    $natija = $x + $y; // kichik bo‘lsa yig‘ish
} else {
    $natija = abs($x - $y); // aralash
}

<?php

function logik_misollar_advanced($x, $y) {

    echo "x = $x, y = $y\n";

    // 1. Ikkala musbat va teng bo‘lsa
    if ($x > 0 && $y > 0 && $x == $y) {
        echo "1. Musbat va teng, kvadrat = " . ($x*$x) . "\n";
    }

    // 2. Ikkala manfiy va teng bo‘lsa
    if ($x < 0 && $y < 0 && $x == $y) {
        echo "2. Manfiy va teng, modul ko‘paytma = " . (abs($x)*abs($y)) . "\n";
    }

    // 3. Ikkala qiymat juft bo‘lsa
    if ($x % 2 == 0 && $y % 2 == 0) {
        echo "3. Juftlar ko‘paytmasi = " . ($x*$y) . "\n";
    }

    // 4. Ikkala qiymat toq bo‘lsa
    if ($x % 2 != 0 && $y % 2 != 0) {
        echo "4. Toqlar yig‘indisi = " . ($x+$y) . "\n";
    }

    // 5. Ikkala qiymat manfiy va kattasi < -5
    if ($x < -5 && $y < -5) {
        echo "5. Manfiy va <-5, ko‘paytma = " . ($x*$y) . "\n";
    }

    // 6. Ikkala qiymat musbat va > 5
    if ($x > 5 && $y > 5) {
        echo "6. Musbat va >5, yig‘indi/2 = " . (($x+$y)/2) . "\n";
    }

    // 7. Ikkala qiymat aralash (biri musbat biri manfiy)
    if (($x > 0 && $y < 0) || ($x < 0 && $y > 0)) {
        echo "7. Aralash qiymatlar, yig‘indi = " . ($x+$y) . "\n";
    }

    // 8. Ikkala qiymat 0 bo‘lsa
    if ($x == 0 && $y == 0) {
        echo "8. Ikkala 0, natija = 0\n";
    }

    // 9. Katta qiymatdan kichik qiymatni ayirish
    if ($x > $y) {
        echo "9. x - y = " . ($x-$y) . "\n";
    } elseif ($x < $y) {
        echo "9. y - x = " . ($y-$x) . "\n";
    }

    // 10. Ikkala qiymat musbat va kvadratlar yig‘indisi
    if ($x > 0 && $y > 0) {
        echo "10. Kvadratlar yig‘indisi = " . ($x*$x + $y*$y) . "\n";
    }

    // 11. Ikkala qiymat manfiy va modul yig‘indisi
    if ($x < 0 && $y < 0) {
        echo "11. Modul yig‘indisi = " . (abs($x)+abs($y)) . "\n";
    }

    // 12. Ikkala qiymat musbat va toq bo‘lsa
    if ($x > 0 && $y > 0 && $x % 2 != 0 && $y % 2 != 0) {
        echo "12. Musbat toqlar ko‘paytmasi = " . ($x*$y) . "\n";
    }

    // 13. Ikkala qiymat musbat va juft bo‘lsa
    if ($x > 0 && $y > 0 && $x % 2 == 0 && $y % 2 == 0) {
        echo "13. Musbat juftlar yig‘indisi = " . ($x+$y) . "\n";
    }

    // 14. Ikkala qiymat bir xil modulga ega
    if (abs($x) == abs($y)) {
        echo "14. Bir xil modul = " . ($x+$y) . "\n";
    }

    // 15. Ikkala qiymat musbat va farqi 5 dan katta
    if ($x > 0 && $y > 0 && abs($x-$y) > 5) {
        echo "15. Musbat farqi>5, farq kvadrat = " . (abs($x-$y)*abs($x-$y)) . "\n";
    }

    // 16. Ikkala qiymat manfiy va farqi 3 dan kichik
    if ($x < 0 && $y < 0 && abs($x-$y) < 3) {
        echo "16. Manfiy farqi<3, yig‘indi kvadrat = " . (($x+$y)*($x+$y)) . "\n";
    }

    // 17. Ikkala qiymat 10 ga bo‘linadigan bo‘lsa
    if ($x % 10 == 0 && $y % 10 == 0) {
        echo "17. 10 ga bo‘linadi, ko‘paytma = " . ($x*$y) . "\n";
    }

    // 18. Ikkala qiymat 5 ga bo‘linadigan bo‘lsa
    if ($x % 5 == 0 && $y % 5 == 0) {
        echo "18. 5 ga bo‘linadi, yig‘indi = " . ($x+$y) . "\n";
    }

    // 19. Katta qiymat musbat va kichik manfiy bo‘lsa
    if (($x > 0 && $y < 0 && $x > abs($y)) || ($y > 0 && $x < 0 && $y > abs($x))) {
        echo "19. Katta musbat > kichik manfiy, farq = " . abs($x-$y) . "\n";
    }

    // 20. Ikkala qiymat 1 ga teng bo‘lsa
    if ($x == 1 && $y == 1) {
        echo "20. Ikkala 1, yig‘indi = 2\n";
    }

    // 21. Ikkala qiymat 100 dan katta
    if ($x > 100 && $y > 100) {
        echo "21. Katta>100, yig‘indi/10 = " . (($x+$y)/10) . "\n";
    }

    echo "-----------------------------\n";
}

// Misollar
logik_misollar_advanced(-7, -3);
logik_misollar_advanced(6, 12);
logik_misollar_advanced(0, 0);
logik_misollar_advanced(15, 10);
logik_misollar_advanced(-8, 5);

?>
