<?php
// echo phpinfo();
// $arr = [1, 2, 3, 2, 4, 1, 5];
// $dup = [];
// foreach($arr as $value){
//     if(!in_array($value,$dup)){
//         $dup[] = $value;
//     }
// }
// print_r($dup);
 function twoSum($nums, $target) {
    $map = [];
    foreach($nums as $i => $value){
            $dif= $target - $value;
            // print_r($dif);
            if(isset($map[$dif])){
                return [$map[$dif],$i];
            }   
            // print_r($map[$dif]);
            $map[$value] = $i;

            // print_r($map);
    }
            

}

$nums = [7,2, 11, 15];
$target = 9;

$result = twoSum($nums, $target);
print_r($result);
?>