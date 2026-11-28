<?php

echo "Retornando multiplos valores:\n";
function numeros() {
	return [1, 2, 3];
}

[$a, $b, $c] = numeros();
echo "$a - $b - $c\n";



echo "\nFunções de referencia:\n";
$numero = 10;
echo "Numero antes: $numero\n";
function &funcao() {
	global $numero;
	return $numero;
}

$ref = &funcao();
$ref += 5;
echo "Numero depois: $numero\n";