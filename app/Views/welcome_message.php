<?php $branding = branding_config(); ?>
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
  --required: #b3261e;
  --required-bg: #fff7f6;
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

.topbar .navbar-brand img.is-wide {
  width: auto;
  height: 46px;
  max-width: 190px;
  border-radius: 0;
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

.required-note {
  margin: 0 0 10px;
  color: var(--text-soft);
  font-size: 0.85rem;
  font-weight: 400;
}

.required-label::after {
  content: ' *';
  color: var(--brand);
  font-weight: 700;
}

.form-control[required],
.date-control[required],
.content-inline input[required],
select[required] {
  border-bottom: 2px solid #e0e6ed;
  background: transparent;
}

.form-control[required]:focus,
.date-control[required]:focus,
select[required]:focus {
  border-bottom-color: var(--brand);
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

.document-select {
  display: flex;
  align-items: center;
  gap: 8px;
  font-size: 0.84rem;
  color: #334155;
  font-weight: 600;
}

.document-select input[type="checkbox"] {
  width: 16px;
  height: 16px;
  accent-color: var(--brand-deep);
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
  align-items: stretch;
  min-height: 44px;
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
  align-self: stretch;
}

.document-email-tags {
  display: flex;
  flex-wrap: wrap;
  gap: 4px;
  padding: 6px;
  min-height: 44px;
  border: 1px solid #d8e1ec;
  border-radius: 6px;
  background: #fff;
  cursor: text;
}
.document-email-tag {
  display: inline-flex;
  align-items: center;
  gap: 4px;
  background: var(--brand-soft);
  color: var(--brand-deep);
  padding: 2px 8px;
  border-radius: 4px;
  font-size: 0.78rem;
  font-weight: 500;
  border: 1px solid #c7d8eb;
}
.document-email-tag i {
  cursor: pointer;
  font-size: 0.7rem;
  opacity: 0.7;
}
.document-email-tag i:hover {
  opacity: 1;
}
.document-email-tag.is-invalid {
  background: #fff1f0;
  color: #d93025;
  border-color: #ffccc7;
}
.document-tag-input {
  border: none;
  outline: none;
  flex: 1;
  min-width: 120px;
  height: 28px;
  font-size: 0.82rem;
  background: transparent;
}
.document-email-help {
  margin-top: 4px;
  font-size: 0.72rem;
  color: var(--text-soft);
}
.document-email-status {
  display: flex;
  align-items: center;
  gap: 6px;
  margin-top: 6px;
  font-size: 0.75rem;
}
.status-spinner {
  width: 12px;
  height: 12px;
  border: 2px solid rgba(0,0,0,0.1);
  border-top-color: var(--brand);
  border-radius: 50%;
  animation: spinner 0.6s linear infinite;
}
@keyframes spinner {
  to { transform: rotate(360deg); }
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

/* === UI / Layout / Search Polish === */
.topbar {
  position: sticky;
  top: 0;
  z-index: 1030;
  min-height: 62px;
  padding: 6px 14px;
}

.topbar .navbar-brand {
  margin-left: 0;
  gap: 12px;
}

.topbar .navbar-brand img {
  height: 44px;
  width: auto;
  max-width: 140px;
  padding: 4px 8px;
  background: #ffffff;
  border-radius: 8px;
  box-shadow: 0 2px 6px rgba(0, 0, 0, 0.14);
}

.app-shell {
  padding: 14px 16px 24px;
}

.history-panel {
  top: 78px;
  padding: 16px 14px;
  max-height: calc(100vh - 96px);
  display: flex;
  flex-direction: column;
}

.history-list {
  overflow-y: auto;
  padding-right: 2px;
  gap: 6px;
}

.history-search-wrap {
  position: relative;
  display: flex;
  align-items: center;
}

.history-search-wrap .search-icon {
  position: absolute;
  left: 10px;
  font-size: 0.78rem;
  color: #7c8da5;
  pointer-events: none;
}

.history-search-wrap .history-search {
  padding-left: 30px;
  padding-right: 28px;
  min-height: 36px;
  border-radius: 8px;
  border: 1px solid #cbd7e6;
  font-size: 0.82rem;
  transition: border-color 0.15s ease, box-shadow 0.15s ease;
}

.history-search-wrap .history-search:focus {
  border-color: var(--brand);
  box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.12);
}

.history-search-clear {
  position: absolute;
  right: 6px;
  border: 0;
  background: transparent;
  color: #7c8da5;
  width: 22px;
  height: 22px;
  border-radius: 50%;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  padding: 0;
}

.history-search-clear:hover {
  background: #edf2f7;
  color: #2e3d50;
}

.history-item a.history-card {
  display: flex;
  flex-direction: column;
  gap: 3px;
  padding: 9px 10px;
  border-radius: 8px;
  border: 1px solid #e6edf5;
  background: #fafcff;
  color: #2d4057;
  text-decoration: none;
  transition: border-color 0.15s ease, background 0.15s ease, box-shadow 0.15s ease;
}

.history-item a.history-card:hover {
  background: #f1f6fd;
  border-color: #bfd3ec;
}

.history-item.is-active a.history-card {
  background: #edf4ff;
  border-color: #0d6efd;
  box-shadow: inset 3px 0 0 #0d6efd;
  color: #102f57;
}

.history-card-top {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 6px;
}

.history-card-num {
  font-weight: 700;
  font-size: 0.84rem;
  color: #123d74;
}

.history-card-badge {
  font-size: 0.65rem;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.03em;
  padding: 2px 6px;
  border-radius: 999px;
  background: #e9eef5;
  color: #495d75;
}

.history-card-badge.is-paid {
  background: #e6f6ec;
  color: #166534;
}

.history-card-client {
  font-size: 0.78rem;
  font-weight: 500;
  color: #36506f;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.history-card-meta {
  font-size: 0.71rem;
  color: #6b7a90;
  display: flex;
  justify-content: space-between;
  gap: 6px;
}

/* Fix form-outline / row spacing / readonly fill */
.gp {
  padding: 14px 12px 4px;
  margin-left: 0;
  margin-right: 0;
  row-gap: 4px;
  --mdb-gutter-x: 1rem;
}

.gp > .form-outline,
.gp > .form-group,
.gp > [class*="col-"] {
  margin-left: 0 !important;
  margin-right: 0 !important;
}

.form-outline .form-control[readonly],
.form-outline .form-control:disabled {
  background-color: #eef2f7 !important;
  border-radius: 6px;
}

.form-outline .form-control:focus {
  box-shadow: 0 0 0 2px rgba(13, 110, 253, 0.14);
}

.form-outline .form-label {
  font-size: 0.76rem;
  letter-spacing: 0.02em;
  font-weight: 600;
  color: #4b5d73;
  background: #fff;
  padding: 0 4px;
  border-radius: 3px;
}

.form-group {
  display: flex;
  flex-direction: column;
  justify-content: flex-end;
}

.form-group .select-label {
  position: static;
  order: -1;
  font-size: 0.76rem;
  font-weight: 600;
  letter-spacing: 0.02em;
  color: #4b5d73;
  margin-bottom: 4px;
}

.field-label {
  display: block;
  font-size: 0.76rem;
  font-weight: 600;
  letter-spacing: 0.02em;
  color: #4b5d73;
  margin-bottom: 4px;
}

.date-control {
  min-height: 38px;
}

.content-header {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  justify-content: space-between;
  gap: 12px;
  margin-bottom: 14px;
}

.toolbar-actions {
  display: flex;
  flex-wrap: wrap;
  gap: 8px;
}

@media (max-width: 991.98px) {
  .history-panel {
    position: static;
    max-height: none;
    margin-bottom: 14px;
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
          src="<?= esc(branding_asset_url($branding['logoPath'])) ?>"
          alt="<?= esc($branding['logoAlt']) ?>"
          class="<?= $branding['logoMode'] === 'wide' ? 'is-wide' : '' ?>"
          loading="lazy"
        />
        <div class="brand-copy">
          <strong><?= esc($branding['companyName']) ?></strong>
          <span><?= esc($branding['tagline']) ?></span>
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
      <div class="history-search-wrap">
        <i class="fas fa-search search-icon"></i>
        <input type="search" class="history-search" id="historySearch" ng-model="historyQuery" ng-change="scheduleHistorySearch()" placeholder="Buscar póliza, cliente, RUC...">
        <button type="button" class="history-search-clear" ng-if="historyQuery" ng-click="historyQuery = ''; scheduleHistorySearch()" title="Limpiar búsqueda"><i class="fas fa-times"></i></button>
      </div>
      <div class="history-meta"><span>{{ historyCount }}</span> {{ historyCount === 1 ? 'registro' : 'registros' }}</div>
    </div>
    <poliza-list></poliza-list>
  <div class="history-list" id="historyList">
    <div class="history-item" ng-repeat="item in historyItems track by item.href" ng-class="{'is-active': item.href === currentHistoryHref}">
      <a class="history-card" ng-href="{{ item.href }}">
        <div class="history-card-top">
          <span class="history-card-num">#{{ item.poliza || item.aplicacion }}</span>
          <span class="history-card-badge" ng-if="item.estado" ng-class="{'is-paid': (item.estado || '').toLowerCase() === 'pagado'}">{{ item.estado }}</span>
        </div>
        <div class="history-card-client" ng-if="item.a_favor">{{ item.a_favor }}</div>
        <div class="history-card-meta">
          <span>App {{ item.aplicacion }}</span>
          <span ng-if="item.fecha">{{ item.fecha }}</span>
        </div>
      </a>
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

<p class="required-note">Los campos marcados con * son obligatorios.</p>

<div class="content-header">
  <div>
    <h2>{{ getPolizaHeading() }}</h2>
  </div>
  <div class="toolbar-actions">
      <button type="button" class="btn action-btn btn-info" ng-if="canShowDocuments()" ng-click="generarFacturaSri(poliza.aplicacion)"><i class="fas fa-file-invoice"></i> SRI Facturar</button>
      <button type="button" class="btn action-btn action-btn-secondary" onclick="window.print()"><i class="fa fa-print" aria-hidden="true"></i> Imprimir</button>
      <button type="submit" class="btn action-btn action-btn-primary"><i class="fas fa-save"></i> Guardar</button>
  </div>
</div>


  <!-- Text input -->
  <div class="row gp">

  <div class="form-outline col  m-1 mb-4">
    <input type="number" id="poliza_num" ng-model="poliza.poliza" class="form-control" required ng-readonly="isExistingPoliza()" />
    <label class="form-label required-label" for="poliza_num">PÓLIZA</label>
  </div>
  <div class="form-outline col  m-1 mb-4">
    <input type="number" id="poliza_aplicacion" ng-model="poliza.aplicacion" class="form-control" required/>
    <label class="form-label required-label" for="poliza_aplicacion">APLICACIÓN</label>
  </div>
  <div class="form-outline col  m-1 mb-4">
    <input type="text" id="poliza_a_favor" ng-model="poliza.a_favor" class="form-control" required/>
    <label class="form-label required-label" for="poliza_a_favor">A FAVOR DE</label>
  </div>
  </div>
  <div class="row gp">
    <div class="col-12 mb-2">
      <h5 class="mb-0">Facturación electrónica</h5>
      <small class="text-muted">RUC y email del cliente son obligatorios.</small>
    </div>
    <div class="form-outline col-md-6 mb-4">
      <input type="text" id="cliente_ruc" ng-model="poliza.cliente_ruc" class="form-control" required />
      <label class="form-label required-label" for="cliente_ruc">RUC DEL CLIENTE</label>
    </div>
    <div class="form-outline col-md-6 mb-4">
      <input type="email" id="cliente_email" ng-model="poliza.cliente_email" class="form-control" required />
      <label class="form-label required-label" for="cliente_email">EMAIL DE FACTURACIÓN</label>
    </div>
  </div>
  <div class="row gp">
    <div class="form-outline col-md-6 mb-4">
      <input type="text" id="cliente_direccion" ng-model="poliza.cliente_direccion" class="form-control" />
      <label class="form-label" for="cliente_direccion">DIRECCIÓN</label>
    </div>
    <div class="form-outline col-md-3 mb-4">
      <input type="text" id="cliente_telefono" ng-model="poliza.cliente_telefono" class="form-control" />
      <label class="form-label" for="cliente_telefono">TELÉFONO</label>
    </div>
    <div class="form-outline col-md-3 mb-4">
      <input type="text" id="cliente_ciudad" ng-model="poliza.cliente_ciudad" class="form-control" />
      <label class="form-label" for="cliente_ciudad">CIUDAD</label>
    </div>
  </div>
  <div class="row gp">
    <div class="form-outline col-12 mb-4">
      <textarea class="form-control" id="cliente_observaciones_facturacion" ng-model="poliza.cliente_observaciones_facturacion" rows="2"></textarea>
      <label class="form-label" for="cliente_observaciones_facturacion">OBSERVACIONES DE FACTURACIÓN</label>
    </div>
  </div>
  <div class="row gp">
  <!-- Text input -->
  <div class="form-group col-md-6 mb-4">
    <select  ng-model="poliza.desde" class="select" required>
    <?php
        foreach($paises as $p):
      ?>
      <option value="<?=$p?>"><?= $p ?></option>
      <?php endforeach;?>
    </select>
    <label class="form-label select-label required-label" for="form6Example4">DESDE</label>
  </div>
  <div class="form-group col-md-6 mb-4">
    <select  ng-model="poliza.hasta" id="form6Example5" class="select" required >
      <?php
        foreach($paises as $p):
      ?>
      <option value="<?=$p?>"><?= $p ?></option>
      <?php endforeach;?>
    </select>
    <label class="form-label select-label required-label" for="form6Example5">HASTA:</label>
  </div>
  </div>
  <div class="row gp">
    <div class="form-group col-md-6 mb-4">
      <select id="sobre" class="select" ng-model="poliza.sobre" style="display: inline;" required>
                    <option value="CAMION">CAMION</option>
                    <option value="VAPOR">VAPOR</option>
                    <option value="AVION">AVION</option>
                  </select>
    <label class="form-label select-label required-label" for="hola">SOBRE EL</label>
    </div>
    <div class="col-md-6 mb-4">
      <label class="field-label required-label" for="anunciado">ANUNCIADO PARA</label>
      <input type="date" id="anunciado" ng-model="poliza.anunciado" class="form-control date-control" required/>
  </div>
  </div>
  <div class="row gp">
  <div class="form-outline col-8  m-1 mb-4">
    <input type="text" id="form6Example5" ng-model="poliza.lugar" class="form-control" required/>
    <label class="form-label required-label" for="form6Example5">LUGAR Y FECHA</label>
  </div>
  <div class="form-outline col  m-1 mb-4">
    <input type="text" id="form6Example5" ng-model="poliza.marca" class="form-control" required/>
    <label class="form-label required-label" for="form6Example5">MARCA</label>
  </div>
  </div>
  <div class="row gp">
  <div class="form-outline col  m-1 mb-4">
    <input type="number" id="nos" ng-model="poliza.nos" class="form-control" required/>
    <label class="form-label required-label" for="nos">NOS</label>
  </div>
  <div class="form-outline col  m-1 mb-4">
    <input type="number" min="0"  ng-model="poliza.peso"  step="0.01" id="peso" class="form-control" required/>
    <label class="form-label required-label" for="peso">PESO BRUTO</label>
  </div>
  <div class="form-outline col  m-1 mb-4">
    <input type="number" id="form6Example5" ng-model="poliza.bultos" min="0" class="form-control" required/>
    <label class="form-label required-label" for="form6Example5">CANTIDAD DE BULTOS</label>
  </div>
  </div>
  <div class="row gp">
  <div class="col  m-1 mb-4"  required>
  <label class="field-label required-label" for="contenido">CONTENIDO</label>
    <div class="content-inline">
      <span>SEGÚN FACTURA O INVOICE ADJUNTO</span>
      <input ng-model="poliza.contenido" class="form-control" type="text" id="contenido" required/>
      <span>MERCADERÍAS EN GENERAL</span>
    </div>
  </div>
  </div>
  <div class="row gp">
  <div class="form-outline col  m-1 mb-4">
    <input type="number" id="asegurado" step="0.01" min="0" ng-model="poliza.asegurado" class="form-control" required />
    <label class="form-label required-label" for="asegurado">VALOR ASEGURADO</label>
  </div>
  <div class="form-outline col  m-1 mb-4">
    <input type="number" id="porcentaje" step="0.01" min="0" ng-model="poliza.porcentaje" class="form-control" />
    <label class="form-label"  for="porcentaje">%</label>
  </div>
  <div class="form-outline col  m-1 mb-4">
    <input type="number" id="dde" step="0.01" min="0" ng-model="poliza.dde" class="form-control" />
    <label class="form-label"  for="dde">Derechos de Emisión</label>
  </div>
   <div class="form-outline col  m-1 mb-4">
    <input type="number" id="iva" min="0" max="100" step="0.01" ng-model="poliza.ivaPer" ng-change="poliza.iva=(poliza.ivaPer || 0)/100.0" class="form-control" required/>
    <label class="form-label required-label" for="iva">IVA (%)</label>
  </div>
  <div class="form-group col  m-1 mb-4">
    <select  ng-model="poliza.estado" class="select" required>
      <option value="No pagado">No pagado</option>
      <option value="Pagado">Pagado</option>
      <option value="GENERADA">Generada (pendiente SRI)</option>
    </select>
    <label class="form-label select-label required-label"  for="estado">Estado</label>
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
        <td>DERECHOS DE EMISIÓN</td><td ng-bind="dde=(poliza.dde)| number:2"></td>
      </tr>
      <tr>
        <td>SUBTOTAL</td><td ng-bind="subtotal=(dde+prima_neta+cscvs+ssc) | number:2"></td>
      <tr>
        <td>IVA ({{ (poliza.iva * 100) | number:2 }}%)</td><td ng-bind="iva=(subtotal*poliza.iva) | number:2">0</td>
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
    <label class="form-label required-label" for="embarcado_por">EMBARCADO POR</label>
  </div>
  
  </div>
  
  <!-- Message input -->
  <input type="hidden" ng-model="poliza.iva" ng-init="poliza.iva=<?= isset($poliza) && is_numeric($poliza["iva"]) ? (float) $poliza["iva"] : '0.15' ?>">
  <input type="hidden" ng-model="poliza.cscvs" ng-init="poliza.cscvs=<?= isset($poliza) && is_numeric($poliza["cscvs"]) ? (float) $poliza["cscvs"] : '0.035' ?>">
  <input type="hidden" ng-model="poliza.ssc" ng-init="poliza.ssc=<?= isset($poliza) && is_numeric($poliza["ssc"]) ? (float) $poliza["ssc"] : '0.005' ?>">
</form>
  </div>
  <div class="tab-pane fade" id="ex1-tabs-2" role="tabpanel" aria-labelledby="ex1-tab-2">
  <div ng-if="canShowDocuments()">
  <div class="document-bulk">
    <div class="document-bulk-copy">
      <strong>Enviar seleccionados</strong>
      <span>Marca los documentos que quieras adjuntar en el correo</span>
    </div>
    <div class="document-email">
      <div style="flex: 1;">
        <div class="document-email-tags" onclick="this.querySelector('input').focus()">
          <div class="document-email-tag" ng-repeat="email in getRecipientList('seleccionados')" ng-class="{'is-invalid': !isValidEmail(email)}">
            {{email}} <i class="fas fa-times" ng-click="removeEmail('seleccionados', $index)"></i>
          </div>
          <input 
            type="text" 
            class="document-tag-input" 
            placeholder="{{getRecipientList('seleccionados').length ? '' : 'correo@ejemplo.com'}}"
            ng-model="emailInput.seleccionados"
            ng-keydown="handleEmailKey($event, 'seleccionados')"
            ng-blur="addEmailFromInput('seleccionados')"
          >
        </div>
        <div class="document-email-help">Pulsa Enter o coma para añadir correos.</div>
      </div>
      <button
        type="button"
        class="btn btn-outline-secondary"
        ng-click="sendSelectedDocuments(poliza.aplicacion)"
        ng-disabled="isSending.seleccionados || !getRecipientList('seleccionados').length || !getSelectedDocumentKeys().length"
      >
        <span ng-if="!isSending.seleccionados">Enviar seleccionados</span>
        <span ng-if="isSending.seleccionados"><div class="status-spinner"></div></span>
      </button>
    </div>
  </div>
  <div class="row pt-4 g-3">
  <div class="col-md-4">
    <div class="document-card">
      <div class="document-preview mb-3" style="height: 300px; width: 100%; border: 1px solid #ddd; border-radius: 6px; overflow: hidden; position: relative;">
        <div class="d-flex flex-column justify-content-center align-items-center h-100" style="background: #f8f9fa; gap: 10px;">
          <i class="fa-solid fa-4x fa-file-code text-muted"></i>
          <span class="text-muted small">XML firmado</span>
        </div>
      </div>
      <div class="document-card-title">XML FACTURA</div>
      <div class="document-actions">
        <a class="btn btn-outline-primary btn-sm" ng-href="{{ getFacturaXmlRoute() }}" download>Descargar XML</a>
      </div>
      <div class="document-email-help mt-2">Disponible despues de generar la facturacion SRI.</div>
    </div>
  </div>
  <div class="col-md-4" ng-repeat="documento in documentDefinitions track by documento.key">
    <div class="document-card">
      <div class="document-preview mb-3" style="height: 300px; width: 100%; border: 1px solid #ddd; border-radius: 6px; overflow: hidden; position: relative;">
        <!-- Se usa object para una mejor compatibilidad con previsualizaciones nativas de navegador -->
        <object ng-attr-data="{{ getDocumentRoute(documento.key) }}" type="application/pdf" width="100%" height="100%">
           <div class="d-flex justify-content-center align-items-center h-100" style="background: #f8f9fa;">
               <i class="fa-solid fa-4x fa-file-pdf text-muted"></i>
           </div>
        </object>
      </div>
      <div class="document-card-title">{{ documento.label | uppercase }}</div>
      <label class="document-select">
        <input
          type="checkbox"
          ng-model="selectedDocuments[documento.key]"
        >
        <span>Adjuntar este documento</span>
      </label>
      <div class="document-actions">
        <a class="btn btn-outline-primary btn-sm" ng-href="{{ getDocumentRoute(documento.key) }}" target="_blank" rel="noopener noreferrer">Abrir</a>
        <a class="btn btn-outline-success btn-sm" ng-href="{{ getWhatsAppUrl(documento.key) }}" target="_blank" rel="noopener noreferrer"><i class="fab fa-whatsapp"></i> WhatsApp</a>
      </div>
      <div class="document-email">
        <div style="flex: 1;">
          <div class="document-email-tags" onclick="this.querySelector('input').focus()">
            <div class="document-email-tag" ng-repeat="email in getRecipientList(documento.key)" ng-class="{'is-invalid': !isValidEmail(email)}">
              {{email}} <i class="fas fa-times" ng-click="removeEmail(documento.key, $index)"></i>
            </div>
            <input 
              type="text" 
              class="document-tag-input" 
              placeholder="{{getRecipientList(documento.key).length ? '' : 'correo@ejemplo.com'}}"
              ng-model="emailInput[documento.key]"
              ng-keydown="handleEmailKey($event, documento.key)"
              ng-blur="addEmailFromInput(documento.key)"
            >
          </div>
        </div>
        <button
          type="button"
          class="btn btn-outline-secondary"
          ng-click="sendDocumentEmail(documento.key, poliza.aplicacion)"
          ng-disabled="isSending[documento.key] || !getRecipientList(documento.key).length"
        >
          <span ng-if="!isSending[documento.key]">Enviar</span>
          <span ng-if="isSending[documento.key]"><div class="status-spinner"></div></span>
        </button>
      </div>
    </div>
  </div>
</div>
  </div>
  <div ng-if="!canShowDocuments()">
  <div class="document-empty">Guarde la poliza para habilitar los enlaces de documentos y el boton de compartir por WhatsApp.</div>
  </div>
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
  var initialHistoryItems = <?= json_encode(array_map(static function (array $poliza): array {
    return [
      'href' => '/poliza/' . $poliza['aplicacion'],
      'label' => date('d/m/Y', strtotime($poliza['create_at'])) . ' ' . $poliza['poliza'] . ' ' . $poliza['aplicacion'],
      'aplicacion' => (string) $poliza['aplicacion'],
    ];
  }, $polizas), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
  var defaultDocumentRecipient = <?= json_encode(isset($poliza) ? trim((string) ($poliza['cliente_email'] ?? '')) : '', JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
  var historySearchTimeout = null;
  var documentsTabTrigger = document.getElementById('ex1-tab-2');

    $scope.documentDefinitions = [
      { key: 'documento', label: 'Documento', routePrefix: '/pdf1/' },
      { key: 'frontal', label: 'Frontal', routePrefix: '/pdf2/' },
      { key: 'reverso', label: 'Reverso', routePrefix: '/pdf3/' },
      { key: 'certificacion', label: 'Certificación', routePrefix: '/pdf4/' }
    ];

    $scope.isExistingPoliza = function () {
      return !!($scope.poliza && $scope.poliza.poliza);
    };

    $scope.canShowDocuments = function () {
      return !!($scope.poliza && $scope.poliza.aplicacion);
    };

    $scope.getPolizaHeading = function () {
      if (!$scope.poliza || !$scope.poliza.poliza) {
        return 'Nueva Póliza';
      }

      return 'Póliza #' + $scope.poliza.poliza;
    };

    $scope.getDocumentRoute = function (documentKey) {
      if (!$scope.canShowDocuments()) {
        return '';
      }

      var documentDefinition = $scope.documentDefinitions.find(function (item) {
        return item.key === documentKey;
      });

      return documentDefinition ? documentDefinition.routePrefix + $scope.poliza.aplicacion : '';
    };

    $scope.getDocumentUrl = function (documentKey) {
      var route = $scope.getDocumentRoute(documentKey);
      return route ? window.location.origin + route : '';
    };

    $scope.getFacturaXmlRoute = function () {
      if (!$scope.canShowDocuments()) {
        return '';
      }

      return '/facturacion/descargar/' + $scope.poliza.aplicacion + '?xml=1';
    };

    $scope.getWhatsAppUrl = function (documentKey) {
      var documentDefinition = $scope.documentDefinitions.find(function (item) {
        return item.key === documentKey;
      });
      var documentUrl = $scope.getDocumentUrl(documentKey);

      if (!documentDefinition || !documentUrl || !$scope.poliza || !$scope.poliza.poliza) {
        return '#';
      }

      return 'https://wa.me/?text=' + encodeURIComponent(documentDefinition.label + ' de la poliza ' + $scope.poliza.poliza + ': ' + documentUrl);
    };

    $scope.upsertHistoryItem = function (historyItem) {
      if (!historyItem || !historyItem.href) {
        return;
      }

      var existingIndex = $scope.historyItems.findIndex(function (item) {
        return item.href === historyItem.href;
      });

      if (existingIndex === -1) {
        $scope.historyItems.unshift(historyItem);
        $scope.historyCount += 1;
        return;
      }

      $scope.historyItems[existingIndex] = historyItem;
    };

    $scope.openDocumentsTab = function () {
      if (!documentsTabTrigger) {
        return;
      }

      if (window.mdb && window.mdb.Tab) {
        window.mdb.Tab.getOrCreateInstance(documentsTabTrigger).show();
        return;
      }

      documentsTabTrigger.click();
    };

    var normalizeRecipients = function (value) {
      return (value || '')
        .split(/[\n,;]+/)
        .map(function (item) { return item.trim(); })
        .filter(Boolean)
        .join(', ');
    };

    $scope.poliza_clean = {
      poliza: <?= isset($poliza) ? json_encode((float) $poliza["poliza"]) : '""' ?>,
      aplicacion: <?= isset($poliza) ? json_encode((float) $poliza["aplicacion"]) : '""' ?>,
      a_favor: <?= json_encode(isset($poliza)?$poliza["a_favor"]:"") ?>,
      cliente_ruc: <?= json_encode(isset($poliza)?$poliza["cliente_ruc"] ?? "":"")?>,
      cliente_email: <?= json_encode(isset($poliza)?$poliza["cliente_email"] ?? "":"")?>,
      cliente_direccion: <?= json_encode(isset($poliza)?$poliza["cliente_direccion"] ?? "":"")?>,
      cliente_telefono: <?= json_encode(isset($poliza)?$poliza["cliente_telefono"] ?? "":"")?>,
      cliente_ciudad: <?= json_encode(isset($poliza)?$poliza["cliente_ciudad"] ?? "":"")?>,
      cliente_observaciones_facturacion: <?= json_encode(isset($poliza)?$poliza["cliente_observaciones_facturacion"] ?? "":"")?>,
      desde: <?= json_encode(isset($poliza)?$poliza["desde"]:"") ?>,
      hasta: <?= json_encode(isset($poliza)?$poliza["hasta"]:"") ?>,
      sobre: <?= json_encode(isset($poliza)?$poliza["sobre"]:"") ?>,
      anunciado: <?= isset($poliza) && !empty($poliza["anunciado"]) ? "new Date(".json_encode($poliza["anunciado"]).")" : "null" ?>,
      lugar: <?= json_encode(isset($poliza)?$poliza["lugar"]:"") ?>,
      marca: <?= json_encode(isset($poliza)?$poliza["marca"]:"") ?>,
      nos: <?= isset($poliza) ? json_encode((float) $poliza["nos"]) : '""' ?>,
      peso: <?= isset($poliza) ? json_encode((float) $poliza["peso"]) : '""' ?>,
      bultos: <?= isset($poliza) ? json_encode((float) $poliza["bultos"]) : '""' ?>,
      contenido: <?= json_encode(isset($poliza)?$poliza["contenido"]:"")?>,
      asegurado: <?= isset($poliza) ? json_encode((float) $poliza["asegurado"]) : '""' ?>,
      porcentaje: <?= isset($poliza) ? json_encode((float) $poliza["porcentaje"]) : '""' ?>,
      observaciones:<?= json_encode( isset($poliza)?$poliza["observaciones"]:"") ?>,
      embarcado_por: <?= json_encode(isset($poliza)?$poliza["embarcado_por"]:"") ?>,
      iva: <?= isset($poliza) && is_numeric($poliza["iva"]) ? json_encode((float) $poliza["iva"]) : '0.15' ?>,
      ivaPer: <?= isset($poliza) && is_numeric($poliza["iva"]) ? json_encode(round((float) $poliza["iva"] * 100, 2)) : '15' ?>,
      ssc: <?= isset($poliza) && is_numeric($poliza["ssc"]) ? json_encode((float) $poliza["ssc"]) : '0.005' ?>,
      dde: <?= isset($poliza) && is_numeric($poliza["dde"]) ? json_encode((float) $poliza["dde"]) : '0' ?>,
      cscvs: <?= isset($poliza) && is_numeric($poliza["cscvs"]) ? json_encode((float) $poliza["cscvs"]) : '0.035' ?>,
      estado: <?= json_encode(isset($poliza)?$poliza["estado"]:"" )?>
    };
    $scope.documentRecipients = {
      seleccionados: defaultDocumentRecipient,
      documento: defaultDocumentRecipient,
      frontal: defaultDocumentRecipient,
      reverso: defaultDocumentRecipient,
      certificacion: defaultDocumentRecipient,
    };
    $scope.emailInput = {
      seleccionados: '',
      documento: '',
      frontal: '',
      reverso: '',
      certificacion: ''
    };
    $scope.selectedDocuments = {
      documento: true,
      frontal: true,
      reverso: true,
      certificacion: true
    };
    $scope.isSending = {};

    $scope.getRecipientList = function(key) {
      if (!$scope.documentRecipients[key]) return [];
      return $scope.documentRecipients[key].split(', ').filter(Boolean);
    };

    $scope.isValidEmail = function(email) {
      var re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
      return re.test(email);
    };

    $scope.addEmail = function(key, email) {
      email = email.trim();
      if (!email) return;
      var current = $scope.getRecipientList(key);
      if (current.indexOf(email) === -1) {
        current.push(email);
        $scope.documentRecipients[key] = current.join(', ');
      }
    };

    $scope.removeEmail = function(key, index) {
      var current = $scope.getRecipientList(key);
      current.splice(index, 1);
      $scope.documentRecipients[key] = current.join(', ');
    };

    $scope.handleEmailKey = function($event, key) {
      if ($event.keyCode === 13 || $event.keyCode === 188 || $event.keyCode === 186) {
        $event.preventDefault();
        $scope.addEmailFromInput(key);
      }
    };

    $scope.addEmailFromInput = function(key) {
      var input = $scope.emailInput[key];
      if (input) {
        var emails = input.split(/[\s,;]+/);
        emails.forEach(function(e) { $scope.addEmail(key, e); });
        $scope.emailInput[key] = '';
      }
    };

    $scope.getSelectedDocumentKeys = function() {
      return Object.keys($scope.selectedDocuments || {}).filter(function(key) {
        return !!$scope.selectedDocuments[key];
      });
    };

    $scope.historyItems = initialHistoryItems;
    $scope.historyCount = initialHistoryItems.length;
    $scope.historyQuery = '';
    $scope.currentHistoryHref = window.location.pathname.replace(/\/$/, '') || '/';

    $scope.reset = function(){
      $scope.poliza = angular.copy($scope.poliza_clean);
    }

    $scope.scheduleHistorySearch = function () {
      if (historySearchTimeout) {
        clearTimeout(historySearchTimeout);
      }

      var query = ($scope.historyQuery || '').trim();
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
        var onSuccess =  function(data, status, headers, config) {
            alert(data.data.message);

            if (data.data && data.data.data) {
              $scope.poliza = angular.copy(data.data.data);
              $scope.poliza_clean = angular.copy(data.data.data);
              defaultDocumentRecipient = (data.data.data.cliente_email || '').trim();
              $scope.documentRecipients.seleccionados = normalizeRecipients(defaultDocumentRecipient);
              $scope.documentRecipients.documento = normalizeRecipients(defaultDocumentRecipient);
              $scope.documentRecipients.frontal = normalizeRecipients(defaultDocumentRecipient);
              $scope.documentRecipients.reverso = normalizeRecipients(defaultDocumentRecipient);
            }

            if (data.data && data.data.historyItem) {
              $scope.upsertHistoryItem(data.data.historyItem);
              $scope.currentHistoryHref = data.data.historyItem.href;
            }

            if (data.data && data.data.redirectUrl) {
              window.history.replaceState({}, '', data.data.redirectUrl);
            }

            $scope.openDocumentsTab();

        };
        var onError = function (data, status, headers, config) {
          alert(data.data? (data.data.message || 'Error al guardar') : 'No se pudo guardar la poliza.');
        }
        $http.post('/', $scope.poliza)
            .then(onSuccess)
            .catch(onError);
    };
    
    $scope.generarFacturaSri = function(aplicacion) {
      if (!confirm('¿Generar facturacion SRI y reflejarla en el documento PDF de la poliza?')) return;
        
        $http.post('/facturacion/procesar/' + aplicacion)
            .then(function(response) {
                if (response.data.status === 'success') {
            alert('Éxito: ' + response.data.message + '\nEl documento PDF de la poliza ya puede mostrar los datos SRI.');
                } else {
                    alert('Error del servidor SRI: ' + response.data.message);
                }
            })
            .catch(function(error) {
                let msg = error.data && error.data.message ? error.data.message : 'Error desconocido al contactar facturador SRI';
                alert('Error en SRI: ' + msg);
            });
    };

      $scope.sendDocumentEmail = function (documentKey, aplicacion) {
        var recipient = ($scope.documentRecipients[documentKey] || '').trim();

        if (!recipient) {
          alert('Ingrese al menos un correo para enviar el documento.');
          return;
        }

        $scope.isSending[documentKey] = true;

        $http.post('/documentos/email', {
          email: recipient,
          documentKey: documentKey,
          aplicacion: aplicacion,
        })
          .then(function (response) {
            alert(response.data.message || 'Correo enviado exitosamente.');
          })
          .catch(function (error) {
            alert(error.data? (error.data.message || 'Error al enviar') : 'No se pudo enviar el correo.');
          })
          .finally(function() {
            $scope.isSending[documentKey] = false;
          });
      };

      $scope.sendSelectedDocuments = function (aplicacion) {
        var recipient = ($scope.documentRecipients.seleccionados || '').trim();
        var selectedKeys = $scope.getSelectedDocumentKeys();

        if (!recipient) {
          alert('Ingrese al menos un correo para enviar los documentos seleccionados.');
          return;
        }

        if (!selectedKeys.length) {
          alert('Seleccione al menos un documento para enviar.');
          return;
        }

        $scope.isSending.seleccionados = true;

        $http.post('/documentos/email', {
          email: recipient,
          documentKeys: selectedKeys,
          aplicacion: aplicacion,
        })
          .then(function (response) {
            alert(response.data.message || 'Correo enviado exitosamente.');
          })
          .catch(function (error) {
            alert(error.data? (error.data.message || 'Error al enviar') : 'No se pudo enviar el correo.');
          })
          .finally(function() {
            $scope.isSending.seleccionados = false;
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