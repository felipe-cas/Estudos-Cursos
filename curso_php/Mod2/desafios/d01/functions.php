<?php

const FILE_PATH = './alunos.txt';


function lerArq() {
	$arq = fopen(FILE_PATH, 'r');
	$dados = array();

	if ($arq) {
		while (($linha = fgets($arq)) !== false) {
			array_push($dados, explode(';', $linha));
		}
	}

	fclose($arq);
	return $dados;
}


function pushDados($nome, $nota) {
	$arq = fopen(FILE_PATH, 'a');

	if ($arq) {
		fwrite($arq, "$nome;$nota\n");
	}

	fclose($arq);
}


function removeReg($aluno) {
	$arq = fopen(FILE_PATH, 'r+');

	if ($arq) {
		while (feof($arq) !== true) {
			// Pega a posição em bytes no inicio da linha
			$pos = ftell($arq);

			// Lê a linha inteira e pega o nome
			$linha = fgets($arq);
			$nome = explode(';', $linha)[0];
			
			if ($nome == $aluno) {
				// Move o cursor para o fim da linha
				fseek($arq, ($pos + strlen($linha)));

				// Pega o resto do conteudo do arquivo
				$resto = stream_get_contents($arq);

				// Volta o cursor para o inicio da linha e sobreescreve
				fseek($arq, $pos);
				fwrite($arq, $resto);

				// Apaga tudo que esta depois do inicio da linha + o tamanho do que foi colado
				ftruncate($arq, ($pos + strlen($resto)));
				break;
			}
		}
	}

	fclose($arq);
}


$aux = $_GET['acao'] ?? 0;
if ($aux == 'remove') {
	removeReg($_GET['reg']);
}