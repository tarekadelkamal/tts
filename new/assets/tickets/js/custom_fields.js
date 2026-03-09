var default_problems = ""; 



$(document).ready(function () {

    //adding max length of text in short description
    $("[name='custom_field_42']").change(function () {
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
        format: 'Y/m/d g:i A',
        formatTime: 'g:i A',
        formatDate: 'Y/m/d',
        step: 15
    });
});
//platform dropdown
$("[name='custom_field_19']").change(function () {
    $('#create_ticket_form').submit();
});

function get_customer_data()
{
    
    var platform = $("[name='custom_field_19']").val();
    var get_customer_data_fun = "";
    var params = "";
    var account_number = $("[name='custom_field_22']").val();
    var phone_no = $("[name='custom_field_25']").val();
    var area_code = $("[name='areacode']").val();
    if (platform == "ADSL" || platform == "VDSL")
    {
        get_customer_data_fun = 'ajax_get_customer_data_adsl';
        params = {account_number: account_number, area_code: area_code, phone_no: phone_no};
    } else if (platform == "Domain and Hosting")
    {
        var domain_name = $("[name='custom_field_9']").val();
        get_customer_data_fun = 'ajax_get_customer_data_domain';
        params = {account_number: account_number, domain_name: domain_name};
    } else if (platform == "Email" || platform == "Duetto" || platform == "EVDO" || platform == "E-learning")
    {
        get_customer_data_fun = 'ajax_get_customer_data_evdo';
        params = {account_number: account_number, phone_no: phone_no};
    } else if (platform == "FTTH")
    {
        get_customer_data_fun = 'ajax_get_customer_data_ftth';
        params = {account_number: account_number, phone_no: phone_no};
    } else if (platform == "Wi-Fi")
    {
        var user_mobile = $("[name='custom_field_28']").val();
        var user_name = $("[name='custom_field_45']").val();
        get_customer_data_fun = 'ajax_get_Customer_data_wifi';
        params = {user_mobile: user_mobile, user_name: user_name};
        
    }
    if (get_customer_data_fun)
    {
        $.ajax({
            url: get_customer_data_fun,
            type: "POST",
            data: params,
            dataType: "json",
            beforeSend: function () {
                $(".search_loading_image").parent().find('input[type=button]').hide();
                $(".search_loading_image").show();
            },
            
        }).success(function (data) {
            
            if (data['sys_type'] == 'bes')
            {
                alert(data['msg']);
            } else {
                for (var index in data)
                {
                    if (index == 'custom_field_55')
                    {
                        if (data[index] == '1' && platform != 'VDSL')
                        {
                            alert("No customer found as this is VDSL customer and platform not VDSL !!!");
                            return false;
                        }
                        else if (data[index] == '0' && platform == 'VDSL')
                        {
                            alert("No customer found as this is not VDSL customer and platform VDSL !!!");
                            return false;
                        }
                        $("[name='" + index + "']").prop('checked', true);
                    } else
                    {
                        var element_value = data[index];
                        $("[name='" + index + "']").val(element_value);
                    }
                }
                //set sla value for IU group
                var supporter_group = $("[name='group_security']").val();
                if (supporter_group == 20)
                {
                  var sla = $('#pop_sla').val();
                  $("[name='custom_field_62']").val(sla);
                }else{
                  $("[name='custom_field_62']").val("");
                }
            }
        }).fail(function (xhr) {
            var data = xhr.responseJSON;
            for (var index in data)
            {
                if (index == 'custom_field_55')
                {
                    if (data[index] == '1' && platform != 'VDSL')
                    {
                        alert("No customer found as this is VDSL customer and platform not VDSL !!!");
                        return false;
                    }
                    else if (data[index] == '0' && platform == 'VDSL')
                    {
                        alert("No customer found as this is not VDSL customer and platform VDSL !!!");
                        return false;
                    }
                    $("[name='" + index + "']").prop('checked', true);
                } else
                {
                    var element_value = data[index];
                    $("[name='" + index + "']").val(element_value);
                }
            }
            console.log("online request some errors");
        }).complete(function () {
            $(".search_loading_image").parent().find('input[type=button]').show();
            $(".search_loading_image").hide();

        });
    }
}
//get customer data offline
function get_customer_data_offline()
{
    var platform = $("[name='custom_field_19']").val();
    var get_customer_data_fun = "";
    var params = "";
    var account_number = $("[name='custom_field_22']").val();
    var phone_no = $("[name='custom_field_25']").val();

    if (platform == "ADSL" || platform == "VDSL" || platform == "Email" || platform == "Duetto" || platform == "EVDO" || platform == "E-learning")
    {
        var area_code = $("[name='areacode']").val();
        get_customer_data_fun = 'ajax_get_customer_data_adsl_offline';
        params = {account_number: account_number, area_code: area_code, phone_no: phone_no};
    } else if (platform == "FTTH")
    {
        get_customer_data_fun = 'ajax_get_customer_data_ftth_offline';
        params = {account_number: account_number, phone_no: phone_no};
    }

    if (get_customer_data_fun)
    {
        $.ajax({
            url: get_customer_data_fun,
            type: "POST",
            data: params,
            dataType: "json",
            beforeSend: function () {
                $(".search_loading_image").parent().find('input[type=button]').hide();
                $(".search_loading_image").show();
            },
        }).success(function (data) {
            console.log(data);
            if(data == false)
            {
                alert("No customer found !!!");
            }else{for (var index in data)
            {
                if (index == 'custom_field_55')
                {
                    if (data[index] == '1' && platform != 'VDSL')
                    {
                        alert("No customer found as this is VDSL customer and platform not VDSL !!!");
                        return false;
                    }
                    else if (data[index] == '0' && platform == 'VDSL')
                    {
                        alert("No customer found as this is not VDSL customer and platform VDSL !!!");
                        return false;
                    }
                    $("[name='" + index + "']").prop('checked', true);
                } else
                {
                    var element_value = data[index];
                    $("[name='" + index + "']").val(element_value);
                }
            }
            //set sla value for IU group
            var supporter_group = $("[name='group_security']").val();
            if (supporter_group == 20)
            {
              var sla = $('#pop_sla').val();
              $("[name='custom_field_62']").val(sla);
            }else{
              $("[name='custom_field_62']").val("");
            }
        }
        }).fail(function (xhr) {
            var data = xhr.responseJSON;
            if (data) {
                var options = "";
                for (var i = 0; i < data.length; i++)
                {
                    if (data[i].user_id == '3')
                    {
                        options += "<option value='" + data[i].user_id + "' selected>" + data[i].user_name + "</option>";
                    } else {
                        options += "<option value='" + data[i].user_id + "'>" + data[i].user_name + "</option>";
                    }
                }
                $("[name='user_security']").empty().append(options);
            }
            console.log("offline request some errors");
        }).complete(function () {
            $(".search_loading_image").parent().find('input[type=button]').show();
            $(".search_loading_image").hide();

        });
    }
}

