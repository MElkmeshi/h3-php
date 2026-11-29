--TEST--
H3\H3Index::gridRing() Test
--EXTENSIONS--
h3
--FILE--
<?php
$h3 = new \H3\H3Index(0x85283473fffffff);
foreach ($h3->gridRing(1) as $index) {
    var_dump($index->toString());
}
var_dump(count($h3->gridRing(0)));

$pentagon = \H3\H3Index::fromString('821c07fffffffff');
foreach ($pentagon->gridRing(1) as $index) {
    var_dump($index->toString());
}

try {
    $h3->gridRing(-1);
} catch (\H3\H3Exception $e) {
    var_dump($e->getCode() === H3_ERR_CODE_INVALID_ARGUMENT);
}
?>
--EXPECT--
string(15) "8528340bfffffff"
string(15) "85283447fffffff"
string(15) "8528347bfffffff"
string(15) "85283463fffffff"
string(15) "85283477fffffff"
string(15) "8528340ffffffff"
int(1)
string(15) "821c37fffffffff"
string(15) "821c17fffffffff"
string(15) "821c1ffffffffff"
string(15) "821c27fffffffff"
string(15) "821c2ffffffffff"
bool(true)
