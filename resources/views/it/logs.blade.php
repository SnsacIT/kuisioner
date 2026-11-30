<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="light">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="color-scheme" content="light">

  <title>IT Log Viewer | Kuisioner System</title>

  <link rel="icon" href="{{ asset(config('app.favicon')) }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" />
  <link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
  <link href="{{ asset('assets/css/app.css') }}" rel="stylesheet">

  <style>
    :root {
      color-scheme: light;
      --bs-primary: #000080;
      --bs-primary-rgb: 0, 0, 128;
      --bs-link-color: #000080;
      --bs-link-hover-color: #00005c;
      --it-blue-start: navy;
      --it-blue-end: #001a5c;
      --it-blue-thead: #000066;
      --it-blue-border: rgba(0, 0, 128, 0.22);
      --it-card-radius: 1rem;
    }

    .btn-primary {
      --bs-btn-bg: #000080;
      --bs-btn-border-color: #000080;
      --bs-btn-hover-bg: #000066;
      --bs-btn-hover-border-color: #00005c;
      --bs-btn-active-bg: #00005c;
      --bs-btn-active-border-color: #00004d;
    }

    .btn-outline-primary {
      --bs-btn-color: #000080;
      --bs-btn-border-color: #000080;
      --bs-btn-hover-bg: #000080;
      --bs-btn-hover-border-color: #000080;
      --bs-btn-active-bg: #000066;
      --bs-btn-active-border-color: #000066;
    }

    .text-primary,
    .text-primary-emphasis {
      color: #000080 !important;
    }

    html {
      overflow-x: hidden;
      overflow-x: clip;
      overflow-y: auto;
      font-family: "Nunito", sans-serif;
    }

    body {
      height: auto !important;
      min-height: 100vh;
      min-height: 100dvh;
      overflow-x: clip !important;
      overflow-y: visible !important;
      font-family: "Nunito", sans-serif;
    }

    .it-card {
      border-radius: var(--it-card-radius) !important;
      border: 1px solid var(--bs-border-color);
      overflow: visible;
    }

    .it-card-header-blue {
      background: linear-gradient(135deg, var(--it-blue-start) 0%, var(--it-blue-end) 100%);
      color: #ffffff;
      border-bottom: 0;
      padding: 0.85rem 1.25rem;
      border-top-left-radius: calc(var(--it-card-radius) - 1px);
      border-top-right-radius: calc(var(--it-card-radius) - 1px);
      align-items: safe center;
    }

    /* Hapus clearfix ::after AdminLTE di app.css agar tidak menjadi flex item ke-3 */
    .it-card > .card-header::after,
    .it-card > .card-body::after,
    .it-card > .card-footer::after {
      display: none !important;
      content: none !important;
    }

    .it-soft-panel {
      background-color: var(--bs-tertiary-bg);
      border: 1px solid var(--bs-border-color);
      border-radius: 0.85rem;
    }

    .it-table-shell {
      border-radius: 0.85rem;
      border: 1px solid var(--bs-border-color);
      overflow: hidden;
    }

    .it-table-shell.table-responsive {
      overflow-x: auto;
      overflow-y: hidden;
    }

    @supports (overflow: clip) {
      .it-table-shell:not(.table-responsive) {
        overflow: clip;
      }
    }

    .it-table-blue thead th,
    .dt-scroll-head .it-table-blue thead th {
      background: linear-gradient(180deg, var(--it-blue-start) 0%, var(--it-blue-thead) 100%) !important;
      color: #ffffff !important;
      border-color: rgba(255, 255, 255, 0.16) !important;
      font-weight: 700;
      vertical-align: middle;
      white-space: nowrap;
    }

    /* Warna ikon sort DataTables agar tetap terbaca jelas di atas header biru */
    .it-table-blue thead th .dt-column-order::before,
    .it-table-blue thead th .dt-column-order::after {
      color: rgba(255, 255, 255, 0.85) !important;
    }

    .it-logs-dt-wrap .dt-container {
      padding: 0;
    }

    .it-logs-dt-wrap .dt-container > .row:first-child,
    .it-logs-dt-wrap .dt-container > .row:last-child {
      padding: 0.85rem 1.15rem;
      margin: 0;
      align-items: center;
    }

    .it-logs-dt-wrap .dt-container > .row:first-child {
      background-color: var(--bs-tertiary-bg);
      border-bottom: 1px solid var(--bs-border-color);
    }

    .it-logs-dt-wrap .dt-container > .row:last-child {
      background-color: var(--bs-tertiary-bg);
      border-top: 1px solid var(--bs-border-color);
    }

    .it-logs-dt-wrap .dt-search input,
    .it-logs-dt-wrap .dt-length select {
      border-radius: 0.65rem;
    }

    .it-logs-dt-wrap .pagination {
      gap: 0.25rem;
      margin-bottom: 0;
    }

    .it-logs-dt-wrap .pagination .page-link {
      border-radius: 0.55rem !important;
    }

    .it-logs-dt-wrap .pagination .page-item.active .page-link {
      background-color: var(--it-blue-start);
      border-color: var(--it-blue-start);
      color: #ffffff;
    }

    .it-logs-dt-wrap .dt-scroll-head {
      border-top-left-radius: 0.8rem;
      border-top-right-radius: 0.8rem;
      /* Pertahankan overflow: hidden agar sinkronisasi scrollLeft DataTables tetap berjalan */
      overflow: hidden;
    }

    .it-logs-dt-wrap .dt-scroll {
      border: 1px solid var(--bs-border-color);
      border-radius: 0.85rem;
      overflow: hidden;
    }

    @supports (overflow: clip) {
      .it-logs-dt-wrap .dt-scroll {
        overflow: clip;
      }
    }

    .it-logs-dt-wrap .dt-scroll-body {
      --dt-scrollbar-thumb: #64748b;
      --dt-scrollbar-track: #f1f5f9;
      overscroll-behavior: contain;
      scrollbar-width: thin;
      scrollbar-color: var(--dt-scrollbar-thumb) var(--dt-scrollbar-track);
    }

    .it-logs-dt-wrap .dt-scroll-body:focus-visible {
      outline: 2px solid var(--bs-primary);
      outline-offset: -2px;
    }

    @supports not (scrollbar-color: auto) {
      .it-logs-dt-wrap .dt-scroll-body {
        scrollbar-width: auto;
      }

      .it-logs-dt-wrap .dt-scroll-body::-webkit-scrollbar {
        width: 10px;
        height: 10px;
      }

      .it-logs-dt-wrap .dt-scroll-body::-webkit-scrollbar-thumb {
        background: var(--dt-scrollbar-thumb);
        border-radius: 999px;
      }

      .it-logs-dt-wrap .dt-scroll-body::-webkit-scrollbar-track {
        background: var(--dt-scrollbar-track);
      }
    }

    .it-action-btn {
      min-inline-size: 24px;
      min-block-size: 28px;
      border-radius: 0.6rem;
    }

    .it-status-pill {
      font-size: 0.78rem;
      font-weight: 700;
      padding: 0.35em 0.65em;
    }

    /* Native modal <dialog> untuk Lihat Konteks */
    dialog.it-context-dialog {
      width: min(860px, calc(100vw - 1.5rem));
      max-height: min(88vh, 820px);
      margin: auto;
      padding: 0;
      border: 1px solid var(--it-blue-border);
      border-radius: 1.1rem;
      background-color: var(--bs-body-bg);
      color: var(--bs-body-color);
      overflow: hidden;
    }

    dialog.it-context-dialog[open] {
      display: flex;
      flex-direction: column;
    }

    dialog.it-context-dialog:modal {
      overscroll-behavior: contain;
    }

    dialog.it-context-dialog::backdrop {
      background-color: rgba(15, 23, 42, 0.58);
      backdrop-filter: blur(3px);
      overflow: hidden;
      overscroll-behavior: contain;
    }

    .it-context-dialog-body {
      overflow-y: auto;
      overscroll-behavior: contain;
      padding: 1.15rem 1.25rem;
    }

    /* Component-specific light/dark theme eksklusif dalam box kode terpadu */
    .it-code-box {
      border-radius: 0.9rem;
      border-width: 1px;
      border-style: solid;
      overflow: hidden;
    }

    .it-code-box-header {
      padding: 0.55rem 0.9rem;
      border-bottom-width: 1px;
      border-bottom-style: solid;
    }

    .it-context-code {
      padding: 0.85rem 1rem 1rem;
      max-height: 44vh;
      overflow: auto;
      white-space: pre-wrap;
      word-break: break-word;
      font-size: 0.83rem;
      line-height: 1.5;
      background: transparent;
      color: inherit;
    }

    .it-code-icon-btn {
      min-inline-size: 30px;
      min-block-size: 30px;
      padding: 0.25rem 0.45rem;
      border-radius: 0.45rem;
      border: 0;
      background: transparent;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      line-height: 1;
      transition: background-color 0.15s ease, color 0.15s ease;
    }

    .it-code-box[data-payload-theme="dark"] {
      color-scheme: only dark;
      background-color: #2b2d31;
      color: #e2e8f0;
      border-color: #3f4248;
      scrollbar-color: #6b7280 #2b2d31;
      --tok-key: #7dd3fc;
      --tok-string: #86efac;
      --tok-number: #fcd34d;
      --tok-bool: #c084fc;
      --tok-punct: #9ca3af;
      --tok-trace-head: #fde047;
      --tok-trace-frame: #7dd3fc;
    }

    .it-code-box[data-payload-theme="dark"] .it-code-box-header {
      color: #e5e7eb;
      border-bottom-color: rgba(255, 255, 255, 0.08);
    }

    .it-code-box[data-payload-theme="dark"] .it-code-icon-btn {
      color: #cbd5e1;
    }

    .it-code-box[data-payload-theme="dark"] .it-code-icon-btn:hover,
    .it-code-box[data-payload-theme="dark"] .it-code-icon-btn:focus-visible {
      background-color: rgba(255, 255, 255, 0.12);
      color: #ffffff;
    }

    .it-code-box[data-payload-theme="light"] {
      color-scheme: only light;
      background-color: #f8fafc;
      color: #0f172a;
      border-color: var(--bs-border-color);
      scrollbar-color: #94a3b8 #e9ecef;
      --tok-key: #0550ae;
      --tok-string: #116329;
      --tok-number: #b45309;
      --tok-bool: #7c3aed;
      --tok-punct: #64748b;
      --tok-trace-head: #b45309;
      --tok-trace-frame: #0550ae;
    }

    .it-code-box[data-payload-theme="light"] .it-code-box-header {
      background-color: #f1f5f9;
      color: #334155;
      border-bottom-color: var(--bs-border-color);
    }

    .it-code-box[data-payload-theme="light"] .it-code-icon-btn {
      color: #475569;
    }

    .it-code-box[data-payload-theme="light"] .it-code-icon-btn:hover,
    .it-code-box[data-payload-theme="light"] .it-code-icon-btn:focus-visible {
      background-color: rgba(15, 23, 42, 0.08);
      color: #0f172a;
    }

    .it-code-icon-btn.is-copied {
      background-color: rgba(25, 135, 84, 0.22) !important;
      color: #4ade80 !important;
    }

    .it-code-box[data-payload-theme="light"] .it-code-icon-btn.is-copied {
      background-color: rgba(25, 135, 84, 0.14) !important;
      color: #15803d !important;
    }

    .it-code-icon-btn.is-copy-failed {
      background-color: rgba(220, 53, 69, 0.22) !important;
      color: #f87171 !important;
    }

    .it-context-code .tok-key { color: var(--tok-key); font-weight: 600; }
    .it-context-code .tok-string { color: var(--tok-string); }
    .it-context-code .tok-number { color: var(--tok-number); }
    .it-context-code .tok-bool { color: var(--tok-bool); font-style: italic; font-weight: 600; }
    .it-context-code .tok-punct { color: var(--tok-punct); }
    .it-context-code .tok-trace-head { color: var(--tok-trace-head); font-weight: 600; }
    .it-context-code .tok-trace-frame { color: var(--tok-trace-frame); }

    .it-meta-tile {
      background-color: #ffffff;
      border: 1px solid var(--bs-border-color);
      border-radius: 0.8rem;
      padding: 0.6rem 0.85rem;
      height: 100%;
      box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
    }

    .it-meta-label {
      font-size: 0.68rem;
      font-weight: 800;
      letter-spacing: 0.04em;
      text-transform: uppercase;
      color: #64748b;
      margin-bottom: 0.25rem;
      display: flex;
      align-items: center;
      gap: 0.35rem;
    }

    .it-meta-val {
      font-size: 0.84rem;
      color: #0f172a;
      line-height: 1.4;
      word-break: break-word;
    }

    .it-meta-question {
      background-color: #f8fafc;
      border: 1px solid #cbd5e1;
      border-radius: 0.8rem;
      padding: 0.65rem 0.85rem;
    }

    .it-meta-message {
      border-radius: 0.8rem;
      padding: 0.7rem 0.9rem;
      border: 1px solid var(--bs-border-color);
      border-left-width: 4px;
    }

    .it-meta-message.is-danger {
      background-color: #fef2f2;
      border-color: #fecaca;
      border-left-color: #dc3545;
    }

    .it-meta-message.is-danger .it-meta-label {
      color: #b91c1c;
    }

    .it-meta-message.is-warning {
      background-color: #fffbeb;
      border-color: #fde68a;
      border-left-color: #f59e0b;
    }

    .it-meta-message.is-warning .it-meta-label {
      color: #b45309;
    }

    .it-meta-message.is-info {
      background-color: #f0f9ff;
      border-color: #bae6fd;
      border-left-color: #0d6efd;
    }

    .it-meta-message.is-info .it-meta-label {
      color: #000080;
    }

    /* Select2 & Keyword Autocomplete selaras SNS Navy Rounded */
    .select2-container--bootstrap-5 .select2-selection {
      border-radius: 0.65rem !important;
      min-height: 34px;
    }

    .select2-container--bootstrap-5.select2-container--focus .select2-selection,
    .select2-container--bootstrap-5.select2-container--open .select2-selection {
      border-color: #000080 !important;
      box-shadow: 0 0 0 0.2rem rgba(0, 0, 128, 0.18) !important;
    }

    .select2-container--bootstrap-5 .select2-dropdown {
      border-radius: 0.75rem !important;
      border-color: rgba(0, 0, 128, 0.25);
      box-shadow: 0 0.65rem 1.4rem rgba(15, 23, 42, 0.14);
      overflow: hidden;
    }

    .select2-container--bootstrap-5 .select2-dropdown .select2-results__options .select2-results__option.select2-results__option--highlighted {
      background-color: #eef2ff !important;
      color: #0f172a !important;
    }

    .select2-container--bootstrap-5 .select2-dropdown .select2-results__options .select2-results__option.select2-results__option--selected {
      background-color: #000080 !important;
      color: #ffffff !important;
    }

    .text-sns-dark {
      color: #000080;
    }

    .select2-container--bootstrap-5 .select2-dropdown .select2-results__options .select2-results__option.select2-results__option--selected .text-body-secondary,
    .select2-container--bootstrap-5 .select2-dropdown .select2-results__options .select2-results__option.select2-results__option--selected .text-sns-dark {
      color: rgba(255, 255, 255, 0.92) !important;
    }

    .it-suggest-menu {
      position: absolute;
      top: calc(100% + 4px);
      left: 0;
      min-width: max(100%, 300px);
      max-width: min(92vw, 420px);
      max-height: 260px;
      overflow-y: auto;
      background-color: #ffffff;
      border: 1px solid rgba(0, 0, 128, 0.24);
      border-radius: 0.75rem;
      box-shadow: 0 0.65rem 1.4rem rgba(15, 23, 42, 0.16);
      z-index: 1060;
      padding: 0.3rem;
    }

    .it-suggest-item {
      display: block;
      width: 100%;
      text-align: left;
      border: 0;
      background: transparent;
      border-radius: 0.55rem;
      padding: 0.45rem 0.65rem;
      font-size: 0.82rem;
      color: #0f172a;
      cursor: pointer;
    }

    .it-suggest-item:hover,
    .it-suggest-item.is-active {
      background-color: #eef2ff;
    }

    dialog.it-help-dialog {
      width: min(940px, calc(100vw - 1.5rem));
    }

    .it-help-key {
      font-size: 0.8rem;
      font-weight: 700;
      color: #000080;
      background-color: #eef2ff;
      border: 1px solid rgba(0, 0, 128, 0.16);
      border-radius: 0.45rem;
      padding: 0.12rem 0.45rem;
      display: inline-block;
    }

    @media (prefers-reduced-motion: reduce) {
      * {
        transition-duration: 0.01ms !important;
      }
    }
  </style>
