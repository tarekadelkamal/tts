

$(document).ready(function () {
    $('.date').datetimepicker({
        format: 'd-m-Y H:i',
        formatDate: 'd-m-Y H:i',
        step: 15,
     maxDate: new Date($.now())

    });

});





