<?php

echo "Função padrão:\n";
function somar($a, $b) {
	$soma = $a + $b;
	return $soma;
}

$resultado = somar(2, 3);
echo "$resultado\n\n";



echo "Passagem por referência:\n";
function soma1(&$valor) {
	$valor += 1;
}

soma1($resultado);
echo "$resultado\n\n";



echo "Valores pré-definidos:\n";
function mostraResultado($a = 0) {
	echo "O resultado é $a\n";
}

mostraResultado();
mostraResultado($resultado);



echo "\nArgumentos nomeados:\n";
function contagem($start=0, $end=10, $step=1) {
	for ($start; $start <= $end; $start += $step) {
		echo "$start  ";
	}
	echo "\n";
}

contagem();
contagem(end:20, step:2);



echo "\nNumero variavel de argumentos:\n";
function listar(...$arguments) {
	$cont = 0;
	foreach ($arguments as $value) {
		echo "Arg$cont => $value\n";
		$cont++;
	}
	echo "\n";
}

listar(1, 2, 3);
listar(5, 6, 7, 8, 9);