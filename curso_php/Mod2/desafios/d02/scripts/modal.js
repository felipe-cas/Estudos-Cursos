const BODY = document.body;

function criaModal() {
	var modal = document.createElement("dialog");
	modal.classList.add("modal");

	modal.innerHTML = `
		<div class="divModal">
			<h2>Incluir Produto</h2>
			<form>
				<input type="text" name="nomeProduto" required>
				<input type="number" name="precoProduto" step="0.01" required>
				<select nome="categoriaProduto">
					<option>Eletrônica</option>
					<option>Roupas</option>
					<option>Casa</option>
					<option>Automotivo</option>
					<option>Lazer</option>
					<option>Outros</option>
				</select>
				<div class="divBtns">
					<button type="reset" class="btnModal">Limpar</button>
					<button type="submit" class="btnModal">Incluir</button>
				</div>
			</form>
		</div>
	`;

	BODY.appendChild(modal);
	modal.showModal();
}