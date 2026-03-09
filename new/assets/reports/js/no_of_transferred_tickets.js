var today = new Date();
var dd = today.getDate();
var mm = today.getMonth() + 1;
var yyyy = today.getFullYear();
var hour = today.getHours();
var min = today.getMinutes();
var second = today.getSeconds();

$(document).ready(function(){

    var search_type = $("#search_type").val();
    $("#"+search_type+"_fields").show();

    $(".search_type").on('click',function(){
        var name = $(this).val();

        if(name == "one_to_one")
        {
            $("#one_to_one_fields").show();
            $("#all_to_one_fields").hide();
            $("#one_to_all_fields").hide();
        }
        else if(name == "all_to_one")
        {
            $("#one_to_one_fields").hide();
            $("#all_to_one_fields").show();
            $("#one_to_all_fields").hide();
        }
        else if(name == "one_to_all")
        {
            $("#one_to_one_fields").hide();
            $("#all_to_one_fields").hide();
            $("#one_to_all_fields").show();
        }
        else
        {
            $("#one_to_one_fields").hide();
            $("#all_to_one_fields").hide();
            $("#one_to_all_fields").hide();
        }
    });


    var platform = $("#platform").get(0);
    get_platform_problem(platform);

    $('#no_of_transferred_tickets_table').DataTable({
        responsive: true,
        paging: false,
        searching: false,
        dom: 'lBfrtip',
        buttons: [
            {
                extend: 'csv',
                text: 'Export Data',
                title: 'ReportData_' + dd + "_" + mm + "_" + yyyy + "_" + hour + "_" + min + "_" + second,
                exportOptions: {
                    modifier: {
                        search: 'none'
                    }
                }
            }
        ],
        "lengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]]
    });
});
function load_data_ajax(id){
    var controller = 'reports';
    var base_url = '<?php echo site_url(); ?>'
    var value = $('#'+id).val();
    $.ajax({
        'url' : base_url + '/' + controller + '/closed_items_by_closing_reasons_report',
        'type' : 'POST', //the way you want to send data to your URL
        'data' : {'ajax_type_id' : id, 'ajax_value' : value},
        'success' : function(data){ //probably this request will return anything, it'll be put in var "data"
            if(data){
                alert(data);
                //	success
            }
        }
    });
}

$('#start_date').datetimepicker({
    format:'d-m-Y H:i',
    formatDate : 'd-m-Y H:i',
    step: 15,
    onShow:function(ct){
        var end_date = $('#end_date').val()?$('#end_date').val():false;
        if (end_date != false) {
            var new_end_date = Date.parseDate(end_date, "d-m-Y H:i");
            new_end_date.setMonth( new_end_date.getMonth( ) - 1 );
            var min_date = new_end_date.dateFormat("d-m-Y H:i");
            this.setOptions({
                maxDate: end_date,
                minDate: min_date
            });
        } else {
            this.setOptions({
                maxDate: '+1970/01/2'
            });
        }
    }
});

$('#end_date').datetimepicker({
    format: 'd-m-Y H:i',
    formatDate : 'd-m-Y H:i',
    step: 15,
    onShow:function(ct){
        var start_date = $('#start_date').val()?$('#start_date').val():false;
        if (start_date != false) {
            var new_start_date = Date.parseDate(start_date, "d-m-Y H:i");
            new_start_date.setMonth( new_start_date.getMonth( ) + 1 );
            var min_date = new_start_date.dateFormat("d-m-Y H:i");
            this.setOptions({
                maxDate: new_start_date,
                minDate: start_date
            });
        } else {
            this.setOptions({
                maxDate: '+1970/01/2'
            });
        }
    }
});


function get_platform_problem(obj)
{
    var platform = $(obj).val();
    var platform_problem_url = $("#ajax_platform_problem_url").val();

    if (platform.length > 0)
    {
        $("#problem").empty();
        $.ajax({
            url: platform_problem_url,
            type: "GET",
            data: {platform: platform},
            dataType: "json"
        }).done(function(data) {
            if (data) {
                var options = "";
                var problem_value = $("#problem_value").val();
                for (var i = 0; i < data.length; i++)
                {
                    if(problem_value == data[i])
                    {
                        options += "<option value='" + data[i] + "' selected>" + data[i] + "</option>";
                    }
                    else
                    {
                        options += "<option value='" + data[i] + "'>" + data[i] + "</option>";
                    }
                }
                $("#problem").empty().append(options);
                $("#problem").show();
                $("#problem_label").show();
            }
        });
    } else {
        $("#problem").hide().empty();
        $("#problem_label").hide();
    }
}