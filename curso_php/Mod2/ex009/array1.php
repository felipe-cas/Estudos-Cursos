<?php

$arr = array("a", "b", "c", "d", "e");
print_r($arr);


echo "\n\narray_push() // adiciona no fim do array\n";
array_push($arr, "f");
print_arr($arr);


echo "\n\narray_pop() // remove no fim do array\n";
array_pop($arr);
print_arr($arr);


echo "\n\narray_reverse() // retorna o array na posição invertida\n";
print_arr(array_reverse($arr));


echo "\n\narray_key() // retorna apenas as chaves do array\n";
foreach (array_keys($arr) as $key) {
	echo "$key  ";
}
echo "\n";


echo "\n\narray_values // retorna apenas os valores de um array\n";
foreach (array_values($arr) as $value) {
	echo "$value  ";
}
echo "\n";


echo "\n\narray_key_exists() // verifica se uma chave/index existe no array\n";
echo "array_key_exists(3, \$arr) -> " . array_key_exists(3, $arr) . "\n";
echo "array_key_exists(9, \$arr) -> " . array_key_exists(9, $arr) . "\n";


echo "\n\nin_array() // verifica se um valor existe no array\n";
echo "in_array('c', \$arr) -> " . in_array("c", $arr) . "\n";
echo "in_array('j', \$arr) -> " . in_array("j", $arr) . "\n";


echo "\n\nunset() // elimina um elemento o array, ou o proprio array (ainda reordena ele)\n";
echo "unset(\$arr[3])\n";
unset($arr[3]);
print_arr($arr);

echo "\nunset(\$arr) // elimina o array todo\n";
unset($arr);
echo "var_dump(\$arr) -> " . isset($arr) . "\n";



function print_arr($array) {
	foreach ($array as $key => $value) {
		echo "[$key]$value  ";
	}
	echo "\n";
}