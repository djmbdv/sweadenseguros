<!DOCTYPE html>
<html>
<head>
<!-- Font Awesome -->
<link
  href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"
  rel="stylesheet"
/>
<!-- Google Fonts -->
<link
  href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700&display=swap"
  rel="stylesheet"
/>
<!-- MDB -->
<link
  href="/css/mdb.min.css"
  rel="stylesheet"
/>
<style>
:root {
  --app-bg: #f4f7fb;
  --panel-bg: #ffffff;
  --panel-border: #d7e1ec;
  --panel-shadow: 0 10px 24px rgba(16, 42, 67, 0.05);
  --text-soft: #6b7a90;
  --brand: #0d6efd;
  --brand-deep: #123d74;
  --brand-soft: #edf4ff;
}

body {
  background:
    radial-gradient(circle at top left, rgba(13, 110, 253, 0.08), transparent 26%),
    linear-gradient(180deg, #f8fbff 0%, var(--app-bg) 100%);
}

.app-shell {
  padding: 0 12px 16px;
}

.topbar {
  background: var(--brand-deep);
  box-shadow: 0 6px 16px rgba(7, 28, 58, 0.12);
  padding-top: 0;
  padding-bottom: 0;
}

.topbar .container-fluid {
  padding-top: 0;
  padding-bottom: 0;
}

.topbar .navbar-brand {
  display: flex;
  align-items: center;
  gap: 10px;
  margin-left: -6px;
  padding-top: 0;
  padding-bottom: 0;
  margin-top: 0;
  margin-bottom: 0;
}

.topbar .navbar-brand img {
  height: 60px;
  width: 60px;
  object-fit: contain;
  border-radius: 8px;
  display: block;
}

.brand-copy {
  display: flex;
  flex-direction: column;
  gap: 2px;
  color: #fff;
}

.brand-copy strong {
  font-size: 1.08rem;
  line-height: 1.1;
}

.brand-copy span {
  display: none;
}

.gp {
  border: 1px solid #e8eef5;
  border-radius: 8px;
  margin-bottom: 10px;
  padding: 12px 10px 0;
  background: var(--panel-bg);
  box-shadow: none;
}

.history-panel,
.content-panel {
  background: var(--panel-bg);
  border: 1px solid var(--panel-border);
  border-radius: 10px;
  box-shadow: var(--panel-shadow);
}

.history-panel {
  padding: 14px 12px;
  position: sticky;
  top: 18px;
}

.history-panel h2,
.content-header h2 {
  margin: 0;
  font-weight: 700;
  color: #2e3d50;
}

.history-panel h2 {
  font-size: 1.4rem;
}

.history-subtitle {
  display: none;
}

.history-new-link {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  margin-bottom: 10px;
  font-weight: 600;
  font-size: 0.9rem;
  text-decoration: none;
}

.history-toolbar {
  display: flex;
  flex-direction: column;
  gap: 8px;
  margin-bottom: 10px;
}

.history-search {
  width: 100%;
  min-height: 34px;
  border: 1px solid #d8e1ec;
  border-radius: 6px;
  padding: 0 10px;
  font-size: 0.82rem;
  color: #304256;
  background: #fff;
}

.history-search:focus {
  outline: none;
  border-color: #9fb9da;
}

.history-meta {
  font-size: 0.75rem;
  color: var(--text-soft);
}

.history-empty {
  padding: 12px 6px;
  font-size: 0.8rem;
  color: var(--text-soft);
  text-align: left;
}

.history-list {
  display: flex;
  flex-direction: column;
  gap: 6px;
}

.history-item a {
  display: block;
  padding: 7px 6px;
  border-radius: 0;
  color: #36506f;
  font-size: 0.8rem;
  line-height: 1.25;
  text-decoration: none;
  background: transparent;
  border-bottom: 1px solid #edf2f7;
  transition: all 0.15s ease;
}

.history-item.is-active a {
  color: var(--brand-deep);
  font-weight: 700;
  border-bottom-color: #c7d8eb;
}

.history-item.is-hidden {
  display: none;
}

.history-item a:hover {
  background: transparent;
  color: var(--brand-deep);
}

.history-pagination {
  display: flex;
  gap: 8px;
  margin-top: 12px;
}

.content-panel {
  padding: 14px;
}

.content-panel .nav-tabs {
  gap: 6px;
  border-bottom: 1px solid #e6edf5;
  margin-bottom: 0.85rem !important;
}

.content-panel .nav-link {
  padding: 0.5rem 0.8rem;
  font-size: 0.88rem;
  border: 1px solid transparent;
  border-radius: 6px 6px 0 0 !important;
  color: #4f6280;
  font-weight: 600;
  background: transparent;
}

.content-panel .nav-link.active {
  background: transparent;
  color: var(--brand-deep);
  border-color: transparent transparent var(--brand-deep) transparent;
}

.content-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 12px;
  margin-bottom: 12px;
}

