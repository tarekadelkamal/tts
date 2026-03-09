      
$(document).ready(function() {
    $('#platform').change(function() {
        $("#zones").val(0);
        $("#drpExch").empty();
    });
});
function getZonePops(obj)
{
    var zondId = $(obj).val();
    var exchange_url = $("#ajax_exchange_url").val();
    if (zondId > 0)
    {
        $("#drpExch").empty();
        $.ajax({
            url: exchange_url,
            type: "GET",
            data: {zoneId: zondId, report_id: $("[name='hidden_report_id']").val(), platform: $("#platform").val()},
            dataType: "json"
        }).done(function(data) {
            if (data) {
                var options = "<option selected>" + "Please Select" + "</option>";
                for (var i = 0; i < data.length; i++)
                {
                    options += "<option value='" + data[i].POPId + "'>" + data[i].POPName + "</option>";
                }
                $("#drpExch").css({'width': '100%'});
                $("#drpExch").empty().append(options);
            }
        });
    } else {
        $("#drpExch").empty();
    }
}