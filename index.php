<?php
echo "first code of php."."<br>";
$greeting = "Hello";
echo $greeting . " Everybody"."<br>";
// Output: HelloEverybody
$greeting="HI";
 echo"$greeting everywhere";
 $read = true; // or false

if ($read) {
    $message = "You have read .";
} else {
    $message = "You have not read .";
}
echo "<b>hello "."there</b>";
echo "<br>";
$colors=["orange","ty","blue"];
for($i =0;$i < 3;$i++)
{
    echo $colors[$i]."<br>";
}
$mixed = [
    "first" => "Apple",
    2 => "Banana",
    "third" => "Cherry"
];
echo $mixed["first"]."<br>";
//lambda function\
$multiply = function($a,$b)
{
  return $a * $b;
};
 echo $multiply(5,3);

?>