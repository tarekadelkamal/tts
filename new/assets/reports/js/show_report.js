var report_table = "";
var fcc_table="";
var default_status = "";
var default_supporter = "";
var report_group_id = "";
var report_id = "";


$(document).ready(function() {
 
   default_status = $('#status').html();
    default_supporter = $('#supporter').html();
    var today = new Date();
    var dd = today.getDate();
    var mm = today.getMonth() + 1;
    var yyyy = today.getFullYear();
    var hour = today.getHours();
    var min = today.getMinutes();
    var second = today.getSeconds();
    var uri_string = $("#uri_string").val();
    report_group_id = $("#report_group_id").val();
    report_id = $("#hidden_report_id").val();
    var columns = "";
    if (report_group_id == '20')
    {
        if(report_id == '1' || report_id == '2' || report_id == '4' || report_id == '5')
        {
            columns = [0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 19];
        }
        else
        {
            columns = [0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18];
        }

    }
    else if(report_group_id == '40')
    {
        if(report_id == '7' || report_id == '8') {
            columns = [0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18];
        }else{
            columns = [0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17];
        }
    }
    else if(report_group_id == '428' || report_group_id == '431' || report_group_id == '430')
    {
            columns = [0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 19];
    }
    else if(uri_string == 'tickets/admin/get_bulk_last_comment/get_last_comment')
    {
            columns = [0, 1, 2, 3];
    }
    else {
        columns = [0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18];
    }
    report_table = $('#datatable-report').DataTable({
        responsive: true,
        paging: false,
        searching: false,
         order: [],
        dom: 'lBfrtip',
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
                },
				action: function ( e, dt, button, config ) {
					var query = dt.search();
					if (window.location.href.indexOf("?") > -1) {
					      var current_url= $(location).attr('href')+"&type=export";
					    }
					    else{
					    	var current_url= $(location).attr('href')+"?type=export";
					    }
					//alert(current_url); 
					window.location.href= current_url;
				}
               /* action: function(e, dt, button, config) {
                   
        // Add code to make changes to table here
        var baseURL=window.location.origin;
                   console.log(baseURL);
        // Add code to make changes to table here
        $.ajax({
                url:baseURL+"/new/index.php/reports/ajax",
                type : "GET",
               

                     success: function(repons) {
                      
                     },
                        error: function() {
                           alert('not validfdfd');
                        }
              });
        // Call the original action function afterwards to
        // continue the action.
        // Otherwise you're just overriding it completely.
        if ($.fn.dataTable.ext.buttons.csvHtml5.available( dt, config )) {
            $.fn.dataTable.ext.buttons.csvHtml5.action(e, dt, button, config);
        }
        else {
            $.fn.dataTable.ext.buttons.csvFlash.action(e, dt, button, config);
        }
    } */
            }
        ],
        "lengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
		columnDefs: [
		   { orderable: false, targets: -1 }
		]
    });
	/* CR #32233 */
	$('#stuck_tickets_fcc_retry').DataTable({
        responsive: true,
        paging: false,
        searching: false,
        dom: 'lBfrtip',
        "lengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]]
    });
	$('#fcc_check_all').change(function () {
		$('input:checkbox').not(this).prop('checked', this.checked);
	});
	/* CR #32233 */
	
fcc_table = $('#tickets_fcc_retry').DataTable({
        responsive: true,
        paging: false,
        searching: true,
        dom: 'lBfrtip',
        buttons: [
            {
                extend: 'csv',
                text: 'Export Data',
                title: 'tickets_fcc_retry_' + dd + "_" + mm + "_" + yyyy + "_" + hour + "_" + min + "_" + second,
                
               action: function(e, dt, button, config) {
        // Add code to make changes to table here
//        $.ajax({
//                url:"http://192.168.128.55/LTTS2_sara/new/index.php/reports/ajax",
//                type : "GET",
//               
//
//                     success: function(repons) {
//                      
//                     },
//                        error: function() {
//                           alert('not validfdfd');
//                        }
//              });
        // Call the original action function afterwards to
        // continue the action.
        // Otherwise you're just overriding it completely.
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
        rows = $('#tickets_fcc_retry').find('tbody tr');

        checked = $(this).prop('checked');
        $.each(rows, function () {
            var checkbox = $($(this).find('td').eq(11)).find('input').prop('checked', checked);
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
function view_all_last_update()
{
   
    var tablerow = report_table.data().length;
    
    if (counter < tablerow)
    {
        var ticket_link_obj = report_table.cell(':eq(' + counter + ')', 12).data();
      //alert(ticket_link_obj);
        var ticket_id = $(ticket_link_obj).html();
        //alert(ticket_id);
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
                if (report_group_id == '20')
                {
                    if(report_id == '1' || report_id == '2' || report_id == '4' || report_id == '5')
                    {
                        report_table.cell(':eq(' + counter + ')', 18).data(data.log_text);
                    }
                    else
                    {
                        report_table.cell(':eq(' + counter + ')', 17).data(data.log_text);
                    }

                }else if(report_group_id == '40')
                {
                    if(report_id == '7' || report_id == '8') {
                        report_table.cell(':eq(' + counter + ')', 17).data(data.log_text);
                    }else{
                        report_table.cell(':eq(' + counter + ')', 16).data(data.log_text);
                    }
                }
                else
                {
                    report_table.cell(':eq(' + counter + ')', 16).data(data.log_text);
                }
                counter++;
                view_all_last_update();
            } else {
                counter++;
                view_all_last_update();
            }
        });

    } else {
        hide_show_all_button = 0;
        counter = 0;
    }
}

function get_supporters(obj)
{
    var groupId = $(obj).val();
    var get_group_supporters_url = $('#ajax_get_group_supporters').val();
    $("#supporter").empty();

    if (groupId > 0)
    {
        $.ajax({
            url: get_group_supporters_url,
            type: "GET",
            data: {groupId: groupId},
            dataType: "json"
        }).done(function(data) {
            if (data) {
                var options = "<option value='' selected>" + "Please Select" + "</option>";
                for (var i = 0; i < data.length; i++)
                {
                    options += "<option value='" + data[i].user_id + "'>" + data[i].user_name + "</option>";
                }
                $("#supporter").empty().append(options);
            }
        });
    } else if (groupId == "" || groupId == '0') {
        $("#supporter").html(default_supporter);
    }
}

function get_group_statues(obj, report_group_id, platform) {
    var transfer_group = $(obj).val();
    var get_group_supporters_url = $('#ajax_get_group_statuses').val();
    $("#status").empty();

    if (transfer_group > 0 && report_group_id > 0)
    {
        $.ajax({
            url: get_group_supporters_url,
            type: "GET",
            data: {report_group_id: report_group_id, transfer_group: transfer_group, platform: platform},
            dataType: "json"
        }).done(function(data) {
            if (data) {
                var options = "<option value='' selected>" + "Please Select" + "</option>";
                for (var i = 0; i < data.length; i++)
                {
                    options += "<option value='" + data[i] + "'>" + data[i] + "</option>";
                }
                $("#status").empty().append(options);
            }
        });
    } else if (transfer_group == "" || transfer_group == '0') {
        $("#status").html(default_status);
    }

}
function OpenPopUpWindow(url) {
    window.open(url, "mywindow", "location=1,status=1,scrollbars=1,width=1000,height=900");
}


$("#check_all").click(function () {
    $(".checkBoxClass").prop('checked', $(this).prop('checked'));
});