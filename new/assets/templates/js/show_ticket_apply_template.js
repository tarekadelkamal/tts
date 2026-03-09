
function get_template_content(obj_template){
    var template_id = $(obj_template).val();
    var template_url = $('#ajax_template_url').val();
    if(template_id != '' && template_id != '0') {
        $.ajax({
            'url': template_url,
            'type': 'POST',
            'data': {'template_id': template_id},
            'success': function (data) {
                data = JSON.parse(data);
                if(data.templet)
                {
                    $("#message").val(data.templet);
                }
            }
        });
    }
    else{
        $("#message").val("");
    }
}


