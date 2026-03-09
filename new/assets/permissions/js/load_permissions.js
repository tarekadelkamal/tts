$(document).ready(function() {
	  

	$("#group_id").change(function(){
		$("#user_name").val("");
	});
	$('input[name=user_name]').change(function() {
		$("#group_id").val("");
	});
	
	
	
	$('#search_btn').click(function(){
		var group_id = $("#group_id").val();
		var user_name = $("#user_name").val();
		if(!group_id && !user_name)
		{
			alert("Please select group or enter username");
			return false;
		}
		$("#load_permissions").html("");
		$("#submit_button").attr("disabled", true);
		var url = $("#get_group_users_permissions").val();
		$.ajax({
            url: url,
            type: "GET",
            data: { user_name: user_name,group_id:group_id},
            //dataType: "json",
			success: function (data) {
				if(data)
				{
					
					$("#submit_button").removeAttr('disabled');
					$("#load_permissions").html(data);
					
				}
				else
				{
					alert('Can\'t retrieve needed Data. Please check username ');
				}
			},
            error: function (){
				console.log("here");
                alert('error');
            }
        });
	});

});