.content-header p {
  display: none;
}

.content-header > div:first-child {
  display: flex;
  flex-direction: column;
  gap: 2px;
}

.toolbar-actions {
  display: flex;
  gap: 8px;
  flex-wrap: wrap;
}

.action-btn,
.toolbar-actions .btn,
.history-new-link {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  border-radius: 6px;
  padding-block: 0.48rem;
  padding-inline: 12px;
  font-weight: 600;
  font-size: 0.86rem;
  line-height: 1;
  min-height: 36px;
  text-decoration: none;
}

.action-btn-primary {
  background: var(--brand-deep);
  color: #fff;
  border: 1px solid var(--brand-deep);
}

.action-btn-primary:hover {
  color: #fff;
  background: #0f3362;
  border-color: #0f3362;
}

.action-btn-secondary {
  background: #fff;
  color: var(--brand-deep);
  border: 1px solid #cbd8e6;
}

.action-btn-secondary:hover {
  color: var(--brand-deep);
  border-color: #9fb9da;
  background: #f7fbff;
}

.form-outline .form-control,
.gp .form-control,
.gp .select-wrapper .form-control,
.gp .select {
  min-height: 38px;
  padding-top: 0.5rem;
  padding-bottom: 0.5rem;
  font-size: 0.92rem;
}

.form-outline textarea.form-control {
  min-height: 88px;
}

.form-outline .form-label,
.select-label,
.gp small,
.field-label {
  font-size: 0.74rem;
}

.gp .table {
  font-size: 0.9rem;
}

.document-card {
  display: flex;
  flex-direction: column;
  align-items: stretch;
  justify-content: flex-start;
  gap: 10px;
  min-height: 100%;
  padding: 14px 12px;
  border: 1px solid #e8eef5;
  border-radius: 8px;
  background: #fff;
  box-shadow: none;
}

.document-card > i {
  color: #d93025;
  align-self: center;
}

.document-card-title {
  font-size: 0.88rem;
  font-weight: 700;
  color: #334155;
  text-align: center;
}

.document-card-meta {
  display: none;
}

.document-actions {
  display: flex;
  gap: 8px;
  flex-wrap: wrap;
  justify-content: center;
}

.document-actions .btn {
  border-radius: 6px;
  font-size: 0.8rem;
  padding: 0.38rem 0.65rem;
}

.document-email {
  width: 100%;
  margin-top: auto;
  display: grid;
  grid-template-columns: 1fr auto;
  gap: 8px;
}

.document-email-field {
  display: flex;
  align-items: center;
  min-height: 36px;
  border: 1px solid #d8e1ec;
  border-radius: 6px;
  background: #fff;
  overflow: hidden;
}

.document-email-icon {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 36px;
  color: #5a6d86;
  background: #f8fbfd;
  border-right: 1px solid #e4ebf3;
  flex: 0 0 36px;
}

.document-email-input {
  border: 0;
  min-width: 0;
  min-height: 36px;
  padding: 0 10px;
  font-size: 0.82rem;
  color: #304256;
  background: transparent;
  width: 100%;
}

.document-email-input:focus {
  outline: none;
  box-shadow: none;
}

.document-email .btn {
  min-width: 84px;
  min-height: 36px;
  border-radius: 6px;
  align-self: stretch;
}

.document-empty {
  padding: 18px 14px;
  color: var(--text-soft);
  text-align: center;
  background: transparent;
  border: 1px solid #e8eef5;
  border-radius: 8px;
}

.document-bulk {
  display: flex;
  align-items: center;
  gap: 10px;
  margin-bottom: 14px;
  padding: 12px;
  border: 1px solid #e8eef5;
  border-radius: 8px;
  background: #fff;
}

