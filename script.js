document.getElementById('abrir-modal').onclick = function() {
  document.getElementById('modal-pedido').style.display = 'block';
};
document.getElementById('fechar-modal').onclick = function() {
  document.getElementById('modal-pedido').style.display = 'none';
};
// Fecha ao clicar fora do conteúdo
window.onclick = function(event) {
  if (event.target == document.getElementById('modal-pedido')) {
    document.getElementById('modal-pedido').style.display = 'none';
  }
};