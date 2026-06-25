<?php
defined('APP_NAME') or die('Acesso negado.');
$pageTitle    = 'Dashboard';
$_is_admin    = isAdmin() ? 'true' : 'false';
$_saldo_atual = (float)($totais['saldo'] ?? 0);
$_base        = BASE_URL;
ob_start();
?>

<!-- CARDS -->
<div class="row mb-3">
  <div class="col-md-4">
    <div class="info-box bg-success">
      <span class="info-box-icon"><i class="fas fa-arrow-up"></i></span>
      <div class="info-box-content">
        <span class="info-box-text">Total Créditos</span>
        <span class="info-box-number" id="card-credito"><?= moeda($totais['total_credito']) ?></span>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="info-box bg-danger">
      <span class="info-box-icon"><i class="fas fa-arrow-down"></i></span>
      <div class="info-box-content">
        <span class="info-box-text">Total Débitos</span>
        <span class="info-box-number" id="card-debito"><?= moeda($totais['total_debito']) ?></span>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="info-box <?= $_saldo_atual >= 0 ? 'bg-primary' : 'bg-warning' ?>" id="card-saldo-box">
      <span class="info-box-icon"><i class="fas fa-wallet"></i></span>
      <div class="info-box-content">
        <span class="info-box-text">Saldo Geral</span>
        <span class="info-box-number" id="card-saldo"><?= moeda($_saldo_atual) ?></span>
      </div>
    </div>
  </div>
</div>

<!-- PREVIEW SALDO -->
<div id="preview-saldo" class="alert d-none mb-3" style="font-size:15px;font-weight:600;border-radius:8px;">
  <i class="fas fa-calculator mr-2"></i>
  Saldo após lançamento: <span id="preview-valor"></span>
</div>

<!-- FORMULÁRIO -->
<div class="card card-outline card-success mb-4">
  <div class="card-header">
    <h3 class="card-title"><i class="fas fa-plus-circle mr-2"></i>Novo Lançamento</h3>
  </div>
  <div class="card-body">
    <div class="form-row align-items-end">

      <div class="form-group col-md-2">
        <label>Categoria *</label>
        <div class="input-group">
          <input type="text" id="f-categoria" class="form-control" placeholder="Categoria..."
                 autocomplete="off" list="lista-cats">
          <datalist id="lista-cats">
            <?php foreach ($categorias as $c): ?>
            <option value="<?= htmlspecialchars($c['nome']) ?>">
            <?php endforeach; ?>
          </datalist>
          <div class="input-group-append">
            <button type="button" id="btn-add-cat" class="btn btn-outline-secondary" title="Criar categoria">
              <i class="fas fa-plus"></i>
            </button>
          </div>
        </div>
      </div>

      <div class="form-group col-md-3">
        <label>Descrição *</label>
        <input type="text" id="f-descricao" class="form-control" placeholder="Descrição do lançamento..." maxlength="255">
      </div>

      <div class="form-group col-md-2">
        <label>Valor (R$) *</label>
        <input type="text" id="f-valor" class="form-control" placeholder="0,00">
      </div>

      <div class="form-group col-md-2">
        <label>Tipo *</label>
        <div class="d-flex" style="gap:6px;">
          <button type="button" id="btn-credito" class="btn btn-tipo flex-fill" data-tipo="credito">
            <i class="fas fa-arrow-up mr-1"></i>Crédito
          </button>
          <button type="button" id="btn-debito" class="btn btn-tipo flex-fill" data-tipo="debito">
            <i class="fas fa-arrow-down mr-1"></i>Débito
          </button>
        </div>
      </div>

      <div class="form-group col-md-2">
        <label>Data *</label>
        <input type="date" id="f-data" class="form-control" value="<?= date('Y-m-d') ?>">
      </div>

      <div class="form-group col-md-1">
        <label>&nbsp;</label>
        <button type="button" id="btn-salvar" class="btn btn-success btn-block">
          <i class="fas fa-save"></i>
        </button>
      </div>

    </div>
  </div>
</div>

