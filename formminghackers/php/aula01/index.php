<!DOCTYPE html>
<html lang="pt-br">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>PHP BASICO</title>
</head>
<style>
	body{
		display: grid;
		grid-template-rows: 2fr 5fr;
	}

	header{
		display: flex;
		justify-content: center;
		align-items: center;
	}

	main{
		display: grid;
		grid-template-rows: 3fr 2fr;
	}

	main form{
		display: flex;
		flex-flow: column nowrap;
		justify-content: center;
		align-items: center;
		gap: 20px;
	}

	main p{
		text-align: center;
	}
</style>

<body>
	<header>
		<h1>Basico de PHP</h1>
	</header>
	<main>
		<form action="" method="GET">
			<input type="text" name="nome" placeholder="Seu nome aqui..." required>
			<button type="submit">Enviar</button>
		</form>
		<?php
			$nome = $_GET['nome'] ?? Null;

			if (isset($nome)) {
				echo <<<HTML
					<p>Hola $nome, bienvenido a mi programa!</p>
				HTML;
			}
		?>
	</main>
</body>
</html>