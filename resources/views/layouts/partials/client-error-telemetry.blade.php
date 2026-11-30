@if(auth()->check())
<script>
  (function() {
    const CLIENT_ERROR_KEY = 'kuisioner_pending_client_error';
    const CLIENT_ERROR_URL = @json(route('kuisioner.clientError'));
    const MAX_QUEUE_ITEMS = 10;
    let clientErrorFlushInFlight = false;

    function syncHiddenDiagCabang() {
      const cabangInput = document.querySelector('input[name="diag_cabang_nama"][data-diag-cabang-selector]');
      if (!cabangInput) {
        return null;
      }
      const selector = cabangInput.getAttribute('data-diag-cabang-selector');
      if (!selector) {
        return cabangInput.value ? String(cabangInput.value).trim().slice(0, 150) : null;
      }

      const names = [];
      document.querySelectorAll(selector).forEach(function(selectEl) {
        if (!selectEl || !selectEl.value) {
          return;
        }
        const opt = selectEl.options && selectEl.selectedIndex >= 0
          ? selectEl.options[selectEl.selectedIndex]
          : null;
        const label = opt ? String(opt.text || '').trim() : '';
        if (label && !names.includes(label)) {
          names.push(label);
        }
      });

      const joined = names.join(', ').slice(0, 150);
      cabangInput.value = joined;
      return joined || null;
    }

    function initHiddenDiagSync() {
      const cabangInput = document.querySelector('input[name="diag_cabang_nama"][data-diag-cabang-selector]');
      if (!cabangInput) {
        return;
      }
      const selector = cabangInput.getAttribute('data-diag-cabang-selector');
      syncHiddenDiagCabang();
      if (selector && typeof window.jQuery !== 'undefined') {
        window.jQuery(document).off('change.diagCabang').on('change.diagCabang', selector, syncHiddenDiagCabang);
      }
    }

    function getContext() {
      if (typeof window.getKuisionerStepDiagnostic === 'function') {
        try {
          const diag = window.getKuisionerStepDiagnostic();
          if (diag && typeof diag === 'object') {
            return diag;
          }
        } catch (e) {}
      }

      const diagStepIdEl = document.querySelector('input[name="diag_step_id"]');
      if (diagStepIdEl) {
        const diagTypeEl = document.querySelector('input[name="diag_step_type"]');
        const diagLabelEl = document.querySelector('input[name="diag_step_label"]');
        const cabangNama = syncHiddenDiagCabang();

        return {
          cid: null,
          cabang_nama: cabangNama,
          step_id: diagStepIdEl.value ? String(diagStepIdEl.value).slice(0, 100) : null,
          step_type: diagTypeEl && diagTypeEl.value ? String(diagTypeEl.value).slice(0, 50) : null,
          step_label: diagLabelEl && diagLabelEl.value ? String(diagLabelEl.value).slice(0, 80) : null,
          qid: null,
          pertanyaan_text: null
        };
      }

      const path = window.location && window.location.pathname
        ? String(window.location.pathname).slice(0, 100)
        : null;

      return {
        cid: null,
        cabang_nama: null,
        step_id: path,
        step_type: 'page',
        step_label: document.title ? String(document.title).slice(0, 80) : null,
        qid: null,
        pertanyaan_text: null
      };
    }

    function isValidPayload(item) {
      return Boolean(item && typeof item === 'object' && typeof item.event === 'string' && typeof item.message === 'string' && item.message !== '');
    }

    function makeFingerprint(item) {
      return [
        item.event || '',
        item.message || '',
        item.cid == null ? '' : String(item.cid),
        item.step_id == null ? '' : String(item.step_id)
      ].join('|');
    }

    function readQueue() {
      let raw;
      try {
        raw = localStorage.getItem(CLIENT_ERROR_KEY);
      } catch (e) {
        return [];
      }
      if (!raw) {
        return [];
      }

      try {
        const parsed = JSON.parse(raw);
        if (Array.isArray(parsed)) {
          return parsed.filter(isValidPayload);
        }
        // Kompatibel mundur dengan format 1-objek sebelumnya
        if (isValidPayload(parsed)) {
          return [parsed];
        }
      } catch (e) {
        try { localStorage.removeItem(CLIENT_ERROR_KEY); } catch (err) {}
      }
      return [];
    }

    function writeQueue(queue) {
      try {
        if (!Array.isArray(queue) || queue.length === 0) {
          localStorage.removeItem(CLIENT_ERROR_KEY);
          return;
        }
        const trimmed = queue.slice(-MAX_QUEUE_ITEMS);
        localStorage.setItem(CLIENT_ERROR_KEY, JSON.stringify(trimmed));
      } catch (e) {}
    }

    window.kuisionerShouldReportNetworkError = function(xhr, textStatus) {
      const status = xhr && typeof xhr.status === 'number' ? xhr.status : 0;
      return status === 0
        || status === 502
        || status === 503
        || status === 504
        || textStatus === 'timeout'
        || textStatus === 'parsererror';
    };

    window.kuisionerQueueClientError = function(payload) {
      if (!isValidPayload(payload)) {
        return;
      }

      const item = Object.assign({}, payload, {
        _qid: String(Date.now()) + '-' + Math.random().toString(36).slice(2, 8)
      });
      const fp = makeFingerprint(item);
      const queue = readQueue();

      if (!queue.some(function(existing) { return makeFingerprint(existing) === fp; })) {
        queue.push(item);
        writeQueue(queue);
      }

      if (navigator.onLine) {
        window.kuisionerFlushClientError();
      }
    };

    window.kuisionerQueueNetworkError = function(xhr, textStatus, defaultMessage, ctxOverride) {
      if (!window.kuisionerShouldReportNetworkError(xhr, textStatus)) {
        return false;
      }

      const ctx = Object.assign({}, getContext(), (ctxOverride && typeof ctxOverride === 'object') ? ctxOverride : {});
      const status = xhr && typeof xhr.status === 'number' ? xhr.status : 0;

      window.kuisionerQueueClientError({
        event: 'client_network_error',
        http_status: status,
        text_status: textStatus || 'error',
        cid: ctx.cid ?? null,
        cabang_nama: ctx.cabang_nama ?? null,
        step_id: ctx.step_id ?? null,
        step_type: ctx.step_type ?? null,
        step_label: ctx.step_label ?? null,
        qid: ctx.qid ?? null,
        pertanyaan_text: ctx.pertanyaan_text ?? null,
        online: navigator.onLine ? 1 : 0,
        message: String(defaultMessage || 'Koneksi jaringan/proxy gagal.').slice(0, 1000),
        occurred_at: new Date().toISOString()
      });

      return true;
    };

    window.kuisionerFlushClientError = function() {
      if (clientErrorFlushInFlight || typeof window.jQuery === 'undefined') {
        return;
      }

      const queue = readQueue();
      if (queue.length === 0) {
        return;
      }

      const csrfToken = window.jQuery('meta[name="csrf-token"]').attr('content')
        || window.jQuery('input[name="_token"]').first().val();
      if (!csrfToken) {
        return;
      }

      const head = queue[0];
      const outbound = Object.assign({ _token: csrfToken }, head);
      delete outbound._qid;

      let hasMoreAfterSuccess = false;
      clientErrorFlushInFlight = true;

      window.jQuery.ajax({
        url: CLIENT_ERROR_URL,
        type: 'POST',
        dataType: 'json',
        headers: {
          'Accept': 'application/json',
          'X-CSRF-TOKEN': csrfToken
        },
        timeout: 10000,
        data: outbound,
        success: function(res) {
          if (res && res.ok) {
            const latestQueue = readQueue();
            let remaining;
            if (head._qid) {
              remaining = latestQueue.filter(function(item) { return item._qid !== head._qid; });
            } else {
              remaining = latestQueue.slice(1);
            }
            writeQueue(remaining);
            hasMoreAfterSuccess = remaining.length > 0;
          }
        },
        complete: function() {
          clientErrorFlushInFlight = false;
          if (hasMoreAfterSuccess && navigator.onLine) {
            setTimeout(window.kuisionerFlushClientError, 150);
          }
        }
      });
    };

    function queueJsRuntimeError(textStatus, message) {
      const ctx = getContext();
      window.kuisionerQueueClientError({
        event: 'client_js_error',
        http_status: 0,
        text_status: textStatus,
        cid: ctx.cid ?? null,
        cabang_nama: ctx.cabang_nama ?? null,
        step_id: ctx.step_id ?? null,
        step_type: ctx.step_type ?? null,
        step_label: ctx.step_label ?? null,
        qid: ctx.qid ?? null,
        pertanyaan_text: ctx.pertanyaan_text ?? null,
        online: navigator.onLine ? 1 : 0,
        message: String(message).slice(0, 1000),
        occurred_at: new Date().toISOString()
      });
    }

    window.addEventListener('error', function(event) {
      const loc = event.filename
        ? (' (' + String(event.filename).split('/').pop() + ':' + (event.lineno || 0) + ')')
        : '';
      queueJsRuntimeError('js_error', (event.message || 'JavaScript runtime error') + loc);
    });

    window.addEventListener('unhandledrejection', function(event) {
      const reason = event.reason ? (event.reason.message || String(event.reason)) : 'Unhandled promise rejection';
      queueJsRuntimeError('promise_rejection', reason);
    });

    document.addEventListener('submit', syncHiddenDiagCabang, true);
    document.addEventListener('change', syncHiddenDiagCabang, true);

    window.addEventListener('online', function() {
      window.kuisionerFlushClientError();
    });

    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', function() {
        initHiddenDiagSync();
        window.kuisionerFlushClientError();
      });
    } else {
      initHiddenDiagSync();
      window.kuisionerFlushClientError();
    }
  })();
</script>
@endif