/**
 * user type for wifi platform
 */
$("#userType").change(function () {

    var user_type = $(this).val();

    if (user_type == 'Registered')
    {
        $("[name='search_online']").attr("disabled", "");
        $("[name='custom_field_22']").val("");
        $("[name='custom_field_45']").val("");
        $("[name='custom_field_38']").val("");
        $("[name='custom_field_37']").val("");
        $("[name='custom_field_39']").val("");
        $("[name='custom_field_40']").val("");
        $("[name='custom_field_50']").val("");
        $("[name='custom_field_8']").val("");
        $("[name='custom_field_25']").val("");
    } else
    {
        $("[name='search_online']").attr("disabled", "disabled");
        $("[name='custom_field_22']").val("Un-Registered");
        $("[name='custom_field_45']").val("Un-Registered");
        $("[name='custom_field_38']").val("0");
        $("[name='custom_field_37']").val("0");
        $("[name='custom_field_39']").val("0");
        $("[name='custom_field_40']").val("0");
        $("[name='custom_field_50']").val("0");
        $("[name='custom_field_8']").val("0");
        $("[name='custom_field_25']").val("0");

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
    if (current_status == 'Closed' || current_status == 'Waiting for customer')
    {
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
    if (transfer_group == 20)
    {
      var sla = $('#pop_sla').val();
      $("[name='custom_field_62']").val(sla);
    }else{
      $("[name='custom_field_62']").val('');
    }

    //get group status
    if (transfer_group > 0 && user_group_id > 0)
    {

        $.ajax({
            url: get_group_statuses_url,
            type: "GET",
            data: {transfer_group: transfer_group, platform: platform},
            dataType: "json"
        }).done(function (data) {
            if (data) {
                var options = "";
                for (var i = 0; i < data.length; i++)
                {
                    options += "<option value='" + data[i] + "'>" + data[i] + "</option>";
                }
                $("[name='custom_field_3']").empty().append(options);
            }
        });
    }
    //get group supporters
    if (transfer_group > 0)
    {
        $.ajax({
            url: get_group_supporters_url,
            type: "GET",
            data: {group_id: transfer_group},
            dataType: "json"
        }).done(function (data) {
            if (data) {
                var options = "";
                for (var i = 0; i < data.length; i++)
                {
                    if (data[i].user_id == '3')
                    {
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

    if ($(this).val() == 'Closed' || $(this).val() == 'Waiting for customer')
    {
        var platform = $("[name='custom_field_19']").val();
        var problem = $("[name='custom_field_18']").val();
        var status = $("[name='custom_field_3']").val();

        $("[name='custom_field_48']").closest('div.form-group').show();

        if ($("[name='custom_field_3']").val() == 'Waiting for customer')
        {
            $("[name='custom_field_48']").parent('div').prev().find('label').html("Sub reason");
            $("[name='custom_field_63']").closest('div.form-group').hide();

        } else
        {
            $("[name='custom_field_48']").parent('div').prev().find('label').html("Closing reason");
            $("[name='custom_field_63']").closest('div.form-group').show();
        }
        //get closing reason
        getClosingReasons(platform, problem, status);
    } else
    {
        $("[name='custom_field_48']").closest('div.form-group').hide();
        $("[name='custom_field_63']").closest('div.form-group').hide();
    }

});

//get closing reasons and sub closing reasons
function getClosingReasons(platform, problem, status)
{
    var ajax_get_closing_reasons_url = $('#ajax_get_closing_reasons').val();
    $.ajax({
        type: "POST",
        url: ajax_get_closing_reasons_url,
        dataType: "json",
        data: {problem: problem, platform: platform, status: status},
        success: function (data) {
            if (data.length > 0)
            {
                $("[name='custom_field_48']").prop('required', true);
                for (i = 0; i < data.length; i++)
                {
                    var op = new Option(data[i].closingReason, data[i].closingReason);
                    if (data[i].sub_closing_reason == null)
                        data[i].sub_closing_reason = "";
                    if ($(status != 'Waiting for customer'))
                    {
                        op.setAttribute("sub_closing_reason", data[i].sub_closing_reason);
                        $("[name='custom_field_48']").append(op);
                    }
                }
                if ($(status != 'Waiting for customer'))
                {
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

/*on click submit button make validation for some custom fields*/
$("[name=add_ticket]").click(function (e) {
    var secondary_mobile = validateScondaryMobile();
    var cpe = $("[name='custom_field_13']").val();
    var platform = $("[name=custom_field_19]").val();
    if (secondary_mobile.length > 0)
    {
        e.preventDefault();
        alert(secondary_mobile);
    } else if (platform != 'Wi-Fi' && platform != 'Domain and Hosting' && (cpe.length == 0 || cpe == 'Please Select')) {
        e.preventDefault();
        alert('Please Select CPE.');
    }

});

/*validate secondary mobile CR# 23109*/
function validateScondaryMobile()
{
    message = "";
    var supporter_group = $("[name='group_security']").val();
    if (supporter_group == 20 || supporter_group == 40)
    {
        var secondary_mobile = $("[name='custom_field_54']").val();
        var res = secondary_mobile.match(/^\d{11}$/g);

        if (!res)
        {
            message = "Secondary Mobile Number Is Required With (11) digits length";
        }
    }
    return message;
}

function reset_create_form(field_id)
{
	var field_no = $(field_id).val();
	document.getElementById("create_ticket_form").reset();
	$(field_id).val(field_no);
}
