(function () {
  'use strict';

  // Loading state: disabilita submit + spinner + safety reset 10s
  document.addEventListener('submit', function (event) {
    var form = event.target;
    if (!(form instanceof HTMLFormElement)) return;

    var buttons = form.querySelectorAll('button[type="submit"], input[type="submit"]');
    buttons.forEach(function (btn) {
      if (btn.disabled) return;
      btn.disabled = true;
      btn.dataset.originalHtml = btn.innerHTML;
      btn.innerHTML =
        '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>' +
        'Attendere...';
    });

    setTimeout(function () {
      buttons.forEach(function (btn) {
        if (btn.dataset.originalHtml) {
          btn.disabled = false;
          btn.innerHTML = btn.dataset.originalHtml;
          delete btn.dataset.originalHtml;
        }
      });
    }, 10000);
  });

  // Modal conferma per bottoni con data-confirm-target
  document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-confirm-target]').forEach(function (trigger) {
      trigger.addEventListener('click', function (e) {
        e.preventDefault();

        var targetFormId = trigger.getAttribute('data-confirm-target');
        var title        = trigger.getAttribute('data-confirm-title')     || 'Conferma azione';
        var body         = trigger.getAttribute('data-confirm-body')      || 'Sei sicuro di voler procedere?';
        var btnLabel     = trigger.getAttribute('data-confirm-btn')       || 'Conferma';
        var btnClass     = trigger.getAttribute('data-confirm-btn-class') || 'btn-warning';

        document.getElementById('confirmModalTitle').textContent = title;
        document.getElementById('confirmModalBody').textContent  = body;

        var confirmBtn = document.getElementById('confirmModalConfirm');
        confirmBtn.textContent = btnLabel;
        confirmBtn.className   = 'btn ' + btnClass;

        var handler = function () {
          var form = document.getElementById(targetFormId);
          if (form) form.submit();
          confirmBtn.removeEventListener('click', handler);
        };
        confirmBtn.addEventListener('click', handler);

        var modal = new bootstrap.Modal(document.getElementById('confirmModal'));
        modal.show();

        document.getElementById('confirmModal').addEventListener('hidden.bs.modal', function () {
          confirmBtn.removeEventListener('click', handler);
        }, { once: true });
      });
    });
  });

})();
