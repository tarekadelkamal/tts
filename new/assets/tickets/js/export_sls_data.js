$(document).ready(function () {
    
    //adding max length of text in short description
    $("#sls_id").change(function () {
        var val=$(this).find('option:selected').attr("name");

         $('#group_name').val(val);

        
    });
   
});