/*
* created by Tarek
*/
// Load
$('#report_id').change(function(){

    var report_id = $(this).val();
    
    // Load custom fields Groups By report
    var ajax_url =  $("#ajax_url").val() ;

    $.ajax({
        
        type : 'POST',
        url  : ajax_url,
        data : {report : report_id },
        success : function (data) {
            $("#ajax_load").html(data);
        }
    });
});