</head>

@php
  $contextMap = [];
  foreach ($entries as $idx => $entry) {
      $contextMap['main-' . $idx] = [
          'datetime' => $entry['datetime'],
          'level' => $entry['level'],
          'status' => $entry['status'],
          'status_label' => $entry['status_label'],
          'status_long' => $entry['status_long'],
          'event' => $entry['event'],
          'nip' => $entry['nip'],
          'nama' => $entry['nama'],
          'ip' => $entry['ip'],
          'method' => $entry['method'],
          'path' => $entry['path'],
          'cabang_nama' => $entry['cabang_nama'],
          'step_label' => $entry['step_label'],
          'kuisioner_id' => $entry['kuisioner_id'],
          'cid' => $entry['cid'],
          'qid' => $entry['qid'],
          'pertanyaan_text' => $entry['pertanyaan_text'],
          'message' => $entry['message'],
          'summary_text' => $entry['summary_text'],
          'detail' => $entry['detail'],
      ];
  }
  if ($lookupResult && !empty($lookupResult['logs'])) {
      foreach ($lookupResult['logs'] as $nIdx => $nLog) {
          $contextMap['nip-' . $nIdx] = [
              'datetime' => $nLog['datetime'],
              'level' => $nLog['level'],
              'status' => $nLog['status'],
              'status_label' => $nLog['status_label'],
              'status_long' => $nLog['status_long'],
              'event' => $nLog['event'],
              'nip' => $nLog['nip'],
              'nama' => $nLog['nama'],
              'ip' => $nLog['ip'],
              'method' => $nLog['method'],
              'path' => $nLog['path'],
              'cabang_nama' => $nLog['cabang_nama'],
              'step_label' => $nLog['step_label'],
              'kuisioner_id' => $nLog['kuisioner_id'],
              'cid' => $nLog['cid'],
              'qid' => $nLog['qid'],
              'pertanyaan_text' => $nLog['pertanyaan_text'],
              'message' => $nLog['message'],
              'summary_text' => $nLog['summary_text'],
              'detail' => $nLog['detail'],
          ];
      }
  }
@endphp

