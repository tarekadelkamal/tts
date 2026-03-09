// Load
$('#search_field').on("click", function(e) {
     e.preventDefault();
     //alert('dd');
	var group_id = $("#group_id").val();
       
	var custom_field_19 = $("#custom_field_19").val();
       // alert(custom_field_19);
    // Load custom fields by group id only
    
	var ajax_url = $("#ajax_url").val();
      
	$.ajax({
		type : 'post',
		url : ajax_url,
		data: {group_id : group_id, platform_id: custom_field_19 },
             
		success : function (data) {
                   
			$("#ajax_load").html(data);
		}
        
                
	});
});


