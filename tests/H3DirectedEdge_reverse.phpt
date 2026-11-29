--TEST--
H3\H3DirectedEdge::reverse() Test
--EXTENSIONS--
h3
--FILE--
<?php
$edge = \H3\H3DirectedEdge::fromString('115283473fffffff');
$reversed = $edge->reverse();

var_dump($reversed->toString());
var_dump($reversed->getOrigin()->toString());
var_dump($reversed->getDestination()->toString());
var_dump($reversed->reverse()->toString());
?>
--EXPECT--
string(16) "165283477fffffff"
string(15) "85283477fffffff"
string(15) "85283473fffffff"
string(16) "115283473fffffff"
