// Load Pops by platform
$('#custom_field_19').change(function(){
	var platform_val = $(this).val();
	var ajax_pops_url = $("#ajax_pops_url").val();
	$("#custom_field_31").empty();
	$('#custom_field_31').append('<option value></option>');
    $.ajax({
        type: "POST",
        url: ajax_pops_url,
        data: {platform : platform_val},
        dataType:"json",//return type expected as json
        success: function(pops){
        	$.each(pops,function(key,val){
            	var opt = $('<option />'); 
                opt.val(key);
                opt.text(val);
                $('#custom_field_31').append(opt);
           });
        }
    });
});




