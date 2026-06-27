<?php if (!isset($appointment)) : ?>
    <div class="alert alert-danger">Erro ao carregar dados do agendamento.</div>
    <?php return; ?>
<?php endif; ?>

<!-- // application/viewes/staffs/edit_modal_view.php -->

<form id="form-edit-appointment" method="POST" action="<?= base_url('staff/update_appointment_data') ?>">
    <!-- Token CSRF obrigatório para evitar erro 403 -->
    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />
    <input type="hidden" name="id" value="<?= html_escape($appointment->id) ?>">

    <!-- Serviço -->
    <div class="form-group">
        <label><?= trans('services') ?> *</label>
        <select class="form-control select2s" name="service_id" required>
            <?php foreach ($services as $service): ?>
                <option value="<?= $service->id ?>" <?= $appointment->service_id == $service->id ? 'selected' : '' ?>>
                    <?= html_escape($service->name) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <!-- Cliente -->
    <div class="form-group">
        <label><?= trans('customers') ?> *</label>
        <select class="form-control select2s" name="customer_id" required>
            <?php foreach ($customers as $customer): ?>
                <option value="<?= $customer->id ?>" <?= $appointment->customer_id == $customer->id ? 'selected' : '' ?>>
                    <?= html_escape($customer->name) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <!-- Status -->
    <div class="form-group">
        <label><?= trans('status') ?> *</label>
        <select class="form-control select2s" name="status" required>
            <option value="0" <?= $appointment->status == 0 ? 'selected' : '' ?>><?= trans('pending') ?></option>
            <option value="1" <?= $appointment->status == 1 ? 'selected' : '' ?>><?= trans('approved') ?></option>
            <option value="2" <?= $appointment->status == 2 ? 'selected' : '' ?>><?= trans('rejected') ?></option>
            <option value="3" <?= $appointment->status == 3 ? 'selected' : '' ?>><?= trans('completed') ?></option>
        </select>
    </div>

    <!-- Data -->
    <div class="form-group">
        <label><?= trans('date') ?> *</label>
        <input type="text" class="form-control datepicker" name="date"
               value="<?= html_escape($appointment->date) ?>" required autocomplete="off">
    </div>

    <!-- Horários -->
    <?php list($start_time, $end_time) = explode('-', $appointment->time); ?>
    <div class="row">
        <div class="col-sm-6">
            <div class="form-group">
                <label><?= trans('start-time') ?> *</label>
                <input type="text" class="form-control timepicker" name="start_time"
                       value="<?= html_escape($start_time) ?>" required autocomplete="off">
            </div>
        </div>

        <div class="col-sm-6">
            <div class="form-group">
                <label><?= trans('end-time') ?> *</label>
                <input type="text" class="form-control timepicker" name="end_time"
                       value="<?= html_escape($end_time) ?>" required autocomplete="off">
            </div>
        </div>
    </div>

    <!-- Botão -->
    <div class="mt-4">
        <button type="submit" class="btn btn-primary btn-block">
            <i class="fas fa-save"></i> <?= trans('save-changes') ?>
        </button>
    </div>
</form>
