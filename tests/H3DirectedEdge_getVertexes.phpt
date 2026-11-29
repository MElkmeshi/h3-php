--TEST--
H3\H3DirectedEdge::getVertexes() Test
--EXTENSIONS--
h3
--FILE--
<?php
$edge = \H3\H3DirectedEdge::fromString('115283473fffffff');
$vertexes = $edge->getVertexes();

var_dump(count($vertexes));
var_dump(dechex($vertexes[0]));
var_dump(dechex($vertexes[1]));
var_dump(\H3\is_valid_index($vertexes[0]));
?>
--EXPECT--
int(2)
string(16) "255283463fffffff"
string(16) "22528340ffffffff"
bool(true)
