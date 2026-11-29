--TEST--
H3\H3Index::getIndexDigit() Test
--EXTENSIONS--
h3
--FILE--
<?php
$h3 = new \H3\H3Index(0x85283473fffffff);
$digits = [];
for ($res = 1; $res <= 5; $res++) {
    $digits[] = $h3->getIndexDigit($res);
}
var_dump(implode(',', $digits));

try {
    $h3->getIndexDigit(16);
} catch (\H3\H3Exception $e) {
    var_dump($e->getCode() === H3_ERR_CODE_INVALID_RES);
}
?>
--EXPECT--
string(9) "0,6,4,3,4"
bool(true)
