/* ==========================================================================
   Distribox — améliorations d'ergonomie (non intrusives)
   N'altère aucun appel AJAX ni aucune route : uniquement du confort.
   ========================================================================== */
(function ($) {
    'use strict';
    if (!$) { return; }

    /* ---- 1. DataTables : français par défaut partout ------------------- */
    if ($.fn.dataTable) {
        $.extend(true, $.fn.dataTable.defaults, {
            autoWidth: false,
            language: {
                sEmptyTable: 'Aucune donnée disponible',
                sInfo: '_START_ à _END_ sur _TOTAL_ éléments',
                sInfoEmpty: 'Aucun élément',
                sInfoFiltered: '(filtré sur _MAX_)',
                sLengthMenu: 'Afficher _MENU_',
                sLoadingRecords: 'Chargement…',
                sProcessing: 'Traitement…',
                sSearch: '',
                sSearchPlaceholder: 'Rechercher…',
                sZeroRecords: 'Aucun résultat pour cette recherche',
                oPaginate: { sFirst: '«', sLast: '»', sNext: '›', sPrevious: '‹' }
            }
        });
        // Placeholder de recherche, même si la page impose sa propre langue
        $(document).on('init.dt', function (e, settings) {
            var $input = $(settings.nTableWrapper).find('.dataTables_filter input');
            if (!$input.attr('placeholder')) { $input.attr('placeholder', 'Rechercher…  ( / )'); }
        });
    }

    $(function () {

        /* ---- 2. Messages de succès : disparition automatique ------------ */
        setTimeout(function () {
            $('.alert-success.alert-dismissible').each(function () {
                var $a = $(this);
                $a.removeClass('show');
                setTimeout(function () { $a.remove(); }, 300);
            });
        }, 6000);

        /* ---- 3. Raccourci « / » : aller à la recherche ------------------ */
        $(document).on('keydown', function (e) {
            if (e.key !== '/' || e.ctrlKey || e.metaKey || e.altKey) { return; }
            var tag = (e.target.tagName || '').toLowerCase();
            if (tag === 'input' || tag === 'textarea' || tag === 'select' || e.target.isContentEditable) { return; }
            var $search = $('.dataTables_filter input:visible').first();
            if ($search.length) { e.preventDefault(); $search.trigger('focus').select(); }
        });

        /* ---- 4. Confirmation avant suppression -------------------------- */
        var $confirm = $(
            '<div class="modal fade" id="dxConfirmModal" tabindex="-1" role="dialog" aria-hidden="true">' +
            '  <div class="modal-dialog modal-dialog-centered" role="document" style="max-width:420px">' +
            '    <div class="modal-content">' +
            '      <div class="modal-body text-center" style="padding:2rem 1.75rem 1.25rem">' +
            '        <div style="width:52px;height:52px;border-radius:50%;background:var(--dx-danger-50);color:var(--dx-danger);display:inline-flex;align-items:center;justify-content:center;font-size:1.3rem;margin-bottom:1rem"><i class="fas fa-trash-alt"></i></div>' +
            '        <h5 class="mb-2" style="font-weight:700">Confirmer la suppression</h5>' +
            '        <p class="mb-0 text-muted" style="font-size:.88rem">Cette action est définitive. Voulez-vous continuer ?</p>' +
            '      </div>' +
            '      <div class="modal-footer justify-content-center" style="background:#fff;border:0;padding-bottom:1.5rem">' +
            '        <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Annuler</button>' +
            '        <button type="button" class="btn btn-danger" id="dxConfirmOk"><i class="fas fa-trash-alt"></i> Supprimer</button>' +
            '      </div>' +
            '    </div>' +
            '  </div>' +
            '</div>'
        ).appendTo('body');

        var pendingForm = null;
        $(document).on('submit', 'form', function (e) {
            var form = this;
            var isDelete = $(form).find('input[name="_method"]').val() === 'DELETE';
            if (!isDelete || e.isDefaultPrevented() || form.getAttribute('data-dx-confirmed') === '1' || form.hasAttribute('data-no-confirm')) { return; }
            e.preventDefault();
            e.stopImmediatePropagation();
            pendingForm = form;
            $confirm.modal('show');
        });
        $('#dxConfirmOk').on('click', function () {
            if (!pendingForm) { return; }
            var f = pendingForm;
            pendingForm = null;
            f.setAttribute('data-dx-confirmed', '1');
            $confirm.modal('hide');
            // requestSubmit déclenche les autres écouteurs ; repli sur submit()
            if (typeof f.requestSubmit === 'function') { f.requestSubmit(); } else { f.submit(); }
        });
        $confirm.on('shown.bs.modal', function () { $('#dxConfirmOk').trigger('focus'); });

        /* ---- 5. Bouton en cours d'envoi (évite les doubles clics) ------- */
        // Branché sur window : s'exécute après tous les gestionnaires de la page.
        // Si un script a annulé l'envoi (AJAX), on ne touche à rien.
        window.addEventListener('submit', function (e) {
            var form = e.target;
            if (e.defaultPrevented || !form || form.tagName !== 'FORM') { return; }
            var btn = e.submitter || form.querySelector('button[type="submit"], button:not([type]), input[type="submit"]');
            if (!btn || btn.classList.contains('dx-loading')) { return; }
            // Différé : les données du formulaire (y compris name/value du bouton) sont déjà constituées
            setTimeout(function () {
                btn.classList.add('dx-loading');
                btn.disabled = true;
                var original = btn.tagName === 'BUTTON' ? btn.innerHTML : null;
                if (original !== null) { btn.innerHTML = '<span class="dx-spin"></span> ' + original; }
                // Formulaires ouverts dans un nouvel onglet (impressions) ou téléchargement :
                // la page reste affichée, on rétablit le bouton.
                setTimeout(function () {
                    btn.classList.remove('dx-loading');
                    btn.disabled = false;
                    if (original !== null) { btn.innerHTML = original; }
                }, form.target === '_blank' ? 1200 : 8000);
            }, 0);
        });

        /* ---- 6. Champs obligatoires : astérisque sur le libellé --------- */
        $('.form-group').each(function () {
            var $g = $(this);
            if ($g.find('[required]').length) { $g.children('label').first().addClass('dx-required'); }
        });

        /* ---- 7. Focus automatique dans les modales ---------------------- */
        $(document).on('shown.bs.modal', '.modal', function () {
            if (this.id === 'dxConfirmModal') { return; }
            var $f = $(this).find('input:not([type=hidden]):not([readonly]):not(:disabled), select:not(:disabled), textarea').filter(':visible').first();
            if ($f.length && !$f.val()) { $f.trigger('focus'); }
        });

        /* ---- 8. Sidebar : mémoriser l'état replié ----------------------- */
        try {
            if (window.innerWidth >= 768 && localStorage.getItem('dx-sidebar') === 'toggled' && !$('.sidebar').hasClass('toggled')) {
                $('body').addClass('sidebar-toggled');
                $('.sidebar').addClass('toggled');
            }
            $('#sidebarToggle, #sidebarToggleTop').on('click', function () {
                setTimeout(function () {
                    localStorage.setItem('dx-sidebar', $('.sidebar').hasClass('toggled') ? 'toggled' : 'open');
                }, 0);
            });
        } catch (err) { /* stockage indisponible : sans effet */ }
    });
})(window.jQuery);
