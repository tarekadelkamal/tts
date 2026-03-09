$(document).ready(function(){
    var modal_obj = "";
    $("button:reset").click(function(){
        $("#template_details_alert").hide();
        $("#message").val("");
    });
});

function get_template_content(obj_template){
    var template_id = $(obj_template).val();
    var template_url = $('#ajax_template_url').val();
    var template_details = "";
    if(template_id != '' && template_id != '0') {
        $.ajax({
            'url': template_url,
            'type': 'POST',
            'data': {'template_id': template_id},
            'success': function (data) {
                data = JSON.parse(data);
                if(data.sms_id)
                {
                    $("#message").val(data.templet);
                    $("#template_details_alert").show();
                    template_details = "According to this Template, this ticket will transfer to <b class='highlight'>("+data.group_name+")</b> with Status <b class='highlight'>("+data.menu_value+")</b> After Adding Comment.";
                    $("#template_details_alert").find('span').html(template_details);

                }
            }
        });
    }
    else{
        $("#template_details_alert").hide();
        $("#modal_success_alert").hide();
        $("#modal_failed_alert").hide();
        $("#message").val("");
    }
}

function show_template_modal(report_id, ticket_number, account_number, obj)
{

    $("#modal_success_alert").hide();
    $("#modal_failed_alert").hide();
    $("#template_details_alert").hide();
    $("#item_id_span").html(ticket_number);
    $("#item_id").val(ticket_number);
    $("#report_id").val(report_id);
    $("#ticket_apply_template").get(0).reset();
    $("#message").val("");
    modal_obj = obj;
    document.getElementById('item_id_span').href =  url+"index.php/tickets/edit_ticket?ticket_id="+ticket_number;
}

$('#ticket_apply_template').submit(function(e){
    e.preventDefault();
    var template_id = $("#template_id").val();
    var ticket_apply_template_url = $('#ajax_ticket_apply_template_url').val();
    if(template_id != '')
    {
        $.ajax({
            'url': ticket_apply_template_url,
            'type': 'POST',
            'data': $("#ticket_apply_template").serialize(),
            'success': function (data) {
                data = JSON.parse(data);
                var message = "";
                if(data.type == 'success')
                {
                    var ticket_number = $("#item_id").val();
                    var base_url = $("#base_url").val();
                    $("#modal_success_alert").find("span").html(data.detail+"#<a href='"+base_url+"new/index.php/tickets/edit_ticket?ticket_id="+ticket_number+"' target='_blank'>"+$("#item_id").val()+"</a>");
                    $("#modal_success_alert").show();
                    $("#modal_failed_alert").hide();
                    $(modal_obj).closest('tr').addClass('success');

                }
                else
                {
                    $("#modal_failed_alert").find("span").html(data.detail);
                    $("#modal_failed_alert").show();
                    $("#modal_success_alert").hide();
                }
            }
        });
    }
});
