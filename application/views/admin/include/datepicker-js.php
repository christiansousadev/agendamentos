<?php if (isset($page) && $page == 'Appointment'): ?>
<script src="<?php echo base_url() ?>assets/admin/js/jquery-ui.min.js"></script>
<script>
$(document).ready(function () {
    var $datePicker = $("#datepickers");
    var base_url = $('#base_url').val();
    var business_id = <?php echo html_escape($this->business->uid) ?>;
    var arrayFromPHP = <?php echo json_encode($not_available) ?>;
    var disabledDays = <?php echo $this->business->holidays; ?>;

    $.datepicker.regional['en'] = {
        clearText: 'Clear',
        closeText: 'Close',
        monthNames: ['<?php echo trans('january') ?>','<?php echo trans('february') ?>','<?php echo trans('march') ?>','<?php echo trans('april') ?>','<?php echo trans('may') ?>','<?php echo trans('june') ?>','<?php echo trans('july') ?>','<?php echo trans('august') ?>','<?php echo trans('september') ?>','<?php echo trans('october') ?>','<?php echo trans('november') ?>','<?php echo trans('december') ?>'],
        dayNamesMin: ['<?php echo trans('su') ?>','<?php echo trans('mo') ?>','<?php echo trans('tu') ?>','<?php echo trans('we') ?>','<?php echo trans('th') ?>','<?php echo trans('fr') ?>','<?php echo trans('sa') ?>'],
        dateFormat: 'yy-mm-dd',
        firstDay: 0,
        isRTL: false
    };

    $.datepicker.setDefaults($.datepicker.regional['en']);

    $datePicker.datepicker({
        minDate: 0,
        showOtherMonths: true,
        selectOtherMonths: true,
        dateFormat: 'yy-mm-dd',
        onSelect: function () {
            var date = $(this).val();
            $('.booking_date').val(date);

            var url = base_url + 'company/get_time/' + date + '/' + business_id;
            $('#load_data').html('<span class="spinner-border spinner-border-sm"></span>');

            $.ajax({
                type: "POST",
                url: url,
                dataType: 'json',
                success: function (data) {
                    if (data.status == 0) {
                        $('.step2_btn').prop('disabled', true);
                    }
                    $('#load_data').html(data.result);
                },
                error: function (xhr, status, error) {
                    console.error("Erro ao carregar horários:", error);
                    $('#load_data').html('<p class="text-danger">Erro ao carregar horários.</p>');
                }
            });
        },
        beforeShowDay: function (date) {
            var show = true;

            // Bloqueia dias da semana não disponíveis
            $.each(arrayFromPHP, function (i, elem) {
                if (date.getDay() == elem - 1) show = false;
            });

            // Bloqueia feriados
            var m = date.getMonth(), d = date.getDate(), y = date.getFullYear();
            for (i = 0; i < disabledDays.length; i++) {
                if ($.inArray(y + '-' + (m+1) + '-' + d, disabledDays) != -1) {
                    show = false;
                }
            }
            return [show];
        }
    });
});
</script>
<?php endif; ?>

<?php if (isset($page_title) && $page_title == 'Holidays'): ?>
<script src="<?php echo base_url() ?>assets/admin/js/jquery-ui.min.js"></script>
<script>
$(document).ready(function () {
    var $datePicker = $("#holiday_picker");
    var base_url = $('#base_url').val();
    var disabledDays = <?php echo $this->business->holidays; ?>;

    $.datepicker.regional['en'] = {
        clearText: 'Clear',
        closeText: 'Close',
        monthNames: ['<?php echo trans('january') ?>','<?php echo trans('february') ?>','<?php echo trans('march') ?>','<?php echo trans('april') ?>','<?php echo trans('may') ?>','<?php echo trans('june') ?>','<?php echo trans('july') ?>','<?php echo trans('august') ?>','<?php echo trans('september') ?>','<?php echo trans('october') ?>','<?php echo trans('november') ?>','<?php echo trans('december') ?>'],
        dayNamesMin: ['<?php echo trans('su') ?>','<?php echo trans('mo') ?>','<?php echo trans('tu') ?>','<?php echo trans('we') ?>','<?php echo trans('th') ?>','<?php echo trans('fr') ?>','<?php echo trans('sa') ?>'],
        dateFormat: 'yy-m-d',
        firstDay: 0,
        isRTL: false
    };

    $.datepicker.setDefaults($.datepicker.regional['en']);

    $datePicker.datepicker({
        changeMonth: true,
        changeYear: true,
        showOtherMonths: true,
        selectOtherMonths: true,
        dateFormat: 'yy-m-d',
        onSelect: function () {
            var date = $(this).val();
            $('.booking_time').val('');

            var url = base_url + 'admin/settings/add_holidays/' + date;
            $('#load_data').html('<span class="spinner-border spinner-border-sm"></span>');

            $.ajax({
                type: "POST",
                url: url,
                dataType: 'json',
                success: function (data) {
                    if (data.status == 1) {
                        window.location.href = base_url + 'admin/settings/holidays?msg=success';
                    }
                },
                error: function (xhr, status, error) {
                    console.error("Erro ao salvar feriado:", error);
                    alert("Erro ao salvar feriado. Verifique o console.");
                }
            });
        },
        beforeShowDay: function (date) {
            var m = date.getMonth(), d = date.getDate(), y = date.getFullYear();
            for (i = 0; i < disabledDays.length; i++) {
                if ($.inArray(y + '-' + (m+1) + '-' + d, disabledDays) != -1) {
                    return [true, 'ui-state-actived', '']; // marca visualmente os feriados
                }
            }
            return [true];
        }
    });
});
</script>
<?php endif; ?>
