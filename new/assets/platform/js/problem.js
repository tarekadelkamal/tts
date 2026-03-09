// Load Pops by platform
$('#custom_field_19').change(function(){
	var platform_val = $(this).val();
	var ajax_problems_url = $("#ajax_problems_url").val();
	$("#custom_field_18").empty();
	$('#custom_field_18').append('<option value></option>');
    $.ajax({
        type: "POST",
        url: ajax_problems_url,
        data: {platform : platform_val},
        dataType:"json",//return type expected as json
        success: function(problems){
        	$.each(problems,function(key,val){
            	var opt = $('<option />'); 
                opt.val(val);
                opt.text(val);
                $('#custom_field_18').append(opt);
           });
        }
    });
});