.document-bulk-copy {
  min-width: 140px;
}

.document-bulk-copy strong {
  display: block;
  font-size: 0.84rem;
  color: #334155;
}

.document-bulk-copy span {
  display: block;
  font-size: 0.76rem;
  color: var(--text-soft);
}

.document-bulk .document-email {
  flex: 1 1 auto;
  margin-top: 0;
}

@media (max-width: 767.98px) {
  .document-bulk {
    flex-direction: column;
    align-items: stretch;
  }

  .document-bulk-copy {
    min-width: 0;
  }
}

.field-label {
  display: block;
  margin-bottom: 8px;
  font-size: 0.78rem;
  font-weight: 700;
  letter-spacing: 0.04em;
  color: #607086;
}

.date-control {
  min-height: 42px;
}

.content-inline {
  display: flex;
  align-items: center;
  gap: 10px;
  flex-wrap: wrap;
}

.content-inline .form-control {
  flex: 1 1 260px;
}

.content-inline span {
  color: #5f6e83;
  font-size: 0.92rem;
  font-weight: 500;
}

.table-summary {
  margin-bottom: 0;
}

.table-summary td {
  vertical-align: middle;
}

.table-summary tr:last-child td {
  font-weight: 700;
}

.tab-content {
  padding-top: 4px;
}

.page-footer {
  background: var(--brand-deep);
  border-radius: 8px 8px 0 0;
  box-shadow: none;
}

.page-footer h4 {
  margin: 0;
  font-size: 0.92rem;
  font-weight: 600;
  letter-spacing: 0.02em;
}

@media print {
  body {
    background: #fff;
  }

  .topbar,
  .history-panel,
  .page-footer,
  .nav-tabs,
  .toolbar-actions,
  #ex1-tabs-2 {
    display: none !important;
  }

  .app-shell,
  .content-panel,
  .gp {
    padding: 0 !important;
    margin: 0 !important;
    border: 0 !important;
    box-shadow: none !important;
    background: #fff !important;
  }

  .container-fluid,
  .row,
  .col-lg-9,
  .col-xl-10,
  .tab-content,
  #ex1-tabs-1,
  .print-poliza {
    display: block !important;
    width: 100% !important;
    max-width: 100% !important;
  }

  .print-poliza {
    visibility: visible !important;
  }
}

@media (max-width: 991.98px) {
  .history-panel {
    position: static;
    margin-bottom: 18px;
  }

  .content-header {
    flex-direction: column;
    align-items: flex-start;
  }

  .content-panel {
    padding: 14px;
  }

  .topbar .navbar-brand {
    margin-bottom: 12px;
    margin-left: 0;
  }
}

@media (max-width: 767.98px) {
  .app-shell {
    padding-inline: 10px;
  }

  .gp {
    padding-inline: 10px;
  }

  .document-email {
    grid-template-columns: 1fr;
  }

  .document-email .btn {
    width: 100%;
  }
}
</style>
<script src="https://ajax.googleapis.com/ajax/libs/angularjs/1.8.2/angular.min.js"></script>
</head>
<body>
  <!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark topbar mb-3 fg-light">
  <!-- Container wrapper -->
  <div class="container-fluid">
    <!-- Toggle button -->
    <button
      class="navbar-toggler"
      type="button"
      data-mdb-toggle="collapse"
      data-mdb-target="#navbarSupportedContent"
      aria-controls="navbarSupportedContent"
      aria-expanded="false"
      aria-label="Toggle navigation"
    >
      <i class="fas fa-bars"></i>
    </button>

    <!-- Collapsible wrapper -->
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <!-- Navbar brand -->
      <a class="navbar-brand" href="/">
        <img
          src="/icon.jpg"
          alt="Sweaden logo"
          loading="lazy"
        />
        <div class="brand-copy">
          <strong>Sweaden Seguros</strong>
          <span>Emision y gestion documental</span>
        </div>
      </a>
      <div class="navbar-nav px-3 me-auto mb-2 mb-lg-0"></div>
    </div>
    <!-- Collapsible wrapper -->

    <!-- Right elements -->
    <div class="d-flex align-items-center">

      <!-- Avatar -->
      <div class="dropdown">
        <a
          class="dropdown-toggle d-flex align-items-center hidden-arrow"
          href="#"
          id="navbarDropdownMenuAvatar"
          role="button"
          data-mdb-toggle="dropdown"
          aria-expanded="false"
          style="color: white;"
        >
        <i class="fas p-1 fa-user"></i> <?= session()->get("name") ?>
        </a>
        <ul
          class="dropdown-menu dropdown-menu-end"
          aria-labelledby="navbarDropdownMenuAvatar"
        >
          <li>
            <a class="dropdown-item" href="/logout">Salir</a>
          </li>
        </ul>
      </div>
    </div>
    <!-- Right elements -->
  </div>
  <!-- Container wrapper -->
