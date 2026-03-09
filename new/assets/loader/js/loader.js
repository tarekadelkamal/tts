$(function() {
	var action_name = $("#action_name").val();
	var type_val = $("#type").val();
	// get the hash 
    var csrf_hash = $("#csrf_input").val();
    var csrf_token_name = $("#csrf_input").attr("name");
    var dataObject = {'type' : type_val};
    dataObject[csrf_token_name] = csrf_hash;
	$.ajax({
		dataType:'json',
		type:'POST',
	    url:action_name,
	    data: dataObject,
	    cache: false,
		success : function (data) {
			$(".cssload-container").hide();
			$("#spinningTextG").hide();
			if (data['ajax_view'])
			{
				$(".panel-body").html(data['ajax_view']);
			}
			if (data['ajax_js'])
			{
				$(".panel-body").append(data['ajax_js']);
			}	
		}
	}); 	
});
