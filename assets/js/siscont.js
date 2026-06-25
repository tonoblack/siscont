/* siscont.js */
var BASE_URL   = '/siscont';
var ASSETS_URL = '/siscont/assets';

var dtLang = {
  emptyTable:     "Nenhum dado disponivel",
  info:           "Mostrando _START_ a _END_ de _TOTAL_",
  infoEmpty:      "Mostrando 0 a 0 de 0",
  infoFiltered:   "(filtrado de _MAX_)",
  lengthMenu:     "Mostrar _MENU_",
  loadingRecords: "Carregando...",
  processing:     "Processando...",
  search:         "Buscar:",
  zeroRecords:    "Nenhum resultado encontrado",
  paginate: { first:"Primeiro", last:"Ultimo", next:"Proximo", previous:"Anterior" }
};

function confirmarDelete(href, msg) {
  if (typeof Swal !== 'undefined') {
    Swal.fire({
      title: 'Confirmar exclusao',
      text: msg || 'Deseja excluir este registro?',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#d63031',
      cancelButtonColor: '#636e72',
      confirmButtonText: 'Sim, excluir',
      cancelButtonText: 'Cancelar',
      reverseButtons: true
    }).then(function(r) {
      if (r.isConfirmed) window.location.href = href;
    });
  } else {
    if (confirm(msg || 'Confirmar exclusao?')) window.location.href = href;
  }
  return false;
}

$(function () {
  setTimeout(function () { $('.alert-dismissible').fadeOut('slow'); }, 4000);
  $('[data-toggle="tooltip"]').tooltip();
  $(document).on('input', '.money', function () {
    var v = this.value.replace(/\D/g, '');
    if (!v) { this.value = ''; return; }
    v = (parseInt(v) / 100).toFixed(2);
    this.value = v.replace('.', ',').replace(/\B(?=(\d{3})+(?!\d))/g, '.');
  });
});
