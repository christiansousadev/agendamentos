<?php include "topbar.php"; ?>

<!-- application/viewes/staffs/appointments.php -->

<section class="pt-0 cus-account">
  <div class="container cw-14">
    <div class="row mb-100">
      <div class="col-md-3">
        <?php include 'side_menu.php'; ?>
      </div>

      <div class="col-md-9">
        <div class="card shadow-sm br-10 over-hiddens mb-4">
          <div class="card-header bg-white px-5 py-2 mt-3">
            <div class="row">
              <div class="col-md-6">
                <h5 class="card-title font-weight-normal">
                  <?php echo trans('appointments') ?>
                  <span class="count"><?php echo count($appointments) ?></span>
                </h5>
              </div>

              <div class="col-md-6">
                <form class="sort_form" method="get" action="<?php echo base_url('staff/appointments') ?>">
                  <div class="input-group mt--8">
                    <input type="text" class="form-control daterange" name="daterange" autocomplete="off" placeholder="Select date">
                    <div class="input-group-append">
                      <button class="btn btn-secondary sort_btn" type="button"><i class="fas fa-search"></i></button>
                    </div>
                  </div>
                </form>
              </div>
            </div>
          </div>

          <div class="card-body bg-white p-0 table-responsive">
            <table class="table table-hover <?php echo count($appointments) > 10 ? 'datatable' : '' ?>">
              <thead class="thead-light">
                <tr>
                  <th class="pl-5">#</th>
                  <th><?php echo trans('service') ?></th>
                  <th><?php echo trans('locations') ?></th>
                  <th><?php echo trans('customer') ?></th>
                  <th><?php echo trans('date') ?></th>
                  <th><?php echo trans('status') ?></th>
                  <th><?php echo trans('payment') ?></th>
                  <th><?php echo trans('action') ?></th>
                </tr>
              </thead>
              <tbody>
                <?php $a = 1; foreach ($appointments as $appointment): ?>
                  <tr id="row_<?php echo html_escape($appointment->id) ?>">
                    <th class="pl-5"><?php echo $a ?></th>
                    <td><p class="mb-0 font-weight-bold"><?php echo html_escape($appointment->service_name) ?></p></td>
                    <td>
                        <?= html_escape($appointment->location ?? 'Não informado') ?>
                    </td>

                    <td>
                        <?= html_escape($appointment->customer_name ?? 'Cliente não definido') ?>
                    </td>

                    <td>
                        <?= (!empty($appointment->date) && $appointment->date !== '0000-00-00')
                            ? date('d/m/Y', strtotime($appointment->date))
                            : 'Sem data' ?>
                    </td>

                    <td>
                        <?php
                            $status_labels = [
                                0 => '<span class="badge badge-warning">Pendente</span>',
                                1 => '<span class="badge badge-primary">Aprovado</span>',
                                2 => '<span class="badge badge-danger">Rejeitado</span>',
                                3 => '<span class="badge badge-success">Concluído</span>',
                            ];
                            echo $status_labels[$appointment->status] ?? '<span class="badge badge-secondary">Desconhecido</span>';
                        ?>
                    </td>

                    <td>
                        <?php if (!empty($appointment->payment_status) && $appointment->payment_status == 'paid'): ?>
                            <span class="badge badge-success">Pago</span>
                        <?php else: ?>
                            <span class="badge badge-danger">Pendente</span>
                        <?php endif; ?>
                    </td>

                    <td>
                      <button type="button" class="btn btn-light-primary btn-sm btn-edit" data-id="<?= (int) $appointment->id ?>">
                        <i class="lni lni-pencil"></i>
                      </button>
                    </td>
                  </tr>
                <?php $a++; endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Modal -->
<div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="editModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="editModalLabel">Editar Agendamento</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body" id="editModalBody">
        <!-- Conteúdo carregado via AJAX -->
      </div>
    </div>
  </div>
</div>

<meta name="csrf-token" content="<?= $this->security->get_csrf_hash(); ?>">

<!-- Container para injetar o modal via AJAX -->
<div id="modal-edit-appointment-container"></div>

