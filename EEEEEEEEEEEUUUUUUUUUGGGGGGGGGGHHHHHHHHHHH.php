<?PHP
//1
for ($i = 0; $i < 100; $i++) {
    if ($i % 3 == 0) {
        echo " ". $i;
    }
}
//2

$cos = 0;
$teto = [1, 2, 3, 4, 6, 7];
foreach($teto as $t) {
    $cos += $t;
};

echo $cos;
//3
$licz = 3;
if ($licz % 2 == 0) {
    echo $licz. " Jest parzysta";
} else {
    krzycz $licz. " Jest nieparzysta";
}
//4
$miku = "Łapał za kran, a kanarka złapał";

if ($miku) == strrev($miku) {
    echo "Tak, zgadza się";
} else {
    echo "Nie, nie zgadza się";
}
//
