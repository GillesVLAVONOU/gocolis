$(function () {
    $('.datatable').DataTable({
        language: {
            url: 'https://cdn.datatables.net/plug-ins/1.13.8/i18n/fr-FR.json'
        }
    });

    function syncCourierFields(context) {
        $(context).find('.user-role-select').each(function () {
            const $role = $(this);
            const $form = $role.closest('form');
            const $courierField = $form.find('.courier-field');
            const $courierInputs = $courierField.find('input[name="nomLiv"], input[name="telLiv"], select[name="statutLiv"]');
            const isCourier = $role.val() === 'Livreur';
            $courierInputs.prop('required', isCourier);
            $courierField.toggleClass('d-none', !isCourier);
            if (!isCourier) {
                $courierField.find('input[name="nomLiv"], input[name="telLiv"]').val('');
                $courierField.find('select[name="statutLiv"]').val('Disponible');
            }
        });
    }

    syncCourierFields(document);
    $(document).on('change', '.user-role-select', function () {
        syncCourierFields($(this).closest('form'));
    });

    const $printSelectedInvoice = $('#printSelectedInvoice');
    $(document).on('change', '.invoice-select', function () {
        $printSelectedInvoice.prop('disabled', false);
    });

    $printSelectedInvoice.on('click', function () {
        const invoiceId = $('.invoice-select:checked').val();
        if (!invoiceId) {
            return;
        }

        const baseUrl = $(this).data('base-url') || '';
        window.location.href = `${baseUrl}/invoices/show/${invoiceId}?print=1`;
    });

    $(document).on('click', '.add-admin-parcel', function () {
        const $rows = $(this).closest('.admin-parcels').find('.admin-parcel-rows');
        const row = `
            <div class="row g-2 admin-parcel-row">
                <div class="col-md-3">
                    <input type="number" step="0.01" min="0.01" class="form-control" name="poids[]" placeholder="Poids kg" required>
                </div>
                <div class="col-md-3">
                    <input type="number" step="0.01" min="0" class="form-control" name="volume[]" placeholder="Volume">
                </div>
                <div class="col-md-5">
                    <input class="form-control" name="description[]" placeholder="Description">
                </div>
                <div class="col-md-1 d-grid">
                    <button class="btn btn-outline-secondary remove-admin-parcel" type="button" aria-label="Retirer ce colis">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>
            </div>
        `;
        $rows.append(row);
    });

    $(document).on('click', '.remove-admin-parcel', function () {
        $(this).closest('.admin-parcel-row').remove();
    });
});
