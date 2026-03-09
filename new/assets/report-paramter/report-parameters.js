/*
* created by Tarek
*/
// Load
$('#report_id').change(function(){
    
    var group_id_val = $(this).val();
    var report_val = $("#report_id").val();
    // Load custom fields by group id only
    var ajax_url =  $("#ajax_url").val() ; 

    $.ajax({
        
        type : 'POST',
        url  : ajax_url,
        data : { report : report_val , from_group : group_id_val },
        success : function (data) {
            $("#ajax_load").html(data);
        }
    });
});