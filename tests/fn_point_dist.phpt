--TEST--
H3\point_dist() Test
--EXTENSIONS--
h3
--FILE--
<?php
$a = new \H3\LatLng(49.994234091029305, 36.22137428545844);
$b = new \H3\LatLng(50.52939824963117, 30.521389130156102);

var_dump(round(\H3\point_dist($a, $b, H3_LENGTH_UNIT_KM), 10));
var_dump(round(\H3\point_dist($a, $b, H3_LENGTH_UNIT_M), 7));
var_dump(round(\H3\point_dist($a, $b, H3_LENGTH_UNIT_RADS), 15));
?>
--EXPECT--
float(409.4233686757)
float(409423.3686757)
float(0.064263523340853)
