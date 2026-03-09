// Load
$('#from_group').change(function(){
	var group_id_val = $(this).val();
	var platform_val = $("#platform_id").val();
    // Load custom fields by group id only
	var ajax_url = $("#ajax_url").val();
	$.ajax({
		type : 'POST',
		url : ajax_url,
		data: {from_group : group_id_val, platform: platform_val},
		success : function (data) {
			$("#ajax_load").html(data);
		}
	});
});


