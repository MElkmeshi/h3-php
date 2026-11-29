--TEST--
H3\is_valid_index() Test
--EXTENSIONS--
h3
--FILE--
<?php
var_dump(\H3\is_valid_index(0x85283473fffffff));
var_dump(\H3\is_valid_index(0x115283473fffffff));
var_dump(\H3\is_valid_index(0x255283463fffffff));
var_dump(\H3\is_valid_index(0));
var_dump(\H3\is_valid_index(-1));
?>
--EXPECT--
bool(true)
bool(true)
bool(true)
bool(false)
bool(false)
