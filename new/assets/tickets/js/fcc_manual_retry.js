$(document).ready(function () {

    $("#tickets_fcc_retry_form").submit(function(event) {
        
        if(! $('input[name="action[]"]:checked').length > 0)
        {
            alert("Sorry, please select some tickets.");
            event.preventDefault();
        }else{
            $(this).find("input[type=submit]").prop('disabled', true);
        }
    });

    var today = new Date();
    var dd = today.getDate();
    var mm = today.getMonth() + 1;
    var yyyy = today.getFullYear();
    var hour = today.getHours();
    var min = today.getMinutes();
    var second = today.getSeconds();
    columns = [0, 1, 2, 3, 4, 5, 6, 7, 8, 9];
    let ticket_fcc_retry_table = $('#tickets_fcc_retry').DataTable({
        responsive: true,
        paging: false,
        searching: true,
        dom: 'lBfrtip',
        columnDefs: [{
            orderable: false,
            className: 'select-checkbox',
            targets: 10
        }],
        select: {
            style: 'os',
            selector: 'td:first-child'
        },
        order: [
            [0, 'asc']
        ],
        columns:[
            null,
            null,
            null,
            null,
            null,
            null,
            null,
            null,
            null,
            null,
            { 'orderable': false },
            { 'orderable': false },
        ],
        buttons: [
            {
                extend: 'csv',
                text: 'Export Data',
                title: 'ReportData_' + dd + "_" + mm + "_" + yyyy + "_" + hour + "_" + min + "_" + second,
                exportOptions: {
                    modifier: {
                        search: 'none'
                    },
                    columns: columns
                }
            }
        ],
        "lengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]]
    });

    $('#check_all').change(function () {
        var rows, checked;
        rows = $('#tickets_fcc_retry').find('tbody tr');

        checked = $(this).prop('checked');
        $.each(rows, function () {
            var checkbox = $($(this).find('td').eq(11)).find('input').prop('checked', checked);
        });
    });

});
