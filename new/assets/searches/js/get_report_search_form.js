

      
$(document).ready(function() {
    $('#platform').change(function() {
        $("#zones").val(0);
        $("#drpExch").empty();
    });

$('#zones').change(function(){
    
    var zondId = $(this).val();
    var exchange_url = $("#ajax_exchange_url").val();
    if (zondId > 0)
    {
        $("#custom_field_31").empty();
        $.ajax({
            url: exchange_url,
            type: "GET",
            data: {zoneId: zondId, report_id: $("[name='hidden_report_id']").val(), platform: $("#custom_field_19").val()},
            dataType: "json",
            
        }).done(function(data) {
            if (data) {
                var options = "<option value='' selected>" + "Please Select" + "</option>";
                for (var i = 0; i < data.length; i++)
                {
                    options += "<option value='" + data[i].POPId + "'>" + data[i].POPName + "</option>";
                }
                $("#custom_field_31").css({'width': '100%'});
                $("#custom_field_31").empty().append(options);
                
            }
        });
    } else {
        $("#custom_field_31").empty();
    }
});
});
