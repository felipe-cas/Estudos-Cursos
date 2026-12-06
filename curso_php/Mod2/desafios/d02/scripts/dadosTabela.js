async function getDados() {
	var response = await fetch("../functions.php?acao=getDados");

	if (!response.ok){
		console.log(`[ERRO] Http: ${response.status}`);
		return [];

	} else {
		var dados = await response.json();
		return await dados;
	}
}