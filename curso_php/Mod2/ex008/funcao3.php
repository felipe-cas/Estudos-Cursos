<?php

// Função variavel
function variavel() {
	echo "Função variavel chamada!\n";
}

$var1 = 'variavel';
$var1();



// Função anonima
$var2 = function () {
	echo "Função anonima chamada!\n";
};
$var2();



// Função de seta
$var3 = fn() => "Função de seta chamada!\n";
echo $var3();


// Função de seta de retorno por referencia (que nojo)
$num = 10;
$fun = fn&(&$x) => $x;
$ref = &$fun($num);
$ref++;
echo "$num";