</nav>
<!-- Navbar -->
<div class="container-fluid app-shell" ng-app="polizas">
  <div class="row" ng-controller="polizaController" data-ng-init="reset()">
  <div class="col-lg-3 col-xl-2">
  <aside class="history-panel">
  <h2>Historial</h2>
  <div class="history-toolbar">
      <a class="history-new-link action-btn action-btn-primary" href="/"><i class="fas fa-plus-circle"></i> Nueva</a>
      <input type="search" class="history-search" id="historySearch" ng-model="historyQuery" ng-change="scheduleHistorySearch()" placeholder="Buscar por fecha, poliza o aplicacion">
      <div class="history-meta"><span>{{ historyCount }}</span> registros</div>
    </div>
    <poliza-list></poliza-list>
  <div class="history-list" id="historyList">
    <div class="history-item small" ng-repeat="item in historyItems track by item.href" ng-class="{'is-active': item.href === currentHistoryHref}">
      <a ng-href="{{ item.href }}">{{ item.label }}</a>
    </div>
    <div class="history-empty" ng-if="!historyItems.length && historyQuery.trim().length">
      No se encontraron polizas para la busqueda actual.
    </div>
    <div class="history-pagination" ng-if="!historyQuery.trim().length">
    <?php if($page): ?>
    <a class="btn btn-sm btn-light" href="?page=<?= $page - 1 ?>"><i class="fas fa-chevron-left"></i></a>
    <?php endif; ?>
    <?php if(count($polizas) >= ($historyPageSize ?? 25)): ?>
      <a class="btn btn-sm btn-light" href="?page=<?= $page + 1 ?>"><i class="fas fa-chevron-right"></i></a>
    <?php endif; ?>
    </div>
  </div>
  </aside>
  </div>
<div class="col-lg-9 col-xl-10">
<div class="content-panel">
<ul class="nav nav-tabs mb-3" id="ex1" role="tablist">
  <li class="nav-item" role="presentation">
    <a
      class="nav-link active"
      id="ex1-tab-1"
      data-mdb-toggle="tab"
      href="#ex1-tabs-1"
      role="tab"
      aria-controls="ex1-tabs-1"
      aria-selected="true"
      >DATOS</a
    >
  </li>
  <li class="nav-item" role="presentation">
    <a
      class="nav-link"
      id="ex1-tab-2"
      data-mdb-toggle="tab"
      href="#ex1-tabs-2"
      role="tab"
      aria-controls="ex1-tabs-2"
      aria-selected="false"
      >DOCUMENTOS</a
    >
  </li>

</ul>
<!-- Tabs navs -->

<!-- Tabs content -->
<div class="tab-content " id="ex1-content">
  <div
    class="tab-pane fade show active"
    id="ex1-tabs-1"
    role="tabpanel"
    aria-labelledby="ex1-tab-1"
  >

<form ng-submit="submitPolizaForm()" class="print-poliza">

<div class="content-header">
  <div>
    <h2><?=isset($poliza)?"Poliza #".$poliza['poliza']:"Nueva Poliza" ?></h2>
  </div>
  <div class="toolbar-actions">
      <button type="button" class="btn action-btn action-btn-secondary" onclick="window.print()"><i class="fa fa-print" aria-hidden="true"></i> Imprimir</button>
      <button type="submit" class="btn action-btn action-btn-primary"><i class="fas fa-save"></i> Guardar</button>
  </div>
