/*
* created by Tarek
*/
// Load
$('#report').change(function(){

    var report_id_val = $(this).val();
    var group_val = $("#from_group").val();
    var ajax_url = $("#ajax_url").val() ;
    
    $.ajax({
        
        type : 'POST',
        url  : ajax_url,
        data : {from_group : group_val , report : report_id_val },
        success : function (data) {
            $("#ajax_load").html(data);
        }
    });
});