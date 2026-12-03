<!DOCTYPE html>
<html lang="pt-br">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Aula 02</title>
	<style>
		*{
			box-sizing: border-box;
		}
		body{
			display: grid;
			grid-template-rows: auto 1fr;
			padding: 10px;
			min-height: 100vh;
		}

		header{
			display: flex;
			justify-content: center;
			align-items: center;
		}

		main{
			display: grid;
			grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
		}

		.upload form{
			display: grid;
			grid-template: 1fr 3fr / 1fr 1fr;
			justify-items: start;
			align-items: start;
		}

		.upload form p{
			grid-column: 1 / -1;
			justify-self: center;
		}

		.dados{
			display: flex;
			flex-flow: column nowrap;
			justify-content: space-around;
			overflow-wrap: break-word;
			word-break: break-word;
		}

		.dados pre{
			max-width: 100%;
			white-space: pre-wrap;
			word-break: break-all;
		}

		input[type="file"]{
			max-width: 100%;
		}
	</style>
</head>
	<?php
		const PATH_DEST = './uploads/';
		$status = 0;
	?>
<body>
	<header>
		<h1>Upload de Arquivos PHP</h1>
	</header>
	<main>
		<section class="upload">
			<form action="" method="POST" enctype="multipart/form-data">
				<p>Faça o upload do seu arquivo aqui...</p>
				<input type="file" name="arquivo">
				<button type="submit">Enviar</button>
			</form>
			<?php
				$arq = $_FILES['arquivo'] ?? Null;

				//print_r($arq);
				if (isset($arq)) {
					$tmpName = $arq['tmp_name'];
					$oriName = basename($arq['name']);
					$finalPath = PATH_DEST . $oriName;

					$status = move_uploaded_file($tmpName, $finalPath);

					if ($status) {
						echo "<p>Arquivo movido com sucesso!</p>";
					} else {
						echo "<p>Erro ao enviar arquivo!</p>";
					}
				}
			?>
		</section>
		<section class="dados">
			<?php
				// código php dados da $arq
				if ($status) {
					echo "<h2>Array do \$_FILES</h2>";
					echo "<pre>";
					print_r($_FILES);
					echo "</pre>";
					echo "<br>";
					echo "<h2>Array do arquivo</h2>";
					echo "<pre>";
					print_r($arq);
					echo "</pre>";
				}
			?>
		</section>
	</main>
</body>
</html>