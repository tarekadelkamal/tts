var default_problems = ""; 
var default_status = $("[name='custom_field_3']").val();
var default_group = $("[name='group_security']").val();
var problem_default_value = $("[name='custom_field_18']").val();
$(document).ready(function () {


    //adding max length of text in short description
    $("#log_entry").change(function () {
        if ($(this).val().length > 2000)
        {
            alert("Not allow more than 2000 char.");
        }
    });

    //get current platform name
    platform_name = $("[name='custom_field_19']").val();
    // if($("[name='custom_field_18']") && (platform_name == 'ADSL' || platform_name == 'VDSL'))
    // {
    //get defualt problem
    default_problems = $("[name='custom_field_18']").html();
    // }

    //CR#25543
    //set date time picker for fields with class(datetimepicker)
    $(".datetimepicker").datetimepicker({
        value: "",
        format: 'Y/m/d g:i:s A',
        formatTime: 'g:i:s A',
        formatDate: 'Y/m/d',
        step: 15
    });
});
            //mark need follow up
            var follow_up = $("[name='custom_field_35']").val();
            if(follow_up != '' && follow_up != '0')
            {
	            $("#need_follow_up").prop('checked',true);
	            $("#custom_field_35").show("slow");
            }
//need follow up
$("#need_follow_up").click(function() {
    if ($(this).is(':checked')) {
        $("#custom_field_35").show("slow");
    } else {
        $("#custom_field_35").hide("slow");
                    $("#custom_field_35").val('');
    }
});

//show EMS order  id for Surveillance ADSL Bundle problem
$("[name='custom_field_18']").change(function () {
    var selectedValue = $("[name='custom_field_18']").val();
    if (selectedValue == "Surveillance ADSL Bundle") {
        $("[name='custom_field_56']").parent('div').parent('div').show();
    } else {
        $("[name='custom_field_56']").parent('div').parent('div').hide();
    }

    var current_status = $("[name='custom_field_3']").val();
    if (current_status == 'Closed' || current_status == 'Waiting for customer') {
        var platform = $("[name='custom_field_19']").val();
        var problem = $("[name='custom_field_18']").val();
        var status = $("[name='custom_field_3']").val();
        //get closing reason
        getClosingReasons(platform, problem, status);
    }
});
//get support group statuses
function get_group_statues(obj, user_group_id) {
    var transfer_group = $(obj).val();
    var get_group_statuses_url = $('#ajax_get_group_statuses').val();
    var get_group_supporters_url = $('#ajax_get_group_supporters').val();
    var platform = $("[name='custom_field_19']").val();

    //set sla value for IU group
    if (transfer_group == 20) {
        var sla = $('#pop_sla').val();
        $("[name='custom_field_62']").val(sla);
    } else {
        $("[name='custom_field_62']").val("");
    }

    //set allow problem and status for another group tranform
    user_groups_array = $("#user_groups").val();
    user_groups_array = JSON.parse("[" + user_groups_array + "]");
    if (default_group == 20 && default_group != transfer_group) {
        $("[name='custom_field_18']").prop('disabled', false);
        $("[name='custom_field_3']").prop('disabled', false);
    } else if (default_group == 20 && $.inArray(20, user_groups_array) == '-1') {
        $("[name='custom_field_18']").prop('disabled', true);
        $("[name='custom_field_3']").prop('disabled', true);
    }

    

    //get group status
    if (transfer_group > 0 && user_group_id > 0) {
        $.ajax({
            url: get_group_statuses_url,
            type: "GET",
            data: {transfer_group: transfer_group, platform: platform},
            dataType: "json"
        }).done(function (data) {
            if (data) {
                var options = "";
                for (var i = 0; i < data.length; i++) {
                    options += "<option value='" + data[i] + "'>" + data[i] + "</option>";
                }
                $("[name='custom_field_3']").empty().append(options);

                $("[name='custom_field_3'] option").each(function () {
                    if (this.value == default_status) {
                        $("[name='custom_field_3']").val(default_status);
                    }
                });
            }
        });
    }
    //get group supporters
    if (transfer_group > 0) {
        $.ajax({
            url: get_group_supporters_url,
            type: "GET",
            data: {group_id: transfer_group},
            dataType: "json"
        }).done(function (data) {
            if (data) {
                var options = "";
                for (var i = 0; i < data.length; i++) {
                    if (data[i].user_id == '3') {
                        options += "<option value='" + data[i].user_id + "' selected>" + data[i].user_name + "</option>";
                    } else {
                        options += "<option value='" + data[i].user_id + "'>" + data[i].user_name + "</option>";
                    }
                }
                $("[name='user_security']").empty().append(options);
            }
        });
    }
                 //enable NOC Types
			    if (transfer_group == '4')
			    {
			    	$("[name='custom_field_66']").prop('disabled', false);
			    	$("[name='custom_field_66']").attr('required', true);
			    }
			    else
			    {
			    	$("[name='custom_field_66']").prop('disabled', true);
			    	$("[name='custom_field_66']").attr('required', false);
			    }

            }

            //when status change
            $("[name='custom_field_3']").change(function () {

    //clear closing reason and sub closing reason
    $("[name='custom_field_48']").empty();
    $("[name='custom_field_63']").empty();
	$("#ftth_load_sub_status").hide();

    if ($(this).val() == 'Closed' || $(this).val() == 'Waiting for customer') {
        var platform = $("[name='custom_field_19']").val();
        var problem = $("[name='custom_field_18']").val();
        var status = $("[name='custom_field_3']").val();

        $("[name='custom_field_48']").closest('div.form-group').show();

        if ($("[name='custom_field_3']").val() == 'Waiting for customer') {
            $("[name='custom_field_48']").parent('div').prev().find('label').html("Sub reason");
            $("[name='custom_field_63']").closest('div.form-group').hide();

        } else {
            $("[name='custom_field_48']").parent('div').prev().find('label').html("Closing reason");
            $("[name='custom_field_63']").closest('div.form-group').show();
        }
        //get closing reason
        getClosingReasons(platform, problem, status);
    } else if ($(this).val() == 'Resolved' || $(this).val() == 'Rejected') {
		var platform = $("[name='custom_field_19']").val();
        var problem = $("[name='custom_field_18']").val();
        var status = $("[name='custom_field_3']").val();
		getFtthSubStatus(platform, problem, status);
    } else {
        $("[name='custom_field_48']").closest('div.form-group').hide();
        $("[name='custom_field_63']").closest('div.form-group').hide();
    }

});

