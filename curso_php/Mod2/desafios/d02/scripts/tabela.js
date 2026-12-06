var colunasTabela = getColunas();
var ultimo = colunasTabela[colunasTabela.length - 1];
const tabela = document.querySelector("#tabelaPrecos");


function criaTabela(dados) {
	var colunasTabela = getColunas();
	ultimo = colunasTabela[colunasTabela.length - 1];

	if (tabela.children.length != 0) {
		tabela.removeChild(tabela.children[0]);
		tabela.removeChild(tabela.children[0]);

		tabela.appendChild(document.createElement('thead'));
		tabela.appendChild(document.createElement('tbody'));
	}

	tabelaHead = tabela.children[0];
	tabelaBody = tabela.children[1];

	criaHead(colunasTabela);

	dados.forEach((produto) => {
		var linha = criaLinha(colunasTabela, produto);
		tabelaBody.appendChild(linha);
	});
}


function criaHead(config) {
	config.forEach((value) => {
		switch (value) {
			case "categoria":
				var categoria = document.createElement("th");
				categoria.classList.add("classTdCategoria");
				ultimaColuna('categoria', categoria);
				categoria.textContent = "Categoria";
				tabelaHead.appendChild(categoria);
				break;

			case "nome":
				var nome = document.createElement("th");
				nome.classList.add("classTdNomeTitulo");
				ultimaColuna('nome', nome);
				nome.textContent = "Nome";
				tabelaHead.appendChild(nome);
				break;

			case "desconto":
				var desconto = document.createElement("th");
				desconto.classList.add("classTdDesconto");
				ultimaColuna('desconto', desconto);
				desconto.textContent = "Desconto";
				tabelaHead.appendChild(desconto);
				break;

			case "p_ori":
				var p_ori = document.createElement("th");
				p_ori.classList.add("classTdPOriginal");
				ultimaColuna('p_ori', p_ori);
				p_ori.textContent = "P. Original";
				tabelaHead.appendChild(p_ori);
				break;

			case "p_fin":
				var p_fin = document.createElement("th");
				p_fin.classList.add("classTdPFinal");
				ultimaColuna('p_fin', p_fin);
				p_fin.textContent = "P. Final";
				tabelaHead.appendChild(p_fin);
				break;
		}
	})
}


function criaLinha(config, dados) {
	var linha = document.createElement("tr");

	config.forEach((value) => {
		switch (value) {
			case "categoria":
				var categoria = document.createElement("td");
				ultimaColuna('categoria', categoria);
				categoria.classList.add("classTdCategoria");
				categoria.textContent = dados[0];
				linha.appendChild(categoria);
				break;

			case "nome":
				var nome = document.createElement("td");
				nome.classList.add("classTdNome");
				ultimaColuna('nome', nome);
				nome.textContent = dados[1];
				linha.appendChild(nome);
				break;

			case "desconto":
				var desconto = document.createElement("td");
				desconto.classList.add("classTdDesconto");
				ultimaColuna('desconto', desconto);
				desconto.textContent = `${dados[3]}%`;
				linha.appendChild(desconto);
				break;

			case "p_ori":
				var p_ori = document.createElement("td");
				p_ori.classList.add("classTdPOriginal");
				ultimaColuna('p_ori', p_ori);
				p_ori.textContent = `R$${dados[2]}`;
				linha.appendChild(p_ori);
				break

			case "p_fin":
				var p_fin = document.createElement("td");
				p_fin.classList.add("classTdPFinal");
				ultimaColuna('p_fin', p_fin);
				p_fin.textContent = `R$${dados[4]}`;
				linha.appendChild(p_fin);
				break
		}
	})

	return linha;
	
}


function getColunas() {
	var colunas = []
	var inputs = document.querySelectorAll("input[type='checkbox']:checked");

	inputs.forEach((col) => {
		colunas.push(col.value);
	})

	return colunas;
}


function ultimaColuna(value, elemento) {
	if (value == ultimo) {
		elemento.classList.add("classUltimaColuna");
	}
}
