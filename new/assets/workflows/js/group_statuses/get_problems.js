var current_problem_value = $("#custom_field_18").val(); 
// Load problems by my group and transfer group and platform when change transfer group
$('#group_security').change(function(){
    var group_id_val = $(this).val();
    var my_group_val = $("#my_group").val();
    var platform_val = $("#custom_field_19").val();
    var ajax_problem_url = $("#ajax_problem_url").val();
    $.ajax({
        type: "POST",
        url: ajax_problem_url,
        data: {group_id : group_id_val, my_group : my_group_val,  platform: platform_val},
        dataType:"json",//return type expected as json
        success: function(problems){
            $("#custom_field_18").empty();
            $.each(problems,function(key,val){
                var opt = $('<option />'); 
                opt.val(val);
                opt.text(val);
                $('#custom_field_18').append(opt);
                if (val == current_problem_value){
                    $("#custom_field_18").val(current_problem_value);
                }
           });
           
        }
    });
});

// Load problems by my group and transfer group and platform when change my group
$('#my_group').change(function(){
    var my_group_val = $(this).val();
    var group_id_val = $("#group_security").val();
    var platform_val = $("#custom_field_19").val();
    var ajax_problem_url = $("#ajax_problem_url").val();
    $.ajax({
        type: "POST",
        url: ajax_problem_url,
        data: {group_id : group_id_val, my_group : my_group_val,  platform: platform_val},
        dataType:"json",//return type expected as json
        success: function(problems){
            $("#custom_field_18").empty();
            $.each(problems,function(key,val){
                var opt = $('<option />'); 
                opt.val(val);
                opt.text(val);
                $('#custom_field_18').append(opt);
           });
           $("#custom_field_18").val(current_problem_value);
        }
    });
});