//get closing reasons and sub closing reasons
function getClosingReasons(platform, problem, status) {
    var ajax_get_closing_reasons_url = $('#ajax_get_closing_reasons').val();
    $.ajax({
        type: "POST",
        url: ajax_get_closing_reasons_url,
        dataType: "json",
        data: {problem: problem, platform: platform, status: status},
        success: function (data) {
            if (data.length > 0) {
                $("[name='custom_field_48']").prop('required', true);
                for (i = 0; i < data.length; i++) {
                    var op = new Option(data[i].closingReason, data[i].closingReason);
                    if (data[i].sub_closing_reason == null)
                        data[i].sub_closing_reason = "";
                    if ($(status != 'Waiting for customer')) {
                        op.setAttribute("sub_closing_reason", data[i].sub_closing_reason);
                        $("[name='custom_field_48']").append(op);
                    }
                }
                if ($(status != 'Waiting for customer')) {
                    $("[name='custom_field_63']").val(data[0].sub_closing_reason);

                    /*get sub closing reason from closing reason list*/
                    $("[name='custom_field_48']").change(function () {
                        var sub_closing_reason_value = $("option:selected", this).attr("sub_closing_reason");
                        $("[name='custom_field_63']").val(sub_closing_reason_value);
                    });
                } else {
                    $("[name='custom_field_63']").unbind("change");
                }
            }
            $("[name='custom_field_48']").prop('required', false);
        }
    });
}

//get ftth sub status
function getFtthSubStatus(platform, problem, status) {
    var ajax_get_ftth_sub_status_url = $('#ajax_get_ftth_sub_status_url').val();
    $.ajax({
        type: "GET",
        url: ajax_get_ftth_sub_status_url,
        //dataType: "json",
		//dataType: "html",  
        data: {problem: problem, platform: platform, status: status},
        success: function (data) {
			$("#ftth_load_sub_status").show();
			$("#ftth_sub_status").html(data); 
            //$("#ftth_load_sub_status").html(data);
        }
    });
}

/*on click submit button make validation for some custom fields*/
$("[name=edit_ticket]").click(function (e) {
    var secondary_mobile = validateScondaryMobile();
    var cpe = $("[name='custom_field_13']").val();
    var platform = $("[name=custom_field_19]").val();
    if (secondary_mobile.length > 0) {
        e.preventDefault();
        alert(secondary_mobile);
    } else if (platform != 'Wi-Fi' && platform != 'Domain and Hosting' && (cpe.length == 0 || cpe == 'Please Select')) {
        e.preventDefault();
        alert('Please Select CPE.');
    } else {
        $('input:disabled, select:disabled').each(function () {
            $(this).removeAttr('disabled');
        });
    }

});

/*validate secondary mobile CR# 23109*/
function validateScondaryMobile() {
    message = "";
    var supporter_group = $("[name='group_security']").val();
    var old_supporter_group = $("old_supporter_group_id").val();
    if (old_supporter_group != supporter_group && (supporter_group == 20 || supporter_group == 40)) {
        var secondary_mobile = $("[name='custom_field_54']").val();
        if(!isNaN(secondary_mobile)){
        	var res = secondary_mobile.match(/^\d{11}$/g);
        }else{
        	var res = secondary_mobile;
        }

        if (!res) {
            message = "Secondary Mobile Number Is Required With (11) digits length";
        }
    }
    return message;
}

function OpenPopUpWindow(url) {
    window.open(url, "mywindow", "location=1,status=1,scrollbars=1,width=1000,height=900");
}

function smsForm(url) {
    window.open(url, "ldapwindow", "location=1,status=1,scrollbars=1,width=900,height=900");

}

function fccForm(url) {
    window.open(url, "ldapwindow", "location=1,status=1,scrollbars=1,width=900,height=900");
}





