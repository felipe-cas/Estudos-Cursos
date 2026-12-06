<?php

const FILE_PATH = "./produtos.txt";
header('Content-Type: application/json; charset=utf-8');

function lerArq() {
	$arq = fopen(FILE_PATH, "r");
	$dados = array();

	if ($arq) {
		while (($linha = fgets($arq)) !== false) {
			$linhaLimpa = trim($linha);

			if (!empty($linhaLimpa)) {
				array_push($dados, explode(";", $linhaLimpa));
			}
		}
		fclose($arq);
	}

	return $dados;
}

function calcDesconto(&$dados) {
	foreach ($dados as $key => [$cat, $nome, $val]) {
		if ($cat == "Eletrônicos") {
			array_push($dados[$key], 15);
			array_push($dados[$key], round(($val*0.85), 2));

		} else if ($cat == "Roupas") {
			array_push($dados[$key], 10);
			array_push($dados[$key], round(($val * 0.9), 2));

		} else {
			array_push($dados[$key], 0);
			array_push($dados[$key], $val);
		}
	}
}


$acao = $_GET['acao'] ?? 0;

switch ($acao) {
	case 'getDados':
		$produtos = lerArq();
		calcDesconto($produtos);
		echo json_encode($produtos);
		break;
	
	default:
		// nothing
		break;
}