</div>


  <!-- Text input -->
  <div class="row gp">

  <div class="form-outline col  m-1 mb-4">
    <input type="number" id="form6Example3" ng-model="poliza.poliza" class="form-control" required <?= isset($poliza)?"readonly ng-init='poliza.poliza=".$poliza['poliza']."'":"" ?> />
    <label class="form-label" for="form6Example3">POLIZA</label>
  </div>
  <div class="form-outline col  m-1 mb-4">
    <input type="number" id="form6Example3" ng-model="poliza.aplicacion" class="form-control" required/>
    <label class="form-label" for="form6Example3">APLICACION</label>
  </div>
  <div class="form-outline col  m-1 mb-4">
    <input type="text" id="form6Example3" ng-model="poliza.a_favor" class="form-control" required/>
    <label class="form-label" for="form6Example3">A FAVOR DE</label>
  </div>
  <!-- Text input -->
  <div class="form-group col  m-1 mb-4">
    <select  ng-model="poliza.desde" class="select" required>
    <?php
        foreach($paises as $p):
      ?>
      <option value="<?=$p?>"><?= $p ?></option>
      <?php endforeach;?>
    </select>
    <label class="form-label select-label" for="form6Example4">DESDE</label>
  </div>
  <div class="form-group col  m-1 mb-4">
    <select  ng-model="poliza.hasta" id="form6Example5" class="select" required >
      <?php
        foreach($paises as $p):
      ?>
      <option value="<?=$p?>"><?= $p ?></option>
      <?php endforeach;?>
    </select>
    <label class="form-label select-label" for="form6Example5">HASTA:</label>
  </div>
  </div>
  <div class="row gp">
    <div class="form-group col mb-4 m-1">
      <select id="sobre" class="select" ng-model="poliza.sobre" style="display: inline;" required>
                    <option value="CAMION">CAMION</option>
                    <option value="VAPOR">VAPOR</option>
                    <option value="AVION">AVION</option>
                  </select>
    <label class="form-label select-label" for="hola">SOBRE EL</label>
    </div>
    <div class="col  m-1 mb-4">
      <label class="field-label" for="anunciado">ANUNCIADO PARA</label>
      <input type="date" id="anunciado" ng-model="poliza.anunciado" class="form-control date-control" required/>
  </div>
  </div>
  <div class="row gp">
  <div class="form-outline col-8  m-1 mb-4">
    <input type="text" id="form6Example5" ng-model="poliza.lugar" class="form-control" required/>
    <label class="form-label" for="form6Example5">LUGAR Y FECHA</label>
  </div>
  <div class="form-outline col  m-1 mb-4">
    <input type="text" id="form6Example5" ng-model="poliza.marca" class="form-control" required/>
    <label class="form-label" for="form6Example5">MARCA</label>
  </div>
  </div>
  <div class="row gp">
  <div class="form-outline col  m-1 mb-4">
    <input type="number" id="nos" ng-model="poliza.nos" class="form-control" required/>
    <label class="form-label" for="nos">NOS</label>
  </div>
  <div class="form-outline col  m-1 mb-4">
    <input type="number" min="0"  ng-model="poliza.peso"  step="0.01" id="peso" class="form-control" required/>
    <label class="form-label" for="peso">PESO BRUTO</label>
  </div>
  <div class="form-outline col  m-1 mb-4">
    <input type="number" id="form6Example5" ng-model="poliza.bultos" min="0" class="form-control" required/>
    <label class="form-label" for="form6Example5">CANTIDAD DE BULTOS</label>
  </div>
  </div>
  <div class="row gp">
  <div class="col  m-1 mb-4"  required>
  <label class="field-label" for="contenido">CONTENIDO</label>
    <div class="content-inline">
      <span>SEGUN FACTURA O INVOICE ADJUNTO</span>
      <input ng-model="poliza.contenido" class="form-control" type="text" id="contenido" required/>
      <span>MERCADERIAS EN GENERAL</span>
    </div>
  </div>
  </div>
  <div class="row gp">
  <div class="form-outline col  m-1 mb-4">
    <input type="number" id="asegurado" step="0.01" min="0" ng-model="poliza.asegurado" class="form-control" required />
    <label class="form-label" for="asegurado">VALOR ASEGURADO</label>
  </div>
  <div class="form-outline col  m-1 mb-4">
    <input type="number" id="porcentaje" step="0.01" min="0" ng-model="poliza.porcentaje" class="form-control" />
    <label class="form-label"  for="porcentaje">%</label>
  </div>
  <div class="form-outline col  m-1 mb-4">
    <input type="number" id="dde" step="0.01" min="0" ng-model="poliza.dde" class="form-control" />
    <label class="form-label"  for="dde">Derechos de Emision</label>
  </div>
   <div class="form-outline col  m-1 mb-4">
    <input type="number" id="iva"  min="0"  ng-model="poliza.ivaPer" ng-change="poliza.iva=poliza.ivaPer/100.0" class="form-control" required/>
    <label class="form-label"  for="iva">IVA</label>
  </div>
  <div class="form-group col  m-1 mb-4">
    <select  ng-model="poliza.estado" class="select" required>
      <option value="No pagado">No pagado</option>
      <option value="Pagado">Pagado</option>
    </select>
    <label class="form-label select-label"  for="estado">Estado</label>
  </div>
  </div>
  <div class="row gp">
    <label class="field-label">PRIMA</label>
    <table class="table table-sm table-summary">
      <tr>
        <td>SUMA ASEGURADA</td><td>{{ poliza.asegurado }}</td>
      </tr>
      <tr>
        <td>TASA ({{poliza.porcentaje}}%)</td><td>{{ poliza.porcentaje}}%</td>
      </tr>
      <tr>
        <td>PRIMA NETA</td>
        <td ng-bind="prima_neta=(poliza.asegurado * poliza.porcentaje/100.0)| number:2"></td>
      </tr>
      <tr>
        <td>C.S.C.V.S ({{poliza.cscvs*100 | number:2}}%)</td><td ng-bind="cscvs=(prima_neta * poliza.cscvs) | number:2"></td>
      </tr>
      <tr>
        <td>S.S.C. ({{poliza.ssc*100 |number:2}}%)</td><td ng-bind="ssc=(prima_neta * poliza.ssc)| number:2"></td>
      </tr>
      <tr>
        <td>DERECHOS DE EMISION</td><td ng-bind="dde=(poliza.dde)| number:2"></td>
      </tr>
      <tr>
        <td>SUBTOTAL</td><td ng-bind="subtotal=(dde+prima_neta+cscvs+ssc) | number:2"></td>
      <tr>
        <td>IVA ({{poliza.iva * 100}}%)</td><td ng-bind="iva=(subtotal*poliza.iva) | number:2">0</td>
      </tr>
      <tr>
        <td><b>TOTAL</b></td><td ng-bind="total=(subtotal+iva) | number:2">0</td>
      </tr>
    </table>
  </div>
  <div class="row gp">
  <div class="form-outline col  m-1 mb-4">
    <textarea class="form-control" id="exampleFormControlTextarea3" ng-model="poliza.observaciones" rows="3"></textarea>  
    <label class="form-label" for="form6Example5">OBSERVACIONES</label>
  </div>
  <div class="form-outline col  m-1 mb-4">
    <input type="text" id="embarcado_por" ng-model="poliza.embarcado_por" class="form-control" required/>
    <label class="form-label" for="embarcado_por">EMBARCADO POR</label>
  </div>
  
  </div>
  
  <!-- Message input -->
    <input type="hidden" ng-model="poliza.cscvs" ng-init="poliza.iva=<?= isset($poliza)?$poliza["iva"]:"''"?>">
  <input type="hidden" ng-model="poliza.cscvs" ng-init="poliza.cscvs=0.035">
  <input type="hidden" ng-model="poliza.ssc" ng-init="poliza.ssc=0.005">
