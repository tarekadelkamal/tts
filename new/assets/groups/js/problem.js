// Load statuses by To Group
$('#group_id').change(function(){
	var group_id_val = $(this).val();
	var platform_val = $('#platform_id').val();
	var from_group_val = $('#from_group').val();
	var ajax_get_group_statuses = $("#ajax_get_group_problems").val();
	$("#custom_field_18").empty();
	$('#custom_field_18').append('<option value></option>');
    $.ajax({
        type: "POST",
        url: ajax_get_group_statuses,
        data: { platform_id : platform_val, from_group_id : from_group_val, group_id : group_id_val},
        dataType:"json",//return type expected as json
        success: function(statuses){
        	$.each(statuses,function(key,val){
            	var opt = $('<option />'); 
                opt.val(val);
                opt.text(val);
                $('#custom_field_18').append(opt);
           });
        }
    });
});