<!-- BUSCADOR -->
<div class="card card-outline card-secondary mb-2">
  <div class="card-body py-2">
    <div class="form-row align-items-end mb-0">
      <div class="form-group col-md-3 mb-0">
        <input type="text" id="b-busca" class="form-control form-control-sm" placeholder="Buscar descrição ou valor...">
      </div>
      <div class="form-group col-md-2 mb-0">
        <input type="text" id="b-cat" class="form-control form-control-sm" placeholder="Categoria..." list="lista-cats-busca">
        <datalist id="lista-cats-busca">
          <?php foreach ($categorias as $c): ?>
          <option value="<?= htmlspecialchars($c['nome']) ?>">
          <?php endforeach; ?>
        </datalist>
      </div>
      <div class="form-group col-md-2 mb-0">
        <input type="date" id="b-data-ini" class="form-control form-control-sm">
      </div>
      <div class="form-group col-md-2 mb-0">
        <input type="date" id="b-data-fim" class="form-control form-control-sm">
      </div>
      <div class="form-group col-md-2 mb-0">
        <div class="d-flex" style="gap:4px;">
          <button type="button" class="btn btn-sm btn-outline-secondary flex-fill btn-tipo-filtro active" data-tipo="">Todos</button>
          <button type="button" class="btn btn-sm btn-outline-success  flex-fill btn-tipo-filtro" data-tipo="credito"><i class="fas fa-arrow-up"></i></button>
          <button type="button" class="btn btn-sm btn-outline-danger   flex-fill btn-tipo-filtro" data-tipo="debito"><i class="fas fa-arrow-down"></i></button>
        </div>
      </div>
      <div class="form-group col-md-1 mb-0">
        <button type="button" id="b-limpar" class="btn btn-sm btn-secondary btn-block">
          <i class="fas fa-times"></i>
        </button>
      </div>
    </div>
  </div>
</div>

<!-- LISTA -->
<div class="card card-outline card-primary">
  <div class="card-header">
    <h3 class="card-title"><i class="fas fa-list mr-2"></i>Movimentações</h3>
    <div class="card-tools">
      <span class="badge badge-secondary" id="total-registros">—</span>
    </div>
  </div>
  <div class="card-body p-0">
    <div id="lista-movs">
      <div class="text-center py-5 text-muted">
        <i class="fas fa-spinner fa-spin fa-2x mb-2"></i><br>Carregando...
      </div>
    </div>
    <div class="d-flex justify-content-between align-items-center px-3 py-2 border-top" id="paginacao-wrap">
      <div id="pag-info" class="text-muted" style="font-size:12px;"></div>
      <div id="paginacao" class="d-flex" style="gap:4px;"></div>
    </div>
  </div>
</div>

<!-- MODAL EDITAR -->
<div class="modal fade" id="modalEditar">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title"><i class="fas fa-edit mr-2"></i>Editar Lançamento</h5>
        <button type="button" class="close" data-dismiss="modal"><span style="color:#fff;">&times;</span></button>
      </div>
      <div class="modal-body">
        <input type="hidden" id="e-id">
        <div class="form-row">
          <div class="form-group col-md-3">
            <label>Categoria *</label>
            <input type="text" id="e-categoria" class="form-control" list="lista-cats-edit" autocomplete="off">
            <datalist id="lista-cats-edit">
              <?php foreach ($categorias as $c): ?>
              <option value="<?= htmlspecialchars($c['nome']) ?>">
              <?php endforeach; ?>
            </datalist>
          </div>
          <div class="form-group col-md-4">
            <label>Descrição *</label>
            <input type="text" id="e-descricao" class="form-control" maxlength="255">
          </div>
          <div class="form-group col-md-2">
            <label>Valor (R$) *</label>
            <input type="text" id="e-valor" class="form-control" placeholder="0,00">
          </div>
          <div class="form-group col-md-3">
            <label>Data *</label>
            <input type="date" id="e-data" class="form-control">
          </div>
        </div>
        <div class="form-group">
          <label>Tipo *</label>
          <div class="d-flex" style="gap:8px;">
            <button type="button" id="e-btn-credito" class="btn btn-tipo" data-tipo="credito">
              <i class="fas fa-arrow-up mr-1"></i>Crédito (Entrada)
            </button>
            <button type="button" id="e-btn-debito" class="btn btn-tipo" data-tipo="debito">
              <i class="fas fa-arrow-down mr-1"></i>Débito (Saída)
            </button>
          </div>
          <input type="hidden" id="e-tipo">
        </div>
        <div class="form-group">
          <label>Observação</label>
          <textarea id="e-observacao" class="form-control" rows="2"></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
        <button type="button" id="btn-atualizar" class="btn btn-warning">
          <i class="fas fa-save mr-1"></i>Salvar Alterações
        </button>
      </div>
    </div>
  </div>