<body class="bg-body-tertiary">
  <span id="copyStatusLive" class="visually-hidden" role="status" aria-live="polite"></span>

  {{-- NAVBAR BASIC --}}
  <nav class="navbar navbar-expand bg-white shadow-sm border-bottom mb-3" aria-label="Navigasi IT Log">
    <div class="container-fluid px-3 flex-wrap gap-2">
      <div class="d-flex align-items-center gap-2">
        <img src="{{ asset('assets/img/logo-sns.png') }}" alt="Logo SNS.AC" style="height: 30px; width: auto;">
        <span class="badge bg-dark rounded-pill px-3 py-1" aria-current="page">IT Error Log</span>
      </div>

      <div class="d-flex flex-wrap align-items-center gap-2">
        <a href="{{ route('rules.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3" aria-label="Buka halaman Kuisioner">
          <i class="bi bi-card-checklist me-1" aria-hidden="true"></i>Kuisioner
        </a>
        @if((auth()->user()->role ?? 0) >= 2)
          <a href="{{ route('report.index') }}" class="btn btn-outline-primary btn-sm rounded-pill px-3" aria-label="Buka halaman Rekap Kuisioner">
            <i class="bi bi-speedometer2 me-1" aria-hidden="true"></i>Rekap
          </a>
        @endif
        <button type="button" class="btn btn-outline-primary btn-sm rounded-pill px-3" id="openLogHelpBtn">
          <i class="bi bi-question-circle me-1" aria-hidden="true"></i>Panduan Log
        </button>

        <span class="small text-muted d-none d-sm-inline">
          <i class="bi bi-person-badge me-1" aria-hidden="true"></i>{{ auth()->user()->nama ?? auth()->user()->nip }} ({{ auth()->user()->nip }})
        </span>

        <form action="{{ route('logout') }}" method="POST" class="m-0">
          @csrf
          <button type="submit" class="btn btn-outline-danger btn-sm rounded-3">
            <i class="bi bi-box-arrow-right me-1" aria-hidden="true"></i>Keluar
          </button>
        </form>
      </div>
    </div>
  </nav>

  <main class="container-fluid px-3 pb-4" id="itLogsContainer">
    {{-- PANEL CEK CEPAT NIP (READ-ONLY) --}}
    <div class="card it-card shadow-sm mb-3">
      <div class="card-header it-card-header-blue d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
          <h6 class="mb-0 fw-bold"><i class="bi bi-person-vcard me-2"></i>Cek Cepat NIP (Read-Only)</h6>
          <small class="text-white text-opacity-75">Cek status whitelist login, progres cabang/jawaban di DB, dan log error untuk 1 NIP.</small>
        </div>
      </div>
      <div class="card-body">
        <form id="lookupNipForm" method="GET" action="{{ route('it.logs.index') }}" class="row g-2 align-items-end">
          <input type="hidden" name="file" value="{{ $selectedFile }}">
          <input type="hidden" name="scope" value="{{ $scopeFilter }}">
          <input type="hidden" name="status" value="{{ $statusFilter }}">
          <input type="hidden" name="limit" value="{{ $limit }}">
          <input type="hidden" name="q" value="{{ $keyword }}">

          <div class="col-12 col-md-6 col-lg-5">
            <label for="lookupNipSelect" class="form-label small fw-semibold mb-1">NIP / Nama Pelapor</label>
            <select
              id="lookupNipSelect"
              name="lookup_nip"
              class="form-select form-select-sm"
              style="width: 100%;"
              data-placeholder="Ketik NIP atau Nama pelapor (contoh: 2103240111 / Muttaqien)...">
              <option value=""></option>
              @if($lookupNip !== '')
                @php
                  $selectedUserName = ($lookupResult && !empty($lookupResult['user']) && !empty($lookupResult['user']->nama))
                    ? ' — ' . $lookupResult['user']->nama
                    : '';
                @endphp
                <option value="{{ $lookupNip }}" selected>{{ $lookupNip }}{{ $selectedUserName }}</option>
              @endif
            </select>
          </div>
          <div class="col-12 col-md-4 col-lg-3 d-flex gap-2">
            <button type="submit" class="btn btn-primary btn-sm rounded-3 px-3">
              <i class="bi bi-person-check me-1"></i>Cek NIP
            </button>
            @if($lookupNip !== '')
              <a href="{{ route('it.logs.index', ['file' => $selectedFile, 'scope' => $scopeFilter, 'status' => $statusFilter, 'limit' => $limit, 'q' => $keyword]) }}" class="btn btn-outline-secondary btn-sm rounded-3 px-3">Tutup</a>
            @endif
          </div>
        </form>

        @if($lookupResult)
          <div class="mt-3 pt-3 border-top">
            <div class="row g-3 mb-3 small">
              <div class="col-12 col-lg-6">
                <div class="p-3 it-soft-panel h-100">
                  <div class="fw-bold text-primary mb-2"><i class="bi bi-person-lines-fill me-1"></i>Informasi Akun</div>
                  @if($lookupResult['user'])
                    <div><strong>NIP:</strong> {{ $lookupResult['user']->nip }} &mdash; <strong>Nama:</strong> {{ $lookupResult['user']->nama ?? '-' }}</div>
                    <div><strong>Role:</strong> {{ $lookupResult['role_label'] }} | <strong>Posisi:</strong> {{ $lookupResult['user']->posisi ?? '-' }}</div>
                    <div><strong>Dealer / Cabang:</strong> {{ $lookupResult['user']->dealer ?? '-' }} / {{ $lookupResult['user']->cabang ?? '-' }}</div>
                    <div><strong>Last Login (HR/API):</strong> {{ $lookupResult['user']->last_login_at ?? '-' }}</div>
                    @if($lookupResult['user']->delete_at)
                      <div class="text-danger fw-semibold mt-1">Status Akun: Nonaktif / Dihapus ({{ $lookupResult['user']->delete_at }})</div>
                    @endif
                  @else
                    <div class="text-danger">User dengan NIP <code>{{ $lookupResult['nip'] }}</code> tidak ditemukan pada data akun.</div>
                  @endif
                </div>
              </div>
              <div class="col-12 col-lg-6">
                <div class="p-3 it-soft-panel h-100">
                  <div class="fw-bold text-primary mb-2"><i class="bi bi-key me-1"></i>Akses Login Aplikasi Kuisioner</div>
                  <div class="mb-2 d-flex flex-wrap align-items-center gap-1">
                    <strong>Status Izin Login:</strong>
                    @if($lookupResult['in_whitelist'])
                      <span class="badge rounded-pill text-bg-success">Terdaftar (Boleh Login)</span>
                    @else
                      <span class="badge rounded-pill text-bg-danger">BELUM TERDAFTAR ("Anda tidak memiliki akses")</span>
                    @endif
                    @if($lookupResult['is_it_admin'])
                      <span class="badge rounded-pill text-bg-primary">IT Admin</span>
                    @endif
                  </div>
                  <div class="text-body-secondary">
                    Total riwayat kuisioner ditampilkan: {{ count($lookupResult['kuisioners']) }} (maks. 10 terbaru) |
                    Log error di file aktif: {{ count($lookupResult['logs']) }}
                  </div>
                </div>
              </div>
            </div>

            <div class="fw-bold small mb-2 text-primary"><i class="bi bi-list-check me-1"></i>Progres Pengisian Kuisioner &amp; Cabang</div>
            @if(count($lookupResult['kuisioners']) > 0)
              <div class="table-responsive it-table-shell mb-3">
                <table class="table table-sm table-hover align-middle mb-0 it-table-blue" style="font-size: 0.82rem;">
                  <thead>
                    <tr>
                      <th style="width: 75px;">ID</th>
                      <th style="width: 145px;">Mulai</th>
                      <th style="width: 120px;">Status</th>
                      <th style="width: 120px;">Terjawab</th>
                      <th>Daftar Cabang</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach($lookupResult['kuisioners'] as $k)
                      <tr>
                        <td class="font-monospace">#{{ $k['id'] }}</td>
                        <td class="font-monospace text-nowrap">{{ $k['created_at'] }}</td>
                        <td>
                          @if($k['is_selesai'])
                            <span class="badge rounded-pill text-bg-success">Selesai</span>
                          @else
                            <span class="badge rounded-pill text-bg-secondary">Belum Selesai</span>
                          @endif
                          @if($k['has_duplicate_current'])
                            <div class="badge rounded-pill text-bg-danger mt-1">Cabang Saat Ini Ganda ({{ $k['null_end_count'] }}x)</div>
                          @endif
                        </td>
                        <td>
                          {{ $k['total_jawaban'] }} / {{ $k['total_cabang'] }} cabang
                          @if(!$k['is_selesai'] && $k['idle_minutes'] !== null && $k['total_jawaban'] < $k['total_cabang'] && $k['idle_minutes'] >= 120)
                            <div class="text-danger small">Idle {{ $k['idle_minutes'] }} mnt</div>
                          @endif
                        </td>
                        <td>
                          @forelse($k['cabangs'] as $cb)
                            <div class="mb-1">
                              <span class="font-monospace text-body-secondary">#{{ $cb->id }}</span>
                              <strong>{{ $cb->cabang ?? ('ID ' . $cb->dealercabang_id) }}</strong>
                              ({{ $cb->start_date ?? '?' }} s/d {{ $cb->end_date ?? 'Saat Ini' }})
                              @if($cb->jawaban_id)
                                <span class="badge rounded-pill text-bg-success">Tersimpan ({{ $cb->jawaban_created_at }})</span>
                              @else
                                <span class="badge rounded-pill text-bg-warning">Belum Tersimpan</span>
                              @endif
                            </div>
                          @empty
                            <span class="text-body-secondary">Belum mengisi data cabang</span>
                          @endforelse
                        </td>
                      </tr>
                    @endforeach
                  </tbody>
                </table>
              </div>
            @else
              <div class="it-soft-panel small p-3 mb-3 text-body-secondary">NIP ini belum pernah memulai pengisian kuisioner.</div>
            @endif

            @if(count($lookupResult['logs']) > 0)
              <div class="fw-bold small mb-2 text-primary"><i class="bi bi-journal-text me-1"></i>Log Error Terbaru NIP {{ $lookupResult['nip'] }} (di {{ $selectedFile }})</div>
              <div class="list-group it-table-shell small">
                @foreach($lookupResult['logs'] as $nIdx => $nLog)
                  <div class="list-group-item py-2">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                      <div class="d-flex flex-wrap align-items-center gap-1">
                        <span class="font-monospace text-body-secondary">{{ $nLog['datetime'] }}</span>
                        <span class="badge rounded-pill {{ ($nLog['status'] ?? null) === 0 ? 'text-bg-dark' : 'text-bg-secondary' }}">{{ $nLog['status_label'] ?? ($nLog['status'] ?? $nLog['level']) }}</span>
                        <code class="ms-1">{{ $nLog['event'] }}</code>
                        @if($nLog['step_label'] !== '' || $nLog['cabang_nama'] !== '')
                          <span class="badge rounded-pill text-bg-info">{{ trim($nLog['step_label'] . ' ' . $nLog['cabang_nama']) }}</span>
                        @endif
                      </div>
                      <div class="d-flex align-items-center gap-1">
                        @if($nLog['detail'] !== '')
                          <button
                            type="button"
                            class="btn btn-outline-primary btn-sm it-action-btn px-2 py-0 btn-view-context"
                            data-context-key="nip-{{ $nIdx }}"
                            aria-label="Lihat konteks log NIP {{ $nLog['datetime'] }}">
                            <i class="bi bi-braces me-1" aria-hidden="true"></i>Konteks
                          </button>
                        @endif
                        <button
                          type="button"
                          class="btn btn-outline-secondary btn-sm it-action-btn px-2 py-0 btn-copy-text"
                          data-copy-key="nip-{{ $nIdx }}"
                          aria-label="Salin ringkasan log NIP {{ $nLog['datetime'] }}">
                          <i class="bi bi-clipboard me-1" aria-hidden="true"></i><span>Salin</span>
                        </button>
                      </div>
                    </div>
                    <div class="mt-1">{{ $nLog['message'] }}</div>
                    @if($nLog['pertanyaan_text'] !== '')
                      <div class="text-body-secondary mt-1">Soal {{ $nLog['qid'] ? '#' . $nLog['qid'] : '' }}: {{ $nLog['pertanyaan_text'] }}</div>
                    @endif
                  </div>
                @endforeach
              </div>
            @else
              <div class="text-body-secondary small">Tidak ada log error untuk NIP ini pada file <code>{{ $selectedFile ?: '-' }}</code>.</div>
            @endif
          </div>
        @endif
      </div>
    </div>

    {{-- CARD FILTER LOG --}}
    <div class="card it-card shadow-sm mb-3">
      <div class="card-header it-card-header-blue d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
          <h5 class="mb-0 fw-bold"><i class="bi bi-funnel me-2"></i>Filter &amp; Ringkasan Log</h5>
          <small class="text-white text-opacity-75">
            @if($selectedFile)
              File aktif: <code class="text-white bg-white bg-opacity-25 px-2 py-0 rounded-2">{{ $selectedFile }}</code> ({{ $fileSizeKb }} KB, membaca maksimal 256 KB terakhir)
              @if($fileSizeKb > 256)
                <span class="badge rounded-pill text-bg-warning ms-1">Terpotong &gt;256 KB (entri terbaru saja)</span>
              @endif
            @else
              Belum ada file log yang terbentuk.
            @endif
          </small>
        </div>
        <div class="d-flex flex-wrap justify-content-md-end gap-1 small align-items-center">
          <span class="badge rounded-pill bg-white text-primary it-status-pill">Total: {{ $summary['total'] }}</span>
          <span class="badge rounded-pill text-bg-dark it-status-pill">Jaringan/JS: {{ $summary['c0'] }}</span>
          <span class="badge rounded-pill text-bg-warning it-status-pill">419: {{ $summary['c419'] }}</span>
          <span class="badge rounded-pill text-bg-warning it-status-pill">401: {{ $summary['c401'] }}</span>
          <span class="badge rounded-pill text-bg-info it-status-pill">403: {{ $summary['c403'] }}</span>
          <span class="badge rounded-pill text-bg-info it-status-pill">404: {{ $summary['c404'] }}</span>
          <span class="badge rounded-pill text-bg-danger it-status-pill">5xx/Error: {{ $summary['c5xx'] }}</span>
        </div>
      </div>

      <div class="card-body">
        <form method="GET" action="{{ route('it.logs.index') }}" class="row g-2 align-items-end">
          <input type="hidden" name="lookup_nip" value="{{ $lookupNip }}">

          <div class="col-12 col-md-3">
            <label for="filterFile" class="form-label small fw-semibold mb-1">File Log</label>
            <select id="filterFile" name="file" class="form-select form-select-sm rounded-3">
              @forelse($availableFiles as $file)
                <option value="{{ $file }}" @selected($file === $selectedFile)>{{ $file }}</option>
              @empty
                <option value="">-- Tidak ada file --</option>
              @endforelse
            </select>
          </div>

          <div class="col-6 col-md-2">
            <label for="filterScope" class="form-label small fw-semibold mb-1">Scope</label>
            <select id="filterScope" name="scope" class="form-select form-select-sm rounded-3">
              <option value="all" @selected($scopeFilter === 'all')>Semua Event</option>
              <option value="kuisioner" @selected($scopeFilter === 'kuisioner')>Error Pengisian Saja</option>
              <option value="login" @selected($scopeFilter === 'login')>Gagal Login Saja</option>
            </select>
          </div>

          <div class="col-6 col-md-2">
            <label for="filterStatus" class="form-label small fw-semibold mb-1">Status HTTP</label>
            <select id="filterStatus" name="status" class="form-select form-select-sm rounded-3">
              <option value="" @selected($statusFilter === '')>Semua</option>
              <option value="0" @selected($statusFilter === '0')>Jaringan / JS Client (Tanpa HTTP)</option>
              <option value="419" @selected($statusFilter === '419')>419 (CSRF/Session)</option>
              <option value="401" @selected($statusFilter === '401')>401 (Auth/Login)</option>
              <option value="403" @selected($statusFilter === '403')>403 (Forbidden/Sesi)</option>
              <option value="404" @selected($statusFilter === '404')>404 (Not Found)</option>
              <option value="422" @selected($statusFilter === '422')>422 (Validasi)</option>
              <option value="5xx" @selected($statusFilter === '5xx')>5xx / Error</option>
            </select>
          </div>

          <div class="col-6 col-md-1">
            <label for="filterLimit" class="form-label small fw-semibold mb-1">Baris</label>
            <select id="filterLimit" name="limit" class="form-select form-select-sm rounded-3">
              <option value="100" @selected($limit === 100)>100</option>
              <option value="250" @selected($limit === 250)>250</option>
              <option value="500" @selected($limit === 500)>500</option>
            </select>
          </div>

          <div class="col-6 col-md-2 position-relative">
            <label for="filterKeyword" class="form-label small fw-semibold mb-1">Cari di Server</label>
            <input id="filterKeyword" type="text" name="q" value="{{ $keyword }}" class="form-control form-control-sm rounded-3" placeholder="Ketik NIP / nama / pesan" autocomplete="off">
            <div id="keywordSuggestMenu" class="it-suggest-menu d-none" role="listbox" aria-label="Saran user NIP dan Nama"></div>
          </div>

          <div class="col-12 col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-primary btn-sm rounded-3 flex-grow-1">
              <i class="bi bi-funnel me-1"></i>Filter
            </button>
            <a href="{{ route('it.logs.index') }}" class="btn btn-outline-secondary btn-sm rounded-3">Reset</a>
          </div>
        </form>

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3 pt-3 border-top small">
          <div class="d-flex align-items-center gap-2">
            <label for="autoRefreshSelect" class="fw-semibold text-body-secondary mb-0">Auto-Refresh:</label>
            <select id="autoRefreshSelect" class="form-select form-select-sm rounded-3" style="width: auto;">
              <option value="0">Mati</option>
              <option value="15">15 detik</option>
              <option value="30">30 detik</option>
            </select>
            <span id="autoRefreshStatus" class="text-body-secondary"></span>
          </div>
          <a href="{{ request()->fullUrl() }}" class="btn btn-outline-primary btn-sm rounded-3 px-3">
            <i class="bi bi-arrow-clockwise me-1"></i>Muat Ulang
          </a>
        </div>
      </div>
    </div>

    {{-- TABEL LOG DATATABLES --}}
    <div class="card it-card shadow-sm">
      <div class="card-header it-card-header-blue d-flex flex-wrap justify-content-between align-items-center gap-2">
        <h6 class="mb-0 fw-bold"><i class="bi bi-table me-2"></i>Daftar Log Error Aplikasi</h6>
        <small class="text-white text-opacity-75 text-md-end">
          Dimuat {{ count($entries) }} dari {{ $filteredTotal }} baris cocok &bull; Zona waktu: WIB (Asia/Jakarta)
        </small>
      </div>

      <div class="card-body p-3 it-logs-dt-wrap">
        <table id="itLogsTable" class="table table-striped table-hover align-middle w-100 mb-0 it-table-blue" style="font-size: 0.85rem;">
          <thead>
            <tr>
              <th style="width: 145px;">Waktu</th>
              <th class="text-center" style="width: 80px;">Status</th>
              <th style="width: 185px;">Event</th>
              <th style="width: 175px;">User / NIP</th>
              <th style="width: 245px;">Endpoint &amp; Tahap</th>
              <th style="min-width: 300px;">Pesan &amp; Aksi</th>
            </tr>
          </thead>
          <tbody>
            @foreach($entries as $idx => $entry)
              @php
                $st = $entry['status'];
                $isSevere = ($st ?? 0) >= 500 || in_array($entry['level'], ['ERROR', 'CRITICAL', 'ALERT', 'EMERGENCY'], true);
                $badgeClass = $isSevere
                  ? 'text-bg-danger'
                  : ($st === 0 ? 'text-bg-dark' : (in_array($st, [419, 401], true) ? 'text-bg-warning' : 'text-bg-secondary'));
              @endphp
              <tr>
                <td class="text-nowrap font-monospace">{{ $entry['datetime'] }}</td>
                <td class="text-center">
                  <span class="badge rounded-pill {{ $badgeClass }} it-status-pill">{{ $entry['status_label'] ?? ($st !== null ? $st : $entry['level']) }}</span>
                </td>
                <td class="font-monospace">{{ $entry['event'] }}</td>
                <td>
                  <div class="fw-semibold">{{ $entry['nip'] }}</div>
                  @if($entry['nama'] !== '')
                    <div class="text-body-secondary small">{{ $entry['nama'] }}</div>
                  @endif
                  <div class="text-body-secondary small">IP: {{ $entry['ip'] }}</div>
                </td>
                <td>
                  <div class="font-monospace">{{ trim($entry['method'] . ' ' . $entry['path']) ?: '-' }}</div>
                  @if($entry['step_label'] !== '' || $entry['cabang_nama'] !== '')
                    <div class="mt-1 d-flex flex-wrap gap-1">
                      @if($entry['step_label'] !== '')
                        <span class="badge rounded-pill text-bg-info">{{ $entry['step_label'] }}</span>
                      @endif
                      @if($entry['cabang_nama'] !== '')
                        <span class="badge rounded-pill text-bg-warning">{{ $entry['cabang_nama'] }}</span>
                      @endif
                    </div>
                  @endif
                  @if($entry['kuisioner_id'] || $entry['cid'] || $entry['qid'])
                    <div class="text-body-secondary small mt-1">
                      @if($entry['kuisioner_id']) k_id={{ $entry['kuisioner_id'] }} @endif
                      @if($entry['cid']) cid={{ $entry['cid'] }} @endif
                      @if($entry['qid']) qid={{ $entry['qid'] }} @endif
                    </div>
                  @endif
                </td>
                <td>
                  <div class="fw-medium">{{ $entry['message'] }}</div>
                  @if($entry['pertanyaan_text'] !== '')
                    <div class="text-body-secondary small mt-1">
                      <strong>Pertanyaan:</strong> {{ $entry['pertanyaan_text'] }}
                    </div>
                  @endif
                  <div class="mt-2 d-flex flex-wrap gap-2">
                    @if($entry['detail'] !== '')
                      <button
                        type="button"
                        class="btn btn-outline-primary btn-sm it-action-btn px-2 py-1 btn-view-context"
                        data-context-key="main-{{ $idx }}"
                        aria-label="Lihat konteks log {{ $entry['datetime'] }}">
                        <i class="bi bi-braces me-1" aria-hidden="true"></i>Lihat Konteks
                      </button>
                    @endif
                    <button
                      type="button"
                      class="btn btn-outline-secondary btn-sm it-action-btn px-2 py-1 btn-copy-text"
                      data-copy-key="main-{{ $idx }}"
                      aria-label="Salin ringkasan log {{ $entry['datetime'] }}">
                      <i class="bi bi-clipboard me-1" aria-hidden="true"></i><span>Salin</span>
                    </button>
                  </div>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </main>

  {{-- MODAL POPUP NATIVE <dialog> LIHAT KONTEKS --}}
  <dialog id="logContextDialog" class="it-context-dialog shadow-lg" closedby="any" aria-labelledby="logContextTitle">
    <div class="it-card-header-blue d-flex justify-content-between align-items-center gap-2">
      <div class="d-flex flex-wrap align-items-center gap-2">
        <span class="badge rounded-pill bg-white text-primary fw-bold" id="logContextStatusBadge">-</span>
        <h1 class="h6 mb-0 fw-bold" id="logContextTitle">Detail Konteks Log</h1>
      </div>
      <div class="d-flex align-items-center gap-2">
        <button
          type="button"
          class="btn btn-outline-light btn-sm rounded-pill px-2 py-0"
          id="openHelpFromContextBtn"
          title="Lihat panduan arti field &amp; langkah penanganan"
          aria-label="Buka panduan arti field dan penanganan error">
          <i class="bi bi-question-circle me-1" aria-hidden="true"></i>Panduan
        </button>
        <form method="dialog" class="m-0">
          <button type="submit" class="btn-close btn-close-white" aria-label="Tutup modal konteks"></button>
        </form>
      </div>
    </div>

    <div class="it-context-dialog-body">
      <div class="mb-3 small" id="logContextMeta"></div>

      <div class="it-code-box" id="logContextCodeBox" data-payload-theme="dark">
        <div class="it-code-box-header d-flex justify-content-between align-items-center">
          <div class="d-flex align-items-center gap-2 font-monospace small fw-semibold">
            <i class="bi bi-code-slash" aria-hidden="true"></i>
            <span id="logContextFormatLabel">JSON</span>
          </div>
          <div class="d-flex align-items-center gap-1">
            <button
              type="button"
              class="btn btn-sm it-code-icon-btn"
              id="payloadThemeToggleBtn"
              title="Ubah tema payload (Dark / Light)"
              aria-label="Ubah tema payload ke Light Mode">
              <i class="bi bi-sun" id="payloadThemeToggleIcon" aria-hidden="true"></i>
            </button>
            <button
              type="button"
              class="btn btn-sm it-code-icon-btn btn-copy-text"
              id="modalCopyJsonBtn"
              data-copy-text=""
              title="Salin payload konteks"
              aria-label="Salin payload konteks ke clipboard">
              <i class="bi bi-clipboard" aria-hidden="true"></i>
            </button>
          </div>
        </div>
        <pre class="it-context-code mb-0"><code id="logContextJson"></code></pre>
      </div>
    </div>

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 px-3 py-2 border-top bg-body-tertiary">
      <button
        type="button"
        class="btn btn-outline-primary btn-sm it-action-btn px-3 btn-copy-text"
        id="modalCopySummaryBtn"
        data-copy-text="">
        <i class="bi bi-clipboard me-1" aria-hidden="true"></i><span>Salin Ringkasan</span>
      </button>
      <form method="dialog" class="m-0">
        <button type="submit" class="btn btn-outline-secondary btn-sm rounded-3 px-3" autofocus>Tutup</button>
      </form>
    </div>
  </dialog>

  {{-- MODAL PANDUAN PENANGANAN LOG & KAMUS STATUS IT --}}
  @php
    $helpKeys = [
      ['key' => 'event', 'source' => 'Status', 'desc' => 'Kode jenis kejadian error yang tercatat (daftar lengkap beserta tindakannya ada pada tabel Panduan Event di bawah).'],
      ['key' => 'http_status', 'source' => 'Status', 'desc' => 'Kode respons HTTP server (401, 403, 404, 409, 419, 422, 500), atau 0 bila kegagalan terjadi pada jaringan maupun browser pengguna.'],
      ['key' => 'nip', 'source' => 'Identitas', 'desc' => 'Nomor Induk Pegawai pengguna pelapor atau input NIP yang dikirim saat login gagal.'],
      ['key' => 'nama', 'source' => 'Identitas', 'desc' => 'Nama lengkap akun pengguna yang login (kosong bila error terjadi sebelum autentikasi).'],
      ['key' => 'role', 'source' => 'Identitas', 'desc' => 'Level peran pengguna: 0 = Mekanik (Default), 1 = ATL, 2 = SOH, 3 = Back Office.'],
      ['key' => 'method', 'source' => 'Lokasi', 'desc' => 'Metode permintaan HTTP yang dikirim browser saat kejadian berlangsung (misalnya GET atau POST).'],
      ['key' => 'path', 'source' => 'Lokasi', 'desc' => 'Alamat URL endpoint yang diakses pengguna saat kejadian terjadi.'],
      ['key' => 'route_name', 'source' => 'Lokasi', 'desc' => 'Nama rute aplikasi tujuan pada server bila URL terdaftar di router.'],
      ['key' => 'kuisioner_id', 'source' => 'Referensi', 'desc' => 'ID sesi pengisian kuisioner yang aktif (juga menampung ID sesi bermasalah pada event sesi kedaluwarsa, hilang, atau ghost session).'],
      ['key' => 'cid', 'source' => 'Referensi', 'desc' => 'ID data cabang penempatan yang sedang diisi atau disimpan pengguna.'],
      ['key' => 'cabang_nama', 'source' => 'Lokasi', 'desc' => 'Nama cabang atau dealer yang sedang diisi atau dipilih pengguna saat kejadian.'],
      ['key' => 'step_label', 'source' => 'Lokasi', 'desc' => 'Label posisi tahap pengisian untuk IT, misalnya "Tahap Awal 2/3: Cabang Saat Ini" atau "Tahap 17 dari 17".'],
      ['key' => 'step_id', 'source' => 'Lokasi', 'desc' => 'Pengenal unik langkah di antarmuka pengguna (misalnya rules_start, cabang_saat_ini, utama1, atau submit).'],
      ['key' => 'step_type', 'source' => 'Lokasi', 'desc' => 'Kategori tahap antarmuka, seperti rules, cabang_current, cabang_history, utama1, konfirmasi, essay, atau page.'],
      ['key' => 'qid', 'source' => 'Lokasi', 'desc' => 'ID pertanyaan yang sedang aktif ketika error terjadi di halaman soal.'],
      ['key' => 'pertanyaan_text', 'source' => 'Lokasi', 'desc' => 'Cuplikan teks pertanyaan yang terbuka di layar pengguna (maksimal 500 karakter).'],
      ['key' => 'ip', 'source' => 'Perangkat', 'desc' => 'Alamat IP perangkat pelapor yang mengirim permintaan ke server.'],
      ['key' => 'user_agent', 'source' => 'Perangkat', 'desc' => 'Informasi browser, sistem operasi, serta perangkat HP atau komputer yang dipakai pengguna.'],
      ['key' => 'text_status', 'source' => 'Koneksi', 'desc' => 'Status teknis kegagalan dari sisi browser, seperti timeout, error, parsererror, js_error, atau promise_rejection.'],
      ['key' => 'online', 'source' => 'Koneksi', 'desc' => 'Status koneksi jaringan browser menurut perangkat saat error muncul (1 = online, 0 = offline).'],
      ['key' => 'occurred_at', 'source' => 'Koneksi', 'desc' => 'Waktu asli (format ISO UTC) ketika error pertama kali terjadi di perangkat sebelum antrean terkirim.'],
      ['key' => 'failed_fields', 'source' => 'Validasi', 'desc' => 'Daftar nama field formulir yang gagal validasi 422 (data sensitif seperti password dan jawaban tidak pernah dicatat).'],
      ['key' => 'exception', 'source' => 'Teknis Server', 'desc' => 'Nama class exception PHP ketika terjadi gangguan internal pada server (HTTP 500).'],
      ['key' => 'file', 'source' => 'Teknis Server', 'desc' => 'Path file kode di server tempat exception internal terjadi.'],
      ['key' => 'line', 'source' => 'Teknis Server', 'desc' => 'Nomor baris kode di server tempat exception terjadi (sertakan bersama exception dan file saat eskalasi ke developer).'],
    ];

    $helpEvents = [
      ['event' => 'login_invalid_credentials', 'status' => '401', 'desc' => 'NIP atau password yang dimasukkan pengguna tidak sesuai.', 'action' => 'Minta pengguna memeriksa kembali NIP dan password sebelum mencoba login ulang.'],
      ['event' => 'login_access_denied', 'status' => '403', 'desc' => 'NIP pengguna belum terdaftar dalam daftar izin akses aplikasi kuisioner.', 'action' => 'Cek status izin login di Cek Cepat NIP, lalu eskalasi ke admin sistem bila NIP perlu didaftarkan.'],
      ['event' => 'unauthenticated', 'status' => '401', 'desc' => 'Sesi autentikasi habis atau tidak valid saat aplikasi mengirim request API maupun AJAX JSON.', 'action' => 'Minta pengguna login ulang sebelum mencoba aksi kembali.'],
      ['event' => 'unauthenticated_redirect', 'status' => '401', 'desc' => 'Sesi autentikasi habis saat membuka halaman web atau mengirim form HTML sehingga diarahkan ke halaman login.', 'action' => 'Minta pengguna login ulang sebelum mengisi kembali.'],
      ['event' => 'csrf_session_expired', 'status' => '419', 'desc' => 'Halaman dibiarkan terbuka terlalu lama sehingga token keamanan halaman kedaluwarsa.', 'action' => 'Ingatkan pengguna menyalin jawaban esai yang sedang diketik (jika ada), lalu muat ulang halaman atau login ulang.'],
      ['event' => 'kuisioner_session_invalid', 'status' => '403', 'desc' => 'Sesi pengisian kuisioner kosong atau tidak ditemukan saat membuka halaman aturan cabang, form cabang, maupun halaman pertanyaan.', 'action' => 'Cek progres cabang pengguna di Cek Cepat NIP dan arahkan mulai ulang lewat halaman aturan bila belum tercatat.'],
      ['event' => 'store_jawaban_session_expired', 'status' => '403', 'desc' => 'Sesi pengisian kuisioner habis ketika pengguna menekan Simpan Cabang di halaman pertanyaan.', 'action' => 'Ingatkan pengguna menyalin jawaban esai terlebih dulu, login ulang, lalu cek di Cek Cepat NIP cabang mana yang belum tersimpan.'],
      ['event' => 'submit_all_session_missing', 'status' => '403', 'desc' => 'Sesi pengisian atau datanya tidak ditemukan ketika pengguna menekan Kirim Semua pada tahap akhir.', 'action' => 'Cek di Cek Cepat NIP apakah semua cabang sudah berstatus Tersimpan; eskalasi ke developer bila data kuisioner hilang.'],
      ['event' => 'keep_alive_session_missing', 'status' => '403', 'desc' => 'Ping perpanjangan sesi otomatis gagal karena sesi pengisian sudah berakhir atau sudah diselesaikan di tab lain.', 'action' => 'Ingatkan pengguna jangan langsung menutup halaman bila masih ada jawaban esai yang perlu diamankan sebelum login ulang.'],
      ['event' => 'kuisioner_duplicate_current_cabang', 'status' => '409', 'desc' => 'Pengguna mengirim dua data cabang aktif sekaligus (umumnya karena klik ganda atau membuka dua tab bersamaan).', 'action' => 'Cek daftar cabang di Cek Cepat NIP; jika terdapat lebih dari satu cabang berstatus "Saat Ini", laporkan ke admin data atau developer sebelum penarikan rekap.'],
      ['event' => 'kuisioner_empty_cabang', 'status' => '400', 'desc' => 'Pengguna mencoba membuka halaman pertanyaan tanpa mengisi data cabang penempatan terlebih dahulu.', 'action' => 'Arahkan pengguna melengkapi data cabang penempatan dari alur awal kuisioner.'],
      ['event' => 'kuisioner_ghost_session', 'status' => '404', 'desc' => 'Pengguna membuka halaman rules namun browser masih membawa ID sesi lama yang datanya tidak lagi ditemukan.', 'action' => 'Sesi lama dibersihkan otomatis; cek progres sebelumnya di Cek Cepat NIP dan arahkan mulai ulang.'],
      ['event' => 'store_jawaban_invalid_cabang', 'status' => '404', 'desc' => 'ID cabang (cid) yang dikirim tidak cocok dengan kuisioner aktif pengguna (umumnya akibat membuka dua tab berbeda).', 'action' => 'Minta pengguna menutup tab ganda lalu cek status cabang aktif di Cek Cepat NIP.'],
      ['event' => 'validation_failed', 'status' => '422', 'desc' => 'Isian formulir belum lengkap atau formatnya belum sesuai ketentuan wajib.', 'action' => 'Periksa daftar kolom pada field failed_fields agar pengguna melengkapi isian yang kurang.'],
      ['event' => 'client_network_error', 'status' => 'Jaringan (Tanpa HTTP)', 'desc' => 'Koneksi internet perangkat terputus atau melewati batas waktu tunggu saat menyimpan jawaban.', 'action' => 'Cek di Cek Cepat NIP apakah cabang sudah berstatus "Tersimpan" atau belum sebelum meminta pengguna mengirim ulang.'],
      ['event' => 'client_js_error', 'status' => 'JS Error (Client)', 'desc' => 'Terjadi kendala eksekusi skrip JavaScript atau promise di browser pengguna.', 'action' => 'Salin ringkasan atau detail log lalu teruskan ke developer beserta step_label dan step_id yang tercatat.'],
      ['event' => 'server_error', 'status' => '500', 'desc' => 'Terjadi error internal atau exception fatal pada server (misalnya query bermasalah atau layanan database tidak merespons).', 'action' => 'Salin ringkasan serta field exception, file, dan line dari detail konteks lalu laporkan ke developer.'],
      ['event' => 'reported_exception', 'status' => '4xx atau 5xx', 'desc' => 'Exception aplikasi yang tertangkap oleh pencatat error server.', 'action' => 'Salin detail konteks log lalu teruskan ke developer bila kejadian berulang.'],
      ['event' => 'http_error', 'status' => '4xx lain', 'desc' => 'Respons status HTTP error di luar kode khusus (misalnya 405 Method Not Allowed atau 429 Too Many Requests).', 'action' => 'Periksa field http_status, method, dan path pada detail konteks untuk mengetahui penyebab penolakan.'],
    ];
  @endphp

  <dialog id="logHelpDialog" class="it-context-dialog it-help-dialog shadow-lg" closedby="any" aria-labelledby="logHelpTitle">
    <div class="it-card-header-blue d-flex justify-content-between align-items-center gap-2">
      <div class="d-flex align-items-center gap-2">
        <i class="bi bi-book-half fs-5" aria-hidden="true"></i>
        <h1 class="h6 mb-0 fw-bold" id="logHelpTitle">Panduan Log &amp; Penanganan Error IT</h1>
      </div>
      <form method="dialog" class="m-0">
        <button type="submit" class="btn-close btn-close-white" aria-label="Tutup modal panduan"></button>
      </form>
    </div>

    <div class="it-context-dialog-body">
      <div class="it-meta-message is-info mb-3 small">
        <div class="it-meta-label"><i class="bi bi-hdd-stack" aria-hidden="true"></i>Cara Kerja Pencatatan Log &amp; Cek Cepat NIP</div>
        <div class="it-meta-val">
          Semua kejadian error dicatat dalam arsip log harian terpisah agar gangguan tetap terlacak meskipun layanan database sedang bermasalah.
          Sementara kartu <strong>Cek Cepat NIP</strong> menampilkan ringkasan akun dan progres pengisian cabang secara <em>read-only</em> (hanya baca, tanpa mengubah data maupun menampilkan isi jawaban responden).
        </div>
      </div>

      <div class="mb-3">
        <label for="helpFilterInput" class="form-label small fw-semibold mb-1">Cari Keterangan Field atau Event</label>
        <input
          type="search"
          id="helpFilterInput"
          class="form-control form-control-sm rounded-3"
          placeholder="Ketik kata kunci (contoh: cid, 419, jaringan, akses)..."
          autocomplete="off"
          autofocus>
      </div>

      <div id="helpEmptyNotice" class="alert alert-light border small py-2 d-none">
        Tidak ada field atau event yang cocok dengan kata kunci pencarian.
      </div>

      <div class="mb-3" id="helpKeysSection">
        <h2 class="h6 fw-bold text-primary mb-2"><i class="bi bi-braces me-1"></i>Arti Field Konteks Log</h2>
        <div class="table-responsive it-table-shell">
          <table class="table table-sm table-hover align-middle mb-0" style="font-size: 0.82rem;">
            <thead class="table-light">
              <tr>
                <th style="width: 220px;">Field</th>
                <th style="width: 150px;">Kategori</th>
                <th>Penjelasan</th>
              </tr>
            </thead>
            <tbody>
              @foreach($helpKeys as $hk)
                <tr data-help-item="{{ strtolower($hk['key'] . ' ' . $hk['source'] . ' ' . $hk['desc']) }}">
                  <td><code class="it-help-key">{{ $hk['key'] }}</code></td>
                  <td class="text-body-secondary">{{ $hk['source'] }}</td>
                  <td>{{ $hk['desc'] }}</td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>

      <div id="helpEventsSection">
        <h2 class="h6 fw-bold text-primary mb-2"><i class="bi bi-lightning-charge me-1"></i>Panduan Event &amp; Langkah Penanganan IT</h2>
        <div class="table-responsive it-table-shell">
          <table class="table table-sm table-hover align-middle mb-0" style="font-size: 0.82rem;">
            <thead class="table-light">
              <tr>
                <th style="width: 240px;">Event</th>
                <th style="width: 130px;">Status</th>
                <th>Penyebab &amp; Langkah Cepat IT</th>
              </tr>
            </thead>
            <tbody>
              @foreach($helpEvents as $he)
                <tr data-help-item="{{ strtolower($he['event'] . ' ' . $he['status'] . ' ' . $he['desc'] . ' ' . $he['action']) }}">
                  <td><code class="it-help-key">{{ $he['event'] }}</code></td>
                  <td><span class="badge rounded-pill text-bg-secondary">{{ $he['status'] }}</span></td>
                  <td>
                    <div>{{ $he['desc'] }}</div>
                    <div class="text-primary small fw-semibold mt-1"><i class="bi bi-arrow-return-right me-1"></i>{{ $he['action'] }}</div>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <div class="d-flex justify-content-end px-3 py-2 border-top bg-body-tertiary">
      <form method="dialog" class="m-0">
        <button type="submit" id="helpDialogBackBtn" class="btn btn-primary btn-sm rounded-3 px-3" value="back">
          <i class="bi bi-arrow-left me-1" aria-hidden="true"></i>Kembali
        </button>
      </form>
    </div>
  </dialog>

  <script id="itLogsContextData" type="application/json">@json($contextMap, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT)</script>

  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
  <script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/2.1.8/js/dataTables.bootstrap5.min.js"></script>

  <script>
    (function() {
      // 1. Parse Context Map untuk Tabel DataTables & Cek Cepat NIP
      var contextMap = {};
      try {
        var jsonNode = document.getElementById('itLogsContextData');
        contextMap = jsonNode ? JSON.parse(jsonNode.textContent || '{}') : {};
      } catch (e) {
        contextMap = {};
      }

      // 2. Payload Light / Dark Toggle (satu ikon kompak di dalam header box payload; halaman tetap Light Mode)
      var PAYLOAD_THEME_KEY = 'it_logs_payload_theme';
      var payloadCodeBox = document.getElementById('logContextCodeBox');
      var payloadThemeBtn = document.getElementById('payloadThemeToggleBtn');
      var payloadThemeIcon = document.getElementById('payloadThemeToggleIcon');

      function readStoredPayloadTheme() {
        try {
          var v = localStorage.getItem(PAYLOAD_THEME_KEY);
          return (v === 'light' || v === 'dark') ? v : 'dark';
        } catch (e) {
          return 'dark';
        }
      }

      function applyPayloadTheme(theme) {
        var resolved = theme === 'light' ? 'light' : 'dark';
        if (payloadCodeBox) {
          payloadCodeBox.setAttribute('data-payload-theme', resolved);
        }
        if (payloadThemeIcon && payloadThemeBtn) {
          if (resolved === 'dark') {
            payloadThemeIcon.className = 'bi bi-sun';
            payloadThemeBtn.setAttribute('title', 'Ubah payload ke Light Mode');
            payloadThemeBtn.setAttribute('aria-label', 'Ubah payload ke Light Mode');
          } else {
            payloadThemeIcon.className = 'bi bi-moon-stars';
            payloadThemeBtn.setAttribute('title', 'Ubah payload ke Dark Mode');
            payloadThemeBtn.setAttribute('aria-label', 'Ubah payload ke Dark Mode');
          }
        }
      }

      if (payloadThemeBtn) {
        payloadThemeBtn.addEventListener('click', function() {
          var current = (payloadCodeBox && payloadCodeBox.getAttribute('data-payload-theme')) === 'light' ? 'light' : 'dark';
          var next = current === 'dark' ? 'light' : 'dark';
          try {
            localStorage.setItem(PAYLOAD_THEME_KEY, next);
          } catch (e) {}
          applyPayloadTheme(next);
        });
      }

      window.addEventListener('storage', function(e) {
        if (e.key === PAYLOAD_THEME_KEY) {
          applyPayloadTheme(readStoredPayloadTheme());
        }
      });

      applyPayloadTheme(readStoredPayloadTheme());

      // 3. Pencarian Otomatis NIP & Nama (Select2 Cek Cepat NIP + Autocomplete Cari di Server) & DataTables
      var USER_SEARCH_URL = @json(route('it.logs.users'));
      var keywordInput = document.getElementById('filterKeyword');
      var suggestMenu = document.getElementById('keywordSuggestMenu');
      var suggestTimer = null;
      var suggestReqSeq = 0;

      function formatSelect2UserOption(item) {
        if (!item || !item.id) {
          return item && item.text ? item.text : '';
        }
        if (item.loading) {
          return item.text;
        }
        var wrap = document.createElement('div');
        wrap.className = 'py-1';

        if (item.isManualTag) {
          var manualTitle = document.createElement('div');
          manualTitle.className = 'fw-semibold text-sns-dark';
          manualTitle.textContent = 'Cek NIP manual: ' + item.id;
          wrap.appendChild(manualTitle);
          return wrap;
        }

        var topRow = document.createElement('div');
        topRow.className = 'd-flex flex-wrap align-items-center justify-content-between gap-2';

        var titleSpan = document.createElement('span');
        titleSpan.className = 'fw-bold text-sns-dark';
        var nipCode = document.createElement('span');
        nipCode.className = 'font-monospace me-1';
        nipCode.textContent = item.nip || item.id;
        titleSpan.appendChild(nipCode);
        if (item.nama) {
          titleSpan.appendChild(document.createTextNode('— ' + item.nama));
        }
        topRow.appendChild(titleSpan);

        if (typeof item.in_whitelist === 'boolean') {
          var badge = document.createElement('span');
          if (item.is_deleted) {
            badge.className = 'badge rounded-pill text-bg-danger';
            badge.textContent = 'Nonaktif';
          } else if (item.in_whitelist) {
            badge.className = 'badge rounded-pill text-bg-success';
            badge.textContent = 'Terdaftar';
          } else {
            badge.className = 'badge rounded-pill text-bg-warning';
            badge.textContent = 'Belum Whitelist';
          }
          topRow.appendChild(badge);
        }
        wrap.appendChild(topRow);

        var subParts = [];
        if (item.role_label && item.role_label !== '-') subParts.push('Role: ' + item.role_label);
        if (item.cabang) subParts.push(item.cabang);
        if (subParts.length > 0) {
          var sub = document.createElement('div');
          sub.className = 'small text-body-secondary';
          sub.textContent = subParts.join(' • ');
          wrap.appendChild(sub);
        }
        return wrap;
      }

      if (window.jQuery && window.jQuery.fn && window.jQuery.fn.select2) {
        var $lookupSelect = window.jQuery('#lookupNipSelect');
        $lookupSelect.select2({
          theme: 'bootstrap-5',
          selectionCssClass: 'select2--small',
          width: '100%',
          allowClear: true,
          tags: true,
          minimumInputLength: 0,
          placeholder: $lookupSelect.data('placeholder') || 'Ketik NIP atau Nama...',
          language: {
            searching: function() { return 'Mencari NIP / nama...'; },
            noResults: function() { return 'User tidak ditemukan di database.'; },
            errorLoading: function() { return 'Gagal memuat daftar user.'; }
          },
          ajax: {
            url: USER_SEARCH_URL,
            dataType: 'json',
            delay: 250,
            data: function(params) {
              return { q: params.term || '' };
            },
            processResults: function(data) {
              return { results: (data && data.results) ? data.results : [] };
            },
            cache: true
          },
          createTag: function(params) {
            var term = window.jQuery.trim(params.term || '');
            if (!term || /\s/.test(term)) {
              return null;
            }
            return {
              id: term,
              text: term,
              isManualTag: true
            };
          },
          templateResult: formatSelect2UserOption,
          templateSelection: function(item) {
            if (!item || !item.id) return item ? item.text : '';
            if (item.nama) return (item.nip || item.id) + ' — ' + item.nama;
            return item.text || item.id;
          }
        });

        $lookupSelect.on('select2:open', function() {
          var searchField = document.querySelector('.select2-container--open .select2-search__field');
          if (searchField) {
            searchField.setAttribute('placeholder', 'Ketik NIP atau nama user...');
          }
        });

        $lookupSelect.on('select2:select', function() {
          var form = document.getElementById('lookupNipForm');
          if (form) form.submit();
        });
      }

      function hideSuggestMenu() {
        if (suggestMenu) {
          suggestMenu.classList.add('d-none');
          suggestMenu.innerHTML = '';
        }
      }

      var suggestActiveIdx = -1;

      function setSuggestActive(idx) {
        if (!suggestMenu) return;
        var items = suggestMenu.querySelectorAll('.it-suggest-item');
        items.forEach(function(el, i) {
          el.classList.toggle('is-active', i === idx);
        });
        suggestActiveIdx = idx;
      }

      function renderSuggestMenu(items) {
        if (!suggestMenu || !keywordInput) return;
        suggestMenu.innerHTML = '';
        suggestActiveIdx = -1;
        if (!items || items.length === 0) {
          hideSuggestMenu();
          return;
        }
        items.forEach(function(item) {
          var btn = document.createElement('button');
          btn.type = 'button';
          btn.className = 'it-suggest-item';
          btn.setAttribute('role', 'option');
          btn.setAttribute('data-nip', item.nip || item.id);

          var title = document.createElement('div');
          title.className = 'fw-semibold text-sns-dark';
          title.textContent = (item.nip || item.id) + (item.nama ? (' — ' + item.nama) : '');
          btn.appendChild(title);

          var meta = [(item.role_label && item.role_label !== '-') ? ('Role: ' + item.role_label) : '', item.cabang].filter(Boolean).join(' • ');
          if (meta) {
            var sub = document.createElement('div');
            sub.className = 'small text-body-secondary';
            sub.textContent = meta;
            btn.appendChild(sub);
          }

          btn.addEventListener('mousedown', function(ev) {
            ev.preventDefault();
            keywordInput.value = item.nip || item.id;
            hideSuggestMenu();
          });
          suggestMenu.appendChild(btn);
        });
        suggestMenu.classList.remove('d-none');
      }

      if (keywordInput && suggestMenu) {
        keywordInput.addEventListener('input', function() {
          var q = keywordInput.value.trim();
          if (suggestTimer) clearTimeout(suggestTimer);
          if (q.length < 2) {
            hideSuggestMenu();
            return;
          }
          var mySeq = ++suggestReqSeq;
          suggestTimer = setTimeout(function() {
            if (window.jQuery && window.jQuery.ajax) {
              window.jQuery.ajax({
                url: USER_SEARCH_URL,
                type: 'GET',
                dataType: 'json',
                data: { q: q },
                success: function(res) {
                  if (mySeq !== suggestReqSeq) return;
                  renderSuggestMenu((res && res.results) ? res.results.slice(0, 10) : []);
                },
                error: function() {
                  if (mySeq !== suggestReqSeq) return;
                  suggestMenu.innerHTML = '';
                  suggestActiveIdx = -1;
                  var notice = document.createElement('div');
                  notice.className = 'px-3 py-2 small text-body-secondary';
                  notice.setAttribute('role', 'status');
                  notice.textContent = 'Saran user gagal dimuat — tetap bisa cari dengan tombol Filter.';
                  suggestMenu.appendChild(notice);
                  suggestMenu.classList.remove('d-none');
                }
              });
            }
          }, 220);
        });

        keywordInput.addEventListener('keydown', function(e) {
          if (suggestMenu.classList.contains('d-none')) {
            return;
          }
          var items = suggestMenu.querySelectorAll('.it-suggest-item');
          if (e.key === 'Escape') {
            hideSuggestMenu();
            return;
          }
          if (items.length === 0) return;
          if (e.key === 'ArrowDown') {
            e.preventDefault();
            setSuggestActive(suggestActiveIdx + 1 >= items.length ? 0 : suggestActiveIdx + 1);
          } else if (e.key === 'ArrowUp') {
            e.preventDefault();
            setSuggestActive(suggestActiveIdx - 1 < 0 ? items.length - 1 : suggestActiveIdx - 1);
          } else if (e.key === 'Enter' && suggestActiveIdx >= 0 && items[suggestActiveIdx]) {
            e.preventDefault();
            keywordInput.value = items[suggestActiveIdx].getAttribute('data-nip') || keywordInput.value;
            hideSuggestMenu();
          }
        });

        document.addEventListener('click', function(e) {
          if (e.target !== keywordInput && !suggestMenu.contains(e.target)) {
            hideSuggestMenu();
          }
        });
      }

      if (window.jQuery && window.jQuery.fn && window.jQuery.fn.DataTable) {
        var itLogsDt = window.jQuery('#itLogsTable').DataTable({
          order: [],
          pageLength: 25,
          lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, 'Semua']],
          scrollX: true,
          scrollY: '62vh',
          scrollCollapse: true,
          autoWidth: false,
          columnDefs: [
            { orderable: false, targets: [5] }
          ],
          initComplete: function() {
            var api = this.api();
            var dtContainer = api && api.table ? api.table().container() : null;
            var scrollBody = dtContainer ? dtContainer.querySelector('.dt-scroll-body') : null;
            if (scrollBody) {
              scrollBody.setAttribute('tabindex', '0');
              scrollBody.setAttribute('role', 'region');
              scrollBody.setAttribute('aria-label', 'Daftar Log Error Aplikasi');
            }
            api.columns.adjust();
          },
          language: {
            search: 'Cari cepat:',
            searchPlaceholder: 'Saring isi tabel...',
            lengthMenu: 'Tampilkan _MENU_ baris',
            info: 'Menampilkan _START_ - _END_ dari _TOTAL_ entri',
            infoEmpty: 'Menampilkan 0 entri',
            infoFiltered: '(disaring dari _MAX_ entri)',
            zeroRecords: 'Tidak ada baris yang cocok dengan pencarian tabel.',
            emptyTable: 'Belum ada data log yang sesuai filter server.',
            paginate: {
              first: 'Awal',
              previous: 'Sebelumnya',
              next: 'Berikutnya',
              last: 'Akhir'
            }
          }
        });

        var dtAdjustTimer = null;
        function scheduleDtAdjust() {
          if (dtAdjustTimer) {
            clearTimeout(dtAdjustTimer);
          }
          dtAdjustTimer = setTimeout(function() {
            itLogsDt.columns.adjust();
          }, 60);
        }

        window.jQuery('#itLogsTable').on('length.dt page.dt search.dt order.dt', scheduleDtAdjust);
        if (typeof ResizeObserver !== 'undefined') {
          var dtWrapEl = document.querySelector('.it-logs-dt-wrap');
          if (dtWrapEl) {
            new ResizeObserver(scheduleDtAdjust).observe(dtWrapEl);
          }
        }
      }

      // 4. Tombol Salin (Clipboard API + HTTP Fallback, tanpa disable button)
      var copyTimers = new WeakMap();
      var liveRegion = document.getElementById('copyStatusLive');
      var lastLiveMessage = '';

      function announceCopy(message) {
        if (!liveRegion) {
          return;
        }
        var msg = message;
        if (msg === lastLiveMessage) {
          msg = msg + '\u00A0';
        }
        lastLiveMessage = msg;
        liveRegion.textContent = '';
        requestAnimationFrame(function() {
          liveRegion.textContent = msg;
        });
      }

      function legacyCopy(text) {
        var previousFocus = document.activeElement;
        var field = document.createElement('textarea');
        field.value = text;
        field.setAttribute('readonly', '');
        field.style.cssText = 'position:fixed;inset-block-start:0;opacity:0';
        document.body.append(field);
        field.select();
        try {
          return document.execCommand('copy');
        } catch (e) {
          return false;
        } finally {
          field.remove();
          if (previousFocus && typeof previousFocus.focus === 'function') {
            previousFocus.focus({ preventScroll: true });
          }
        }
      }

      async function writeClipboard(text) {
        if (navigator.clipboard && window.isSecureContext) {
          try {
            await navigator.clipboard.writeText(text);
            return true;
          } catch (e) {
            return legacyCopy(text);
          }
        }
        return legacyCopy(text);
      }

      function showCopyFeedback(btn, ok) {
        var timer = copyTimers.get(btn);
        if (timer) {
          clearTimeout(timer);
        }

        var iconEl = btn.querySelector('i');
        var labelEl = btn.querySelector('span');
        var isIconBoxBtn = btn.classList.contains('it-code-icon-btn');
        if (!btn.dataset.origIcon && iconEl) {
          btn.dataset.origIcon = iconEl.className;
        }
        if (!btn.dataset.origLabel && labelEl) {
          btn.dataset.origLabel = labelEl.textContent;
        }

        if (isIconBoxBtn) {
          btn.classList.remove('is-copied', 'is-copy-failed');
          if (ok) {
            btn.classList.add('is-copied');
            if (iconEl) iconEl.className = 'bi bi-check-lg';
            announceCopy('Teks berhasil disalin');
          } else {
            btn.classList.add('is-copy-failed');
            announceCopy('Gagal menyalin teks');
          }

          copyTimers.set(btn, setTimeout(function() {
            btn.classList.remove('is-copied', 'is-copy-failed');
            if (iconEl && btn.dataset.origIcon) {
              iconEl.className = btn.dataset.origIcon;
            }
          }, 1600));
          return;
        }

        if (!btn.dataset.origStyleClass) {
          btn.dataset.origStyleClass = btn.classList.contains('btn-primary')
            ? 'btn-primary'
            : (btn.classList.contains('btn-outline-primary') ? 'btn-outline-primary' : 'btn-outline-secondary');
        }

        btn.classList.remove('btn-outline-secondary', 'btn-outline-primary', 'btn-primary', 'btn-success', 'btn-danger');
        if (ok) {
          btn.classList.add('btn-success');
          if (iconEl) iconEl.className = 'bi bi-check-lg me-1';
          if (labelEl) labelEl.textContent = 'Tersalin';
          announceCopy('Teks berhasil disalin');
        } else {
          btn.classList.add('btn-danger');
          if (labelEl) labelEl.textContent = 'Gagal Salin';
          announceCopy('Gagal menyalin teks');
        }

        copyTimers.set(btn, setTimeout(function() {
          btn.classList.remove('btn-success', 'btn-danger');
          btn.classList.add(btn.dataset.origStyleClass || 'btn-outline-secondary');
          if (iconEl && btn.dataset.origIcon) {
            iconEl.className = btn.dataset.origIcon;
          }
          if (labelEl && btn.dataset.origLabel) {
            labelEl.textContent = btn.dataset.origLabel;
          }
        }, 1600));
      }

      // 5. Modal Popup Native <dialog> untuk Lihat Konteks
      var dialogEl = document.getElementById('logContextDialog');
      var dialogTitle = document.getElementById('logContextTitle');
      var dialogStatus = document.getElementById('logContextStatusBadge');
      var dialogMeta = document.getElementById('logContextMeta');
      var dialogJson = document.getElementById('logContextJson');
      var dialogFormatLabel = document.getElementById('logContextFormatLabel');
      var modalCopySummaryBtn = document.getElementById('modalCopySummaryBtn');
      var modalCopyJsonBtn = document.getElementById('modalCopyJsonBtn');
      var JSON_TOKEN_RE = /("(?:\\.|[^"\\])*")(\s*:)|("(?:\\.|[^"\\])*")|\b(true|false|null)\b|(-?\d+(?:\.\d+)?(?:[eE][+-]?\d+)?)|([{}[\]:,])/g;

      function escapeHtml(str) {
        return String(str == null ? '' : str)
          .replace(/&/g, '&amp;')
          .replace(/</g, '&lt;')
          .replace(/>/g, '&gt;')
          .replace(/"/g, '&quot;')
          .replace(/'/g, '&#39;');
      }

      function highlightJson(text) {
        var out = '';
        var lastIndex = 0;
        JSON_TOKEN_RE.lastIndex = 0;
        var match;
        while ((match = JSON_TOKEN_RE.exec(text)) !== null) {
          if (match.index > lastIndex) {
            out += escapeHtml(text.slice(lastIndex, match.index));
          }
          if (match[1] !== undefined) {
            out += '<span class="tok-key">' + escapeHtml(match[1]) + '</span>' +
              '<span class="tok-punct">' + escapeHtml(match[2]) + '</span>';
          } else if (match[3] !== undefined) {
            out += '<span class="tok-string">' + escapeHtml(match[3]) + '</span>';
          } else if (match[4] !== undefined) {
            out += '<span class="tok-bool">' + escapeHtml(match[4]) + '</span>';
          } else if (match[5] !== undefined) {
            out += '<span class="tok-number">' + escapeHtml(match[5]) + '</span>';
          } else if (match[6] !== undefined) {
            out += '<span class="tok-punct">' + escapeHtml(match[6]) + '</span>';
          }
          lastIndex = JSON_TOKEN_RE.lastIndex;
        }
        if (lastIndex < text.length) {
          out += escapeHtml(text.slice(lastIndex));
        }
        return out;
      }

      function highlightPlainLog(text) {
        return String(text || '').split(/\r\n|\r|\n/).map(function(line) {
          if (/^\[[^\]]+\]/.test(line)) {
            return '<span class="tok-trace-head">' + escapeHtml(line) + '</span>';
          }
          if (/^\s*#\d+\s+/.test(line)) {
            return '<span class="tok-trace-frame">' + escapeHtml(line) + '</span>';
          }
          if (/^\[stacktrace\]$/i.test(line.trim())) {
            return '<span class="tok-bool">' + escapeHtml(line) + '</span>';
          }
          return escapeHtml(line);
        }).join('\n');
      }

      function formatHighlightedPayload(rawText) {
        var trimmed = String(rawText || '').trim();
        if (trimmed !== '' && (trimmed.charAt(0) === '{' || trimmed.charAt(0) === '[')) {
          try {
            JSON.parse(trimmed);
            return { format: 'JSON', html: highlightJson(rawText) };
          } catch (e) {}
        }
        return { format: 'LOG', html: highlightPlainLog(rawText) };
      }

      function resolveMethodBadgeClass(method) {
        var m = String(method || '').toUpperCase();
        if (m === 'POST') return 'text-bg-primary';
        if (m === 'GET') return 'text-bg-success';
        if (m === 'DELETE') return 'text-bg-danger';
        if (m === 'PUT' || m === 'PATCH') return 'text-bg-warning';
        return 'text-bg-secondary';
      }

      function resolveMessageSeverityClass(ctx) {
        var st = ctx.status;
        var lvl = String(ctx.level || '').toUpperCase();
        if ((st !== null && st !== undefined && st >= 500) || ['ERROR', 'CRITICAL', 'ALERT', 'EMERGENCY'].indexOf(lvl) !== -1) {
          return 'is-danger';
        }
        if (st === 0 || st === 401 || st === 403 || st === 419 || st === 422) {
          return 'is-warning';
        }
        return 'is-info';
      }

      function openContextModal(ctx) {
        if (!dialogEl || !ctx) {
          return;
        }
        var statusLabel = ctx.status_long
          ? ctx.status_long
          : (ctx.status === 0
              ? (ctx.event === 'client_js_error' ? 'JS Error (Client)' : 'Jaringan (Tanpa HTTP)')
              : (ctx.status !== null && ctx.status !== undefined ? ('HTTP ' + ctx.status) : (ctx.level || 'INFO')));
        dialogStatus.textContent = statusLabel;
        dialogTitle.textContent = ctx.event || 'Detail Konteks Log';

        var userHtml = '<span class="badge rounded-pill text-bg-dark font-monospace me-1">' + escapeHtml(ctx.nip || '-') + '</span>';
        if (ctx.nama) {
          userHtml += '<span class="fw-semibold">' + escapeHtml(ctx.nama) + '</span> ';
        }
        userHtml += '<span class="badge rounded-pill bg-light text-secondary border font-monospace mt-1">IP: ' + escapeHtml(ctx.ip || '-') + '</span>';

        var endpointHtml = '';
        if (ctx.method) {
          endpointHtml += '<span class="badge rounded-pill ' + resolveMethodBadgeClass(ctx.method) + ' font-monospace me-1">' + escapeHtml(ctx.method) + '</span>';
        }
        endpointHtml += '<span class="font-monospace fw-semibold text-primary-emphasis">' + escapeHtml(ctx.path || '-') + '</span>';
        var idRefs = [];
        if (ctx.kuisioner_id) idRefs.push('k_id=' + ctx.kuisioner_id);
        if (ctx.cid) idRefs.push('cid=' + ctx.cid);
        if (ctx.qid) idRefs.push('qid=' + ctx.qid);
        if (idRefs.length > 0) {
          endpointHtml += '<div class="text-body-secondary font-monospace mt-1" style="font-size: 0.74rem;">' + escapeHtml(idRefs.join(' • ')) + '</div>';
        }

        var stepBadges = [];
        if (ctx.step_label) {
          stepBadges.push('<span class="badge rounded-pill text-bg-info">' + escapeHtml(ctx.step_label) + '</span>');
        }
        if (ctx.cabang_nama) {
          stepBadges.push('<span class="badge rounded-pill text-bg-warning">' + escapeHtml(ctx.cabang_nama) + '</span>');
        }
        var stepHtml = stepBadges.length > 0
          ? '<div class="d-flex flex-wrap gap-1">' + stepBadges.join('') + '</div>'
          : '<span class="text-body-secondary">-</span>';

        var htmlParts = [
          '<div class="row g-2">',
          '  <div class="col-12 col-md-6"><div class="it-meta-tile">',
          '    <div class="it-meta-label"><i class="bi bi-clock text-primary" aria-hidden="true"></i>Waktu</div>',
          '    <div class="it-meta-val font-monospace fw-semibold">' + escapeHtml(ctx.datetime || '-') + ' <span class="badge rounded-pill bg-light text-secondary border ms-1">WIB</span></div>',
          '  </div></div>',
          '  <div class="col-12 col-md-6"><div class="it-meta-tile">',
          '    <div class="it-meta-label"><i class="bi bi-person-badge text-primary" aria-hidden="true"></i>User / NIP</div>',
          '    <div class="it-meta-val">' + userHtml + '</div>',
          '  </div></div>',
          '  <div class="col-12 col-md-6"><div class="it-meta-tile">',
          '    <div class="it-meta-label"><i class="bi bi-signpost-split text-primary" aria-hidden="true"></i>Endpoint</div>',
          '    <div class="it-meta-val">' + endpointHtml + '</div>',
          '  </div></div>',
          '  <div class="col-12 col-md-6"><div class="it-meta-tile">',
          '    <div class="it-meta-label"><i class="bi bi-diagram-3 text-primary" aria-hidden="true"></i>Tahap / Cabang</div>',
          '    <div class="it-meta-val">' + stepHtml + '</div>',
          '  </div></div>',
          '</div>'
        ];

        if (ctx.pertanyaan_text) {
          htmlParts.push(
            '<div class="it-meta-question mt-2">',
            '  <div class="it-meta-label"><i class="bi bi-question-circle text-primary" aria-hidden="true"></i>Pertanyaan</div>',
            '  <div class="it-meta-val fw-medium">' + escapeHtml(ctx.pertanyaan_text) + '</div>',
            '</div>'
          );
        }
        if (ctx.message) {
          htmlParts.push(
            '<div class="it-meta-message ' + resolveMessageSeverityClass(ctx) + ' mt-2">',
            '  <div class="it-meta-label"><i class="bi bi-exclamation-triangle-fill" aria-hidden="true"></i>Pesan</div>',
            '  <div class="it-meta-val fw-semibold">' + escapeHtml(ctx.message) + '</div>',
            '</div>'
          );
        }

        dialogMeta.innerHTML = htmlParts.join('');

        var detailText = ctx.detail || ctx.summary_text || '';
        var rendered = formatHighlightedPayload(detailText);
        if (dialogFormatLabel) {
          dialogFormatLabel.textContent = rendered.format;
        }
        dialogJson.innerHTML = rendered.html;
        modalCopySummaryBtn.setAttribute('data-copy-text', ctx.summary_text || '');
        modalCopyJsonBtn.setAttribute('data-copy-text', detailText);

        if (typeof dialogEl.showModal === 'function') {
          dialogEl.showModal();
        } else {
          dialogEl.setAttribute('open', '');
        }
      }

      var helpDialogEl = document.getElementById('logHelpDialog');
      var helpFilterInput = document.getElementById('helpFilterInput');
      var helpEmptyNotice = document.getElementById('helpEmptyNotice');
      var helpKeysSection = document.getElementById('helpKeysSection');
      var helpEventsSection = document.getElementById('helpEventsSection');

      function showNativeDialog(el) {
        if (!el) return;
        if (typeof el.showModal === 'function') {
          if (!el.open) {
            el.showModal();
          }
        } else {
          el.setAttribute('open', '');
        }
      }

      function initModalDialog(el) {
        if (!el) return;
        el.addEventListener('close', function() {
          el.returnValue = '';
        });

        // Fallback light-dismiss untuk browser tanpa closedBy
        if (!('closedBy' in HTMLDialogElement.prototype)) {
          var pressedOutside = false;
          var isOutsideDialog = function(e) {
            var r = el.getBoundingClientRect();
            return e.clientX < r.left || e.clientX > r.right || e.clientY < r.top || e.clientY > r.bottom;
          };
          el.addEventListener('pointerdown', function(e) {
            if (!el.open || (el === dialogEl && helpDialogEl && helpDialogEl.open)) {
              pressedOutside = false;
              return;
            }
            pressedOutside = isOutsideDialog(e);
          });
          el.addEventListener('pointerup', function(e) {
            var shouldClose = pressedOutside && el.open && !(el === dialogEl && helpDialogEl && helpDialogEl.open) && isOutsideDialog(e);
            pressedOutside = false;
            if (shouldClose) {
              el.close();
            }
          });
        }
      }

      initModalDialog(dialogEl);
      initModalDialog(helpDialogEl);

      function openHelpModal() {
        if (helpFilterInput) {
          helpFilterInput.value = '';
          filterHelpItems('');
        }
        showNativeDialog(helpDialogEl);
      }

      function filterHelpItems(query) {
        if (!helpDialogEl) return;
        var q = String(query || '').trim().toLowerCase();
        var sections = [helpKeysSection, helpEventsSection];
        var totalVisible = 0;

        sections.forEach(function(sec) {
          if (!sec) return;
          var rows = sec.querySelectorAll('[data-help-item]');
          var secVisible = 0;
          rows.forEach(function(row) {
            var hay = row.getAttribute('data-help-item') || '';
            var match = q === '' || hay.indexOf(q) !== -1;
            row.classList.toggle('d-none', !match);
            if (match) {
              secVisible++;
              totalVisible++;
            }
          });
          sec.classList.toggle('d-none', secVisible === 0);
        });

        if (helpEmptyNotice) {
          helpEmptyNotice.classList.toggle('d-none', totalVisible > 0);
        }
      }

      if (helpFilterInput) {
        helpFilterInput.addEventListener('input', function() {
          filterHelpItems(helpFilterInput.value);
        });
      }

      var openLogHelpBtn = document.getElementById('openLogHelpBtn');
      var openHelpFromContextBtn = document.getElementById('openHelpFromContextBtn');
      if (openLogHelpBtn) {
        openLogHelpBtn.addEventListener('click', openHelpModal);
      }
      if (openHelpFromContextBtn) {
        openHelpFromContextBtn.addEventListener('click', openHelpModal);
      }

      document.addEventListener('click', async function(e) {
        var viewBtn = e.target.closest('.btn-view-context');
        if (viewBtn) {
          var key = viewBtn.getAttribute('data-context-key');
          if (key && contextMap[key]) {
            openContextModal(contextMap[key]);
          }
          return;
        }

        var copyBtn = e.target.closest('.btn-copy-text');
        if (copyBtn) {
          var copyKey = copyBtn.getAttribute('data-copy-key');
          var text = copyKey && contextMap[copyKey]
            ? (contextMap[copyKey].summary_text || '')
            : (copyBtn.getAttribute('data-copy-text') || '');
          if (!text) {
            showCopyFeedback(copyBtn, false);
            return;
          }
          var ok = await writeClipboard(text);
          showCopyFeedback(copyBtn, ok);
        }
      });

      // 6. Smart Auto-Refresh (jeda saat modal terbuka atau mengetik filter/DataTables)
      var REFRESH_KEY = 'it_logs_auto_refresh_sec';
      var selectEl = document.getElementById('autoRefreshSelect');
      var statusEl = document.getElementById('autoRefreshStatus');
      var remaining = 0;
      var intervalSec = 0;

      try {
        intervalSec = parseInt(sessionStorage.getItem(REFRESH_KEY) || '0', 10) || 0;
      } catch (e) {
        intervalSec = 0;
      }
      if (![0, 15, 30].includes(intervalSec)) {
        intervalSec = 0;
      }
      selectEl.value = String(intervalSec);
      remaining = intervalSec;

      function isPausedByUser() {
        if ((dialogEl && dialogEl.open) || (helpDialogEl && helpDialogEl.open)) {
          return true;
        }
        if (document.querySelector('.select2-container--open')) {
          return true;
        }
        if (suggestMenu && !suggestMenu.classList.contains('d-none')) {
          return true;
        }
        var active = document.activeElement;
        if (active && (active.tagName === 'INPUT' || active.tagName === 'SELECT' || active.tagName === 'TEXTAREA')) {
          return true;
        }
        return false;
      }

      selectEl.addEventListener('change', function() {
        intervalSec = parseInt(selectEl.value, 10) || 0;
        remaining = intervalSec;
        try {
          sessionStorage.setItem(REFRESH_KEY, String(intervalSec));
        } catch (e) {}
        updateStatusText(false);
      });

      function updateStatusText(paused) {
        if (intervalSec <= 0) {
          statusEl.textContent = '';
          return;
        }
        statusEl.textContent = paused
          ? 'Dijeda saat membaca modal / mengetik'
          : ('Refresh dalam ' + remaining + ' dtk');
      }

      setInterval(function() {
        if (intervalSec <= 0) {
          return;
        }
        if (isPausedByUser()) {
          updateStatusText(true);
          return;
        }
        remaining--;
        if (remaining <= 0) {
          window.location.reload();
          return;
        }
        updateStatusText(false);
      }, 1000);

      updateStatusText(false);
    })();
  </script>
</body>

</html>
