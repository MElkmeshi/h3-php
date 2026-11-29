--TEST--
H3\H3DirectedEdge::getBoundary() Test
--EXTENSIONS--
h3
--FILE--
<?php
$edge = \H3\H3DirectedEdge::fromString('115283473fffffff');
$boundary = $edge->getBoundary();

var_dump(count($boundary->getVertices()));
var_dump(round($boundary->getVertices()[0]->getLat(), 10));
var_dump(round($boundary->getVertices()[0]->getLon(), 10));
var_dump(round($boundary->getVertices()[1]->getLat(), 10));
var_dump(round($boundary->getVertices()[1]->getLon(), 10));
?>
--EXPECT--
int(2)
float(37.4201286777)
float(-122.0377349643)
float(37.3375560844)
float(-122.090428929)