<!-- jQuery (tem que vir primeiro) -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Plugins externos -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/timepicker/1.3.5/jquery.timepicker.min.js"></script>

<!-- SweetAlert (caso ainda não tenha incluído) -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/locales/bootstrap-datepicker.pt-BR.min.js"></script>

<!-- Script de edição -->
<script>
// Função utilitária - converter dd/mm/yyyy para yyyy-mm-dd
function formatDateForUrl(dateStr) {
    const parts = dateStr.split('/');
    return `${parts[2]}-${parts[1]}-${parts[0]}`;
}

$(document).ready(function () {

  // Abrir modal e buscar dados
  $(document).on('click', '.btn-edit', function () {
      const id = $(this).data('id');
      console.log('[DEBUG] ID capturado:', id);

      $('#editModalBody').html('<div class="text-center p-5"><i class="fas fa-spinner fa-spin fa-2x"></i></div>');
      $('#editModal').modal('show');

      $.ajax({
        url: "<?= base_url('staff/get_appointment_data/') ?>" + id,
        type: "GET",
        dataType: "json",
        success: function (res) {
          if (res && res.status === 'success') {
              $('#editModalBody').html(res.html);

                  // Inicializar plugins após o HTML ser carregado
                  $('.select2s').select2({ width: '100%' });

                  $('.datepicker').datepicker({
                      format: 'dd/mm/yyyy',
                      autoclose: true,
                      language: 'pt-BR',
                      todayHighlight: true,
                      orientation: "bottom",
                  }).on('changeDate', function (e) {
                      const dateText = e.format();
                      const businessId = $('select[name="business_id"]').val();
                      const serviceId = $('select[name="service_id"]').val();

                      $.ajax({
                          url: base_url + 'company/get_time/' + formatDateForUrl(dateText) + '/' + businessId + '/' + serviceId,
                          method: 'POST',
                          dataType: 'json',
                          success: function (res) {
                              console.log('[get_time() OK]', res);
                              // Atualizar horários disponíveis
                          },
                          error: function (xhr) {
                              console.error('[get_time() ERROR]', xhr.status, xhr.responseText);
                          }
                      }); // <-- fecha $.ajax interno corretamente
                  }); // <-- fecha .on('changeDate')

                  $('.timepicker').timepicker({ showMeridian: false });

              } else {
                    console.error('[AJAX JSON INVÁLIDO]', res);
                    $('#editModalBody').html('<div class="alert alert-danger m-3">Erro: resposta inválida ou sessão expirada.</div>');
                }
              },
              error: function (xhr) {
                console.error('[AJAX ERROR]', xhr.status, xhr.responseText);
              $('#editModalBody').html('<div class="alert alert-danger m-3">Erro ao carregar dados do servidor.</div>');
          },
          complete: function () {
              console.log('[AJAX COMPLETED]');
          }
      });
  });

  // Envio do formulário via AJAX
  $(document).off('submit', '#form-edit-appointment').on('submit', '#form-edit-appointment', function (e) {
    e.preventDefault();
    const $form = $(this);

    $.ajax({
      url: $form.attr('action'),
      type: "POST",
      data: $form.serialize(),
      dataType: "json",
      beforeSend: function () {
        $form.find('button[type=submit]').prop('disabled', true).text('Salvando...');
      },
      success: function (response) {
        if (response.status === 'success') {
          Swal.fire({ icon: 'success', title: 'Sucesso', text: response.message, timer: 2000, showConfirmButton: false });
          $('#editModal').modal('hide');
          setTimeout(() => location.reload(), 1500);
        } else {
          Swal.fire('Erro', response.message || 'Erro ao salvar.', 'error');
        }
      },
      error: function (xhr) {
        console.error('[FORM AJAX ERROR]', xhr.status, xhr.responseText);
        Swal.fire('Erro', 'Erro interno ao salvar.', 'error');
      },
      complete: function () {
        $form.find('button[type=submit]').prop('disabled', false).text('Salvar');
      }
    });
  });

});
</script>
