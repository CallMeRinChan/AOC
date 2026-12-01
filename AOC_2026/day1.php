<?php
$inputs = explode("\n",file_get_contents('./inputs/input_day1.txt'));
$idcounts = array();

foreach($inputs as $idkey => $idvalue) {
    $idcounts[$idvalue] += 1;

}


arsort($idcounts);
// reset($idcounts);
$idvalues = array_keys($idcounts);
// print_r($idcounts);
// print_r($idvalues);
echo "part one answer: ";
echo $idvalues[0] * $idvalues[1] * $idvalues[2];
echo "\n";

$reverse = array_reverse($idvalues);
// print_r($reverse);
echo "Part two answer: "; 
// reverse[0] is empty because of the extra foreach loop/reverse
echo $reverse[1] * $reverse[2] * $reverse[3];


