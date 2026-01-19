<?php
$x = -3;
$y = -4;

if ($x < 0 && $y < 0) {
    echo $x*$x + $y*$y;
} elseif ($x > 0 && $y > 0) {
    echo sqrt($x + $y);
} else {
    echo "Shartga tushmadi";
}
?>
