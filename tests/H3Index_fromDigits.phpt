--TEST--
H3\H3Index::fromDigits() Test
--EXTENSIONS--
h3
--FILE--
<?php
var_dump(\H3\H3Index::fromDigits(5, 20, [0, 6, 4, 3, 4])->toString());
var_dump(\H3\H3Index::fromDigits(0, 4, [])->toString());

$invalid = [
    [5, 20, [0, 1, 2]],
    [2, 200, [0, 0]],
    [2, 20, [7, 0]],
    [2, 20, ['a', 1]],
    [16, 20, []],
    [2, 4, [1, 0]],
];

foreach ($invalid as [$res, $baseCell, $digits]) {
    try {
        \H3\H3Index::fromDigits($res, $baseCell, $digits);
        var_dump(true);
    } catch (\H3\H3Exception $e) {
        var_dump($e->getCode());
    }
}
?>
--EXPECT--
string(15) "85283473fffffff"
string(15) "8009fffffffffff"
int(8)
int(2)
int(2)
int(8)
int(1)
int(2)
