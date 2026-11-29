--TEST--
H3\H3DirectedEdge::getLength() Test
--EXTENSIONS--
h3
--FILE--
<?php
$edge = \H3\H3DirectedEdge::fromString('115283473fffffff');

var_dump(round($edge->getLength(H3_AREA_UNIT_KM2), 10));
?>
--EXPECT--
float(10.2947360862)
