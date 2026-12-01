<?php

$arr = [1, 2, 3];

echo "Destribindo arrays\n";

[$a, $b, $c] = $arr;
echo "$a, $b, $c";


echo "\n\nIgnorando elementos\n";
[, , $a] = $arr;
echo "$a";


echo "\n\nDistribuir elementos especificos (Chave/index)\n";
[1 => $a] = $arr;
echo "$a";


echo "\n\nEspalhando array coma diretiva ...\n";
echo "Sem a diretiva:\n";
$arr2 = [0, $arr];
print_r($arr2);

unset($arr2);

echo "\n\nCom a diretiva:\n";
$arr2 = [0, ...$arr];
print_r($arr2);
