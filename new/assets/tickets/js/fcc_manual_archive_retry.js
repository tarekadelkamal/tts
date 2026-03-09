$(document).ready(function() {
 
    var today = new Date();
    var dd = today.getDate();
    var mm = today.getMonth() + 1;
    var yyyy = today.getFullYear();
    var hour = today.getHours();
    var min = today.getMinutes();
    var second = today.getSeconds();
    var uri_string = $("#uri_string").val();
    var columns = "";
    columns = [0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16];
	fcc_table = $('#tickets_fcc_retry_archive').DataTable({
        responsive: true,
        paging: false,
        searching: true,
        dom: 'lBfrtip',
        buttons: [
            {
                extend: 'csv',
                text: 'Export Data',
                title: 'tickets_fcc_retry_archive_' + dd + "_" + mm + "_" + yyyy + "_" + hour + "_" + min + "_" + second,
                
               action: function(e, dt, button, config) {
        if ($.fn.dataTable.ext.buttons.csvHtml5.available( dt, config )) {
            $.fn.dataTable.ext.buttons.csvHtml5.action(e, dt, button, config);
        }
        else {
            $.fn.dataTable.ext.buttons.csvFlash.action(e, dt, button, config);
        }
    }
            }
        ],
        "lengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]]
    });
    
    $('#check_all').change(function () {
        var rows, checked;
        rows = $('#tickets_fcc_retry_archive').find('tbody tr');

        checked = $(this).prop('checked');
        $.each(rows, function () {
            var checkbox = $($(this).find('td').eq(10)).find('input').prop('checked', checked);
        });
    });
    /*******date picker *******/
     $(".datetimepicker").datetimepicker({
        value: "",
        format: 'Y/m/d g:i A',
        formatTime: 'g:i A',
        formatDate: 'Y/m/d',
        step: 15
    });
     
    
    
    
});

 

function get_last_log(ticket_id, obj)
{
    var td_obj = $(obj).parent('td');
    var get_ticket_last_log_url = $('#ajax_get_ticket_last_log').val();
    if (ticket_id > 0)
    {
        $.ajax({
            url: get_ticket_last_log_url,
            type: "GET",
            data: {ticket_id: ticket_id},
            dataType: "json"
        }).done(function(data) {
            if (data.item_id > 0) {
                var row = report_table.cell(td_obj).index().row;
                var column = report_table.cell(td_obj).index().column;
                report_table.cell(row, column - 1).data(data.log_text);
            }
        });
    }
}

var counter = 0;
var hide_show_all_button = 0;
function view_all_last_update1()
{
   
    var tablerow = fcc_table.data().length;
  // alert(tablerow);
    if (counter < tablerow)
    {
        
        var ticket_link_obj = fcc_table.cell(':eq(' + counter + ')', 1).data();
     // alert(ticket_link_obj);
        var ticket_id = $(ticket_link_obj).html();
       
        if (hide_show_all_button == 0) {
            $("#view_all_last_update").hide();
            setTimeout(function() {
                $("#view_all_last_update").show();
            }, '600000');
            hide_show_all_button = 1;
        }
        var get_ticket_last_log_url = $('#ajax_get_ticket_last_log').val();
     // alert(get_ticket_last_log_url+'hh');
        $.ajax({
            url: get_ticket_last_log_url,
            type: "GET",
            data: {ticket_id: ticket_id},
            dataType: "json"
        }).done(function(data) {
           
            if (data != null && data.item_id > 0) {
                // alert(data.item_id+'wert');
            fcc_table.cell(':eq(' + counter + ')', 9).data(data.log_text);
                counter++;
                view_all_last_update1();
            } else {
                counter++;
                view_all_last_update1();
            }
        });

    } else {
        hide_show_all_button = 0;
        counter = 0;
    }
}

