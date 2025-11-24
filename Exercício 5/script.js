function confirmarExclusao(event) {
    if (!confirm("Tem certeza que deseja excluir este contato?")) {
        event.preventDefault();
    }
}
