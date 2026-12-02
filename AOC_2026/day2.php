<?php
$inputs = explode("\n",file_get_contents('./inputs/input_day2.txt'));
$input = trim($inputs[0]); // no stinky array i need a string
$waypoints = "roygbv";
$location = "r";

for($i=0;$i<strlen($input);$i++){
    $destination = $input[$i];
    $distance = strpos($waypoints,$destination) - strpos($waypoints,$location);
    if($distance <= 0){
        $distance += 6;
    }
    // echo "Distance from ".$location." to ".$destination." is ".$distance."\n <br/>";
    $total += $distance;
    $location = $destination;
}

echo "Total distance (part 1): ".$total . "<br/>";



// PART 2
// echo count_chars($input,$waypoints[$i]);
$location = "r";
$total = 0;
$penalty = 0;
$order = "rvbgyo";
for($i=0;$i<strlen($waypoints);$i++){
    $count = substr_count($input,$order[$i]);
        if($count > 0){
        $total += ($count-1) * 6;
        $total += 6 - $penalty;
        $penalty = 1;
    }else{
        $penalty++;
    }
}
echo "Total distance (part 2): ".$total . "\n";