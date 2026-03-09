$(document).ready(function () {
        //display ency mobile values
    $(".ency").click(function () {
        var ticket_num=$(this).attr('ticket_num');
       $('.ency').hide();
        $.ajax({
            url: "get_ajax_mobile_value",
            type: "GET",
            data: {ticket_num:ticket_num},
            dataType: "json"
        }).done(function (data) {
            if (data) {
            	document.getElementById("custom_field_28").value = data['custom_field_28'];
            	document.getElementById("custom_field_54").value = data['custom_field_54'];
            }
        });




        
    });

  
   
});