</form>
  </div>
  <div class="tab-pane fade" id="ex1-tabs-2" role="tabpanel" aria-labelledby="ex1-tab-2">
  <?php if (! empty($poliza['aplicacion'])): ?>
  <?php
    $documentos = [
        'documento' => [
            'label' => 'Documento',
            'route' => '/pdf1/' . $poliza['aplicacion'],
        ],
        'frontal' => [
            'label' => 'Frontal',
            'route' => '/pdf2/' . $poliza['aplicacion'],
        ],
        'reverso' => [
            'label' => 'Reverso',
            'route' => '/pdf3/' . $poliza['aplicacion'],
        ],
    ];
  ?>
  <div class="document-bulk">
    <div class="document-bulk-copy">
      <strong>Enviar todo</strong>
      <span>Adjunta documento, frontal y reverso</span>
    </div>
    <div class="document-email">
      <div class="document-email-field">
        <span class="document-email-icon"><i class="fas fa-envelope"></i></span>
        <input
          type="email"
          class="document-email-input"
          placeholder="correo@destino.com"
          ng-model="documentRecipients.todos"
        >
      </div>
      <button
        type="button"
        class="btn btn-outline-secondary"
        ng-click="sendDocumentEmail('todos', <?= (int) $poliza['aplicacion'] ?>)"
      >Enviar todo</button>
    </div>
  </div>
  <div class="row pt-4 g-3">
  <?php foreach ($documentos as $documentKey => $documento): ?>
  <?php
    $documentUrl = base_url(ltrim($documento['route'], '/'));
    $whatsAppText = rawurlencode($documento['label'] . ' de la poliza ' . $poliza['poliza'] . ': ' . $documentUrl);
  ?>
  <div class="col-md-4">
    <div class="document-card">
      <i class="fa-solid fa-4x fa-file-pdf"></i>
      <div class="document-card-title"><?= strtoupper($documento['label']) ?></div>
      <div class="document-actions">
        <a class="btn btn-outline-primary btn-sm" href="<?= esc($documento['route']) ?>" target="_blank" rel="noopener noreferrer">Abrir</a>
        <a class="btn btn-outline-success btn-sm" href="https://wa.me/?text=<?= $whatsAppText ?>" target="_blank" rel="noopener noreferrer"><i class="fab fa-whatsapp"></i> WhatsApp</a>
      </div>
      <div class="document-email">
        <div class="document-email-field">
          <span class="document-email-icon"><i class="fas fa-envelope"></i></span>
          <input
            type="email"
            class="document-email-input"
            placeholder="correo@destino.com"
            ng-model="documentRecipients.<?= esc($documentKey) ?>"
          >
        </div>
        <button
          type="button"
          class="btn btn-outline-secondary"
          ng-click="sendDocumentEmail('<?= esc($documentKey) ?>', <?= (int) $poliza['aplicacion'] ?>)"
        >Enviar</button>
      </div>
    </div>
  </div>
  <?php endforeach; ?>