</div>

<?php $content = ob_get_clean(); ?>

<?php ob_start(); ?>
<script>
(function(){
"use strict";

var BASE_URL        = "<?= $_base ?>";
var tipoSelecionado = "";
var tipoEditando    = "";
var paginaAtual     = 1;
var filtroTipo      = "";
var saldoAtual      = <?= $_saldo_atual ?>;
var isAdmin         = <?= $_is_admin ?>;

/* Máscara monetária */
function mascaraMoney(el){
  el.addEventListener("input", function(){
    var v = this.value.replace(/\D/g,"");
    if(!v){ this.value=""; atualizarPreview(); return; }
    v = (parseInt(v)/100).toFixed(2);
    this.value = v.replace(".",",").replace(/\B(?=(\d{3})+(?!\d))/g,".");
    atualizarPreview();
  });
}
mascaraMoney(document.getElementById("f-valor"));
mascaraMoney(document.getElementById("e-valor"));

/* Botões tipo */
document.querySelectorAll(".btn-tipo").forEach(function(btn){
  btn.addEventListener("click", function(){
    var tipo    = this.dataset.tipo;
    var editar  = this.id.startsWith("e-");
    if(!editar){
      tipoSelecionado = tipo;
      document.getElementById("btn-credito").classList.toggle("ativo-credito", tipo==="credito");
      document.getElementById("btn-debito").classList.toggle("ativo-debito",   tipo==="debito");
      document.getElementById("btn-credito").classList.toggle("inativo-tipo",  tipo==="debito");
      document.getElementById("btn-debito").classList.toggle("inativo-tipo",   tipo==="credito");
      atualizarPreview();
    } else {
      tipoEditando = tipo;
      document.getElementById("e-tipo").value = tipo;
      document.getElementById("e-btn-credito").classList.toggle("ativo-credito", tipo==="credito");
      document.getElementById("e-btn-debito").classList.toggle("ativo-debito",   tipo==="debito");
      document.getElementById("e-btn-credito").classList.toggle("inativo-tipo",  tipo==="debito");
      document.getElementById("e-btn-debito").classList.toggle("inativo-tipo",   tipo==="credito");
    }
  });
});

/* Preview saldo */
function parseMoney(s){
  return parseFloat((s||"0").replace(/\./g,"").replace(",","."))||0;
}
function atualizarPreview(){
  var val  = parseMoney(document.getElementById("f-valor").value);
  var prev = document.getElementById("preview-saldo");
  if(!val||!tipoSelecionado){ prev.classList.add("d-none"); return; }
  var novo = tipoSelecionado==="credito" ? saldoAtual+val : saldoAtual-val;
  prev.className = "alert mb-3 "+(novo>=0?"alert-success":"alert-danger");
  document.getElementById("preview-valor").textContent =
    "R$ "+Math.abs(novo).toLocaleString("pt-BR",{minimumFractionDigits:2})+(novo<0?" (negativo)":"");
  prev.classList.remove("d-none");
}

/* Botão + categoria */
document.getElementById("btn-add-cat").addEventListener("click", function(e){ e.preventDefault(); e.stopPropagation();
  var nome = document.getElementById("f-categoria").value.trim();
  if(!nome){
    Swal.fire({icon:"warning",title:"Atenção",text:"Digite o nome da categoria antes de clicar em +.",confirmButtonColor:"#00b894"});
    return;
  }
  var btn = this;
  btn.disabled = true;

  var fd = new FormData();
  fd.append("nome", nome);

  fetch(BASE_URL+"/index.php?page=categorias_ajax&action=criarAjax",{method:"POST",body:fd})
    .then(function(r){ return r.json(); })
    .then(function(d){
      if(d.erro){ Swal.fire({icon:"error",title:"Erro",text:d.erro}); return; }
      if(d.ja_existe){
        Swal.fire({icon:"info",title:"Já existe",text:"A categoria ja esta cadastrada.",confirmButtonColor:"#0984e3"});
      } else {
        ["lista-cats","lista-cats-busca","lista-cats-edit"].forEach(function(id){
          var dl = document.getElementById(id);
          if(dl){ var o=document.createElement("option"); o.value=d.nome; dl.appendChild(o); }
        });
        Swal.fire({icon:"success",title:"Criada!",text:"Categoria criada com sucesso.",timer:1500,showConfirmButton:false});
      }
    })
    .catch(function(){ Swal.fire({icon:"error",title:"Erro",text:"Nao foi possivel criar a categoria."}); })
    .finally(function(){ btn.disabled=false; });
});

/* Salvar lançamento */
document.getElementById("btn-salvar").addEventListener("click", function(){
  var cat  = document.getElementById("f-categoria").value.trim();
  var desc = document.getElementById("f-descricao").value.trim();
  var val  = document.getElementById("f-valor").value.trim();
  var data = document.getElementById("f-data").value;

  if(!cat||!desc||!val||!tipoSelecionado){
    Swal.fire({icon:"warning",title:"Campos obrigatorios",text:"Preencha categoria, descricao, valor e selecione Entrada ou Saida.",confirmButtonColor:"#00b894"});
    return;
  }

  var btn = this;
  btn.disabled = true;

  var fd = new FormData();
  fd.append("categoria", cat);
  fd.append("descricao", desc);
  fd.append("valor", val);
  fd.append("tipo", tipoSelecionado);
  fd.append("data_mov", data);

  fetch(BASE_URL+"/index.php?page=dashboard&action=salvar",{method:"POST",body:fd})
    .then(function(r){ return r.json(); })
    .then(function(d){
      if(d.erro){ Swal.fire({icon:"error",title:"Erro",text:d.erro}); return; }
      document.getElementById("f-categoria").value = "";
      document.getElementById("f-descricao").value = "";
      document.getElementById("f-valor").value     = "";
      tipoSelecionado = "";
      document.getElementById("btn-credito").className = "btn btn-tipo flex-fill";
      document.getElementById("btn-debito").className  = "btn btn-tipo flex-fill";
      document.getElementById("preview-saldo").classList.add("d-none");
      atualizarCards(d.totais);
      carregarMovs(1);
    })
    .catch(function(){ Swal.fire({icon:"error",title:"Erro",text:"Erro ao salvar."}); })
    .finally(function(){ btn.disabled=false; });
});

/* Atualizar cards */
function atualizarCards(t){
  saldoAtual = parseFloat(t.saldo)||0;
  function fmt(v){ return "R$ "+Math.abs(parseFloat(v)||0).toLocaleString("pt-BR",{minimumFractionDigits:2}); }
  document.getElementById("card-credito").textContent = fmt(t.total_credito);
  document.getElementById("card-debito").textContent  = fmt(t.total_debito);
  document.getElementById("card-saldo").textContent   = fmt(t.saldo)+(saldoAtual<0?" (neg.)":"");
  var box = document.getElementById("card-saldo-box");
  box.className = box.className.replace(/bg-\w+/,"")+(saldoAtual>=0?" bg-primary":" bg-warning");
}

/* Carregar lista */
function carregarMovs(pag){
  paginaAtual = pag||1;
  var url = BASE_URL+"/index.php?page=dashboard&action=listar"
    +"&pagina="+paginaAtual
    +"&busca="+encodeURIComponent(document.getElementById("b-busca").value)
    +"&cat="+encodeURIComponent(document.getElementById("b-cat").value)
    +"&data_ini="+document.getElementById("b-data-ini").value
    +"&data_fim="+document.getElementById("b-data-fim").value
    +"&tipo="+filtroTipo;

  document.getElementById("lista-movs").innerHTML =
    "<div class=\"text-center py-4 text-muted\"><i class=\"fas fa-spinner fa-spin fa-lg\"></i></div>";

  fetch(url)
    .then(function(r){ return r.json(); })
    .then(function(d){ renderLista(d); })
    .catch(function(){
      document.getElementById("lista-movs").innerHTML =
        "<div class=\"text-center py-4 text-danger\">Erro ao carregar.</div>";
    });
}

function esc(s){
  return String(s||"").replace(/&/g,"&amp;").replace(/</g,"&lt;").replace(/>/g,"&gt;").replace(/"/g,"&quot;");
}

function renderLista(d){
  document.getElementById("total-registros").textContent = d.total+" registro"+(d.total!==1?"s":"");

  if(!d.movs||!d.movs.length){
    document.getElementById("lista-movs").innerHTML =
      "<div class=\"text-center py-5 text-muted\"><i class=\"fas fa-inbox fa-2x mb-2\"></i><br>Nenhuma movimentacao encontrada.</div>";
    document.getElementById("pag-info").textContent = "";
    document.getElementById("paginacao").innerHTML  = "";
    return;
  }

  var h = "<table class=\"table table-sm mb-0\"><thead><tr>"
    +"<th style=\"width:95px\">Data</th><th>Categoria</th><th>Descricao</th>"
    +"<th style=\"width:110px\" class=\"text-success\">Credito</th>"
    +"<th style=\"width:110px\" class=\"text-danger\">Debito</th>"
    +"<th style=\"width:120px\">Saldo</th>"
    +"<th style=\"width:90px\">Por</th>";
  if(isAdmin) h += "<th style=\"width:70px\">Acoes</th>";
  h += "</tr></thead><tbody>";

  d.movs.forEach(function(m){
    var cred  = m.tipo==="credito";
    var dt    = m.data_mov.split("-").reverse().join("/");
    var saldo = parseFloat(m.saldo_acumulado)||0;
    var val   = "R$ "+parseFloat(m.valor).toLocaleString("pt-BR",{minimumFractionDigits:2});
    h += "<tr class=\""+( cred?"row-credito":"row-debito")+"\">"; 
    h += "<td><small>"+dt+"</small></td>";
    h += "<td><span class=\"badge-cat\">"+esc(m.categoria)+"</span></td>";
    h += "<td>"+esc(m.descricao)+"</td>";
    h += "<td class=\"font-weight-bold text-success\">"+(cred?val:"")+"</td>";
    h += "<td class=\"font-weight-bold text-danger\">"+(cred?"":val)+"</td>";
    h += "<td style=\"font-size:12px;\">"
      +"<span style=\"display:block;font-size:9px;opacity:0.5;line-height:1;\">saldo</span>"
      +"<span class=\"font-weight-bold "+(saldo>=0?"text-primary":"text-danger")+"\">"
      +"R$ "+Math.abs(saldo).toLocaleString("pt-BR",{minimumFractionDigits:2})
      +(saldo<0?" <small>(neg)</small>":"")
      +"</span></td>";
    h += "<td><small class=\"text-muted\">"+esc(m.usuario_nome)+"</small></td>";
    if(isAdmin){
      h += "<td>"
        +"<button class=\"btn btn-xs btn-warning mr-1 btn-editar\" data-id=\""+m.id+"\"><i class=\"fas fa-edit\"></i></button>"
        +"<button class=\"btn btn-xs btn-danger btn-excluir\" data-id=\""+m.id+"\" data-desc=\""+esc(m.descricao)+"\"><i class=\"fas fa-trash\"></i></button>"
        +"</td>";
    }
    h += "</tr>";
  });
  h += "</tbody></table>";
  document.getElementById("lista-movs").innerHTML = h;

  var ini = (d.pagina-1)*d.por_pag+1;
  var fim = Math.min(d.pagina*d.por_pag, d.total);
  document.getElementById("pag-info").textContent = "Mostrando "+ini+"-"+fim+" de "+d.total;

  var pag = "";
  for(var i=1;i<=d.total_pag;i++){
    pag += "<button class=\"btn btn-xs "+(i===d.pagina?"btn-primary":"btn-outline-secondary")+" btn-pag\" data-pag=\""+i+"\">"+i+"</button>";
  }
  document.getElementById("paginacao").innerHTML = pag;
}

/* Filtros */
var _timer;
["b-busca","b-cat"].forEach(function(id){
  document.getElementById(id).addEventListener("input",function(){
    clearTimeout(_timer); _timer=setTimeout(function(){ carregarMovs(1); },350);
  });
});
["b-data-ini","b-data-fim"].forEach(function(id){
  document.getElementById(id).addEventListener("change",function(){ carregarMovs(1); });
});

document.querySelectorAll(".btn-tipo-filtro").forEach(function(btn){
  btn.addEventListener("click",function(){
    filtroTipo = this.dataset.tipo;
    document.querySelectorAll(".btn-tipo-filtro").forEach(function(b){ b.classList.remove("active"); });
    this.classList.add("active");
    carregarMovs(1);
  });
});

document.getElementById("b-limpar").addEventListener("click",function(){
  document.getElementById("b-busca").value    = "";
  document.getElementById("b-cat").value      = "";
  document.getElementById("b-data-ini").value = "";
  document.getElementById("b-data-fim").value = "";
  filtroTipo = "";
  document.querySelectorAll(".btn-tipo-filtro").forEach(function(b){ b.classList.remove("active"); });
  document.querySelector(".btn-tipo-filtro[data-tipo=\"\"]").classList.add("active");
  carregarMovs(1);
});

/* Cliques na lista */
document.getElementById("lista-movs").addEventListener("click",function(e){
  var be = e.target.closest(".btn-editar");
  var bd = e.target.closest(".btn-excluir");
  if(be) abrirEditar(be.dataset.id);
  if(bd){
    Swal.fire({
      title:"Confirmar exclusao",
      text:"Excluir o lancamento \""+bd.dataset.desc+"\"?",
      icon:"warning",
      showCancelButton:true,
      confirmButtonColor:"#d63031",
      cancelButtonColor:"#636e72",
      confirmButtonText:"Sim, excluir",
      cancelButtonText:"Cancelar"
    }).then(function(r){ if(r.isConfirmed) excluir(bd.dataset.id); });
  }
});

document.getElementById("paginacao").addEventListener("click",function(e){
  var b = e.target.closest(".btn-pag");
  if(b) carregarMovs(parseInt(b.dataset.pag));
});

/* Editar */
function abrirEditar(id){
  fetch(BASE_URL+"/index.php?page=dashboard&action=buscar&id="+id)
    .then(function(r){ return r.json(); })
    .then(function(m){
      document.getElementById("e-id").value         = m.id;
      document.getElementById("e-categoria").value  = m.categoria;
      document.getElementById("e-descricao").value  = m.descricao;
      document.getElementById("e-valor").value      = parseFloat(m.valor).toLocaleString("pt-BR",{minimumFractionDigits:2});
      document.getElementById("e-data").value       = m.data_mov;
      document.getElementById("e-observacao").value = m.observacao||"";
      tipoEditando = m.tipo;
      document.getElementById("e-tipo").value = m.tipo;
      document.getElementById("e-btn-credito").classList.toggle("ativo-credito", m.tipo==="credito");
      document.getElementById("e-btn-debito").classList.toggle("ativo-debito",   m.tipo==="debito");
      document.getElementById("e-btn-credito").classList.toggle("inativo-tipo",  m.tipo==="debito");
      document.getElementById("e-btn-debito").classList.toggle("inativo-tipo",   m.tipo==="credito");
      $("#modalEditar").modal("show");
    });
}

document.getElementById("btn-atualizar").addEventListener("click",function(){
  var fd = new FormData();
  fd.append("id",         document.getElementById("e-id").value);
  fd.append("categoria",  document.getElementById("e-categoria").value.trim());
  fd.append("descricao",  document.getElementById("e-descricao").value.trim());
  fd.append("valor",      document.getElementById("e-valor").value);
  fd.append("tipo",       tipoEditando);
  fd.append("data_mov",   document.getElementById("e-data").value);
  fd.append("observacao", document.getElementById("e-observacao").value);

  if(!fd.get("categoria")||!fd.get("descricao")||!fd.get("valor")||!tipoEditando){
    Swal.fire({icon:"warning",title:"Campos obrigatorios",text:"Preencha todos os campos."});
    return;
  }

  fetch(BASE_URL+"/index.php?page=dashboard&action=atualizar",{method:"POST",body:fd})
    .then(function(r){ return r.json(); })
    .then(function(d){
      if(d.erro){ Swal.fire({icon:"error",title:"Erro",text:d.erro}); return; }
      $("#modalEditar").modal("hide");
      atualizarCards(d.totais);
      carregarMovs(paginaAtual);
    })
    .catch(function(){ Swal.fire({icon:"error",title:"Erro",text:"Erro ao atualizar."}); });
});

/* Excluir */
function excluir(id){
  fetch(BASE_URL+"/index.php?page=dashboard&action=excluir&id="+id)
    .then(function(r){ return r.json(); })
    .then(function(d){
      if(d.erro){ Swal.fire({icon:"error",title:"Erro",text:d.erro}); return; }
      atualizarCards(d.totais);
      carregarMovs(paginaAtual);
    });
}

/* Iniciar */
carregarMovs(1);

})();
</script>
<?php $extraJs = ob_get_clean(); ?>
<?php require __DIR__ . '/../layout.php'; ?>
