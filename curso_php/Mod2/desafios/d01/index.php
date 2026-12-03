<!DOCTYPE html>
<html lang="pt-br">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>DESAFIO 001</title>
	<link rel="stylesheet" type="text/css" href="style.css">
	<?php
		include './functions.php';

		if ($_SERVER['REQUEST_METHOD'] === 'POST') {
			$nome = $_POST['nome'];
			$nota = $_POST['nota'];
			pushDados($nome, $nota);
		}
	?>
</head>
<body>
	<header>
		<h1>Notas de Alunos</h1>
	</header>
	<main>
		<section class="sectionPrincipal">
			<section class="sectionForm">
				<form action="<?=$_SERVER['PHP_SELF']?>" method="POST" class="classForm">
					<fieldset class="classFieldset">
						<input type="text" name="nome" placeholder="Nome do Aluno" required>
					</fieldset>
					<fieldset class="classFieldset">
						<input type="number" name="nota" step="0.1" min='0' max='10' placeholder="Nota do Aluno" required>
					</fieldset>
					<button type="submit" class="classBtn">Registrar</button>
				</form>
			</section>
			<section class="sectionInfos">
				<h2>Regras:</h2>
				<div class="divNotaInfo">
					<p>Nota igual ou maior que 7: <strong>Aprovado</strong></p>
					<div class="classCorNota" style="background-color: var(--aprovado);">
						<!-- COR DA NOTA -->
					</div>
				</div>
				<div class="divNotaInfo">
					<p>Nota menor que 7: <strong>Reprovado</strong></p>
					<div class="classCorNota" style="background-color: var(--reprovado);">
						<!-- COR DA NOTA -->
					</div>
				</div>
			</section>
		</section>
		<section class="sectionSecundaria">
			<table class="classTable">
				<?php
					$dados = lerArq();

					if ($dados) {
						foreach ($dados as [$nome, $nota]) {
							$classe = ($nota >= 7) ? 'linhaAprovado' : 'linhaReprovado';

							echo <<<HTML
								<tr class="$classe">
									<td>$nome</td>
									<td>$nota</td>
								</tr>
							HTML;
						};
					}
				?>
			</table>
		</section>
	</main>
	<footer>
		<p>Made by me... :)</p>
	</footer>
	<script>
		var listAlunos = document.querySelectorAll('.classTable tr');

		for (let aluno of listAlunos) {
			aluno.addEventListener('click', function () {
				var opt = confirm("Excluir registro de:\n" + aluno.children[0].textContent);

				if (opt) {
					removeReg(aluno.children[0].textContent);
					aluno.remove();
				}
			});
		}

		async function removeReg(reg) {
			await fetch(`./functions.php?acao=remove&reg=${reg}`);
		}
	</script>
</body>
</html>