</div>
  <?php else: ?>
  <div class="document-empty">Guarde la poliza para habilitar los enlaces de documentos y el boton de compartir por WhatsApp.</div>
  <?php endif; ?>
</div>
</div>
</div>
 </div>
  </div>
</div>
<footer class="text-light mt-4 text-center page-footer p-3">
 <h4>COPYRIGHT <?= date("Y") ?> &copy; todos los derechos reservados SWADEN S.A.</h4>
</footer>
<!-- MDB -->
<script>
var app = angular.module('polizas', []);
/*
app.
  component('polizaList', {
    template:
        '<ul>kjj' +
          '<li ng-repeat="phone in $ctrl.phones">' +
            '<span>{{p.poliza}}jj</span>' +
            '<p></p>' +
          '</li>' +
        '</ul>',
    controller: function PhoneListController(){
      //const res = 
     // const json = await res.json();
      //console.log(json)
      //this.kk = [...json];
       fetch("/polizas/"+0).then(s =>{
        $ctrl.phones = [
          {
            name: 'Nexus S',
            snippet: 'Fast just got faster with Nexus S.'
          }, {
            name: 'Motorola XOOM™ with Wi-Fi',
            snippet: 'The Next, Next Generation tablet.'
          }, {
            name: 'MOTOROLA XOOM™',
            snippet: 'The Next, Next Generation tablet.'
          }
        ];})
    }
  });*/


app.controller("polizaController", function ($scope, $http) {
  const initialHistoryItems = <?= json_encode(array_map(static function (array $poliza): array {
    return [
      'href' => '/poliza/' . $poliza['aplicacion'],
      'label' => date('d/m/Y', strtotime($poliza['create_at'])) . ' ' . $poliza['poliza'] . ' ' . $poliza['aplicacion'],
      'aplicacion' => (string) $poliza['aplicacion'],
    ];
  }, $polizas), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
  let historySearchTimeout = null;

    $scope.poliza_clean = {
      poliza: <?= isset($poliza)?$poliza["poliza"]:"''"?>,
      aplicacion: <?= isset($poliza)?$poliza["aplicacion"]:"''"?>,
      a_favor: "<?= isset($poliza)?$poliza["a_favor"]:""?>",
      desde: "<?= isset($poliza)?$poliza["desde"]:""?>",
      hasta: "<?= isset($poliza)?$poliza["hasta"]:""?>",
      sobre:"<?= isset($poliza)?$poliza["sobre"]:""?>",
      anunciado: new Date("<?= $poliza["anunciado"]??""?>"),
      lugar: "<?= isset($poliza)?$poliza["lugar"]:""?>",
      marca: "<?= isset($poliza)?$poliza["marca"]:""?>",
      nos: <?= isset($poliza)?$poliza["nos"]:"''"?>,
      peso: <?= isset($poliza)?$poliza["peso"]:"''"?>,
      bultos: <?= isset($poliza)?$poliza["bultos"]:"''"?>,
      contenido: <?= json_encode(isset($poliza)?$poliza["contenido"]:"")?>,
      asegurado: <?= isset($poliza)?$poliza["asegurado"]:"''"?>,
      porcentaje: <?= isset($poliza)?$poliza["porcentaje"]:"''"?>,
      observaciones:<?= json_encode( isset($poliza)?$poliza["observaciones"]:"") ?>,
      embarcado_por: "<?= isset($poliza)?$poliza["embarcado_por"]:""?>",
      iva: <?= isset($poliza)?$poliza["iva"]:"''"?>,
      ivaPer: <?= isset($poliza)? $poliza["iva"] * 100:"''"?>,
      ssc: <?= isset($poliza)?$poliza["ssc"]:"''"?>,
      dde: <?= isset($poliza)?$poliza["dde"]:"''"?>,
      cscvs: <?= isset($poliza)?$poliza["cscvs"]:"''"?>,
      estado: <?= json_encode(isset($poliza)?$poliza["estado"]:"''" )?>
    };
    $scope.documentRecipients = {};
    $scope.historyItems = initialHistoryItems;
    $scope.historyCount = initialHistoryItems.length;
    $scope.historyQuery = '';
    $scope.currentHistoryHref = window.location.pathname.replace(/\/$/, '') || '/';

    $scope.reset = ()=>{
      $scope.poliza = angular.copy($scope.poliza_clean);
    }

    $scope.scheduleHistorySearch = function () {
      if (historySearchTimeout) {
        clearTimeout(historySearchTimeout);
      }

      const query = ($scope.historyQuery || '').trim();
      if (query === '') {
        $scope.historyItems = initialHistoryItems;
        $scope.historyCount = initialHistoryItems.length;
        return;
      }

      historySearchTimeout = setTimeout(function () {
        $http.get('/polizas/buscar', {
          params: { q: query }
        }).then(function (response) {
          $scope.historyItems = response.data.items || [];
          $scope.historyCount = typeof response.data.count === 'number' ? response.data.count : $scope.historyItems.length;
        }).catch(function () {
          $scope.historyItems = [];
          $scope.historyCount = 0;
        });
      }, 250);
    };
    $scope.submitPolizaForm = function () {
        console.log($scope.poliza);
        const onSuccess =  (data, status, headers, config)=> {
            alert(data.data.message);

            //  window.location = "/poliza/"+$scope.poliza.aplicacion;

        };
        var onError = function (data, status, headers, config) {
            alert('Error');
        }
        $http.post('/', { ...$scope.poliza })
            .then(onSuccess)
            .catch(onError);
    };

      $scope.sendDocumentEmail = function (documentKey, aplicacion) {
        const recipient = ($scope.documentRecipients[documentKey] || '').trim();

        if (!recipient) {
          alert('Ingrese un correo para enviar el documento.');
          return;
        }

        $http.post('/documentos/email', {
          email: recipient,
          documentKey: documentKey,
          aplicacion: aplicacion,
        })
          .then(function (response) {
            alert(response.data.message || 'Correo enviado.');
          })
          .catch(function (error) {
            alert(error.data?.message || 'No se pudo enviar el correo.');
          });
      };
    
})
</script>
<script
  type="text/javascript"
  src="/js/mdb.min.js"
></script>
</body>
</html>