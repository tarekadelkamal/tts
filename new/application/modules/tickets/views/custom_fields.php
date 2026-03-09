<?php
defined('BASEPATH') OR exit('No direct script access allowed');

//group dropdown list
$group_values = array();
foreach ($groups as $group) {
    $group_values[$group->group_id] = $group->group_name;
}




//supporter dropdown list
$supporter_values = array();
foreach ($supporters as $supporter) {
    $supporter_values[$supporter['user_id']] = $supporter['user_name'];
}

//status dropdown list
$status_values = array();
foreach ($group_statuses as $status) {
    $status_values[$status] = $status;
}

//My Group dropdown list
$my_groups_values = array();
foreach ($my_groups as $my_group) {
    $my_groups_values[$my_group->group_id] = $my_group->group_name;
}

//platforms dropdown list
$platform_values = array();
foreach ($platforms as $platform) {
    $platform_values[$platform['menu_value']] = $platform['menu_value'];
}

//problems dropdown list
$problem_values = array();
foreach ($problems as $problem) {
    if ($problem == 'Please Select') {
        $problem_values[''] = $problem;
    } else {
        $problem_values[$problem] = $problem;
    }
}
$customer_segment_value['Please Select']='Please Select';
foreach ($customer_segments as $customer_segment) {
			$customer_segment_value[$customer_segment['customer_segment_id']] = $customer_segment['customer_segment_name'];
		}
//default group value
$default_group_val = "";
if ((empty($_POST['group_security']))) {
    $default_group_val = $default_group;
} else {
    $default_group_val = $_POST['group_security'];
}
?>

<style>
    .custom_field_grid li {
        /*display: block;
        float: left;
        width: 50%;*/
        overflow: hidden;
        padding-right: 20px;
    }

    .tdcHeadingBottomBorder{
        background-color: transparent!important;
        border: 0px!important;
        font-size: 14px!important;
        color: #f20000!important;
        padding: 10px 0px 10px 10px!important;
        height: auto!important;
        font-weight: normal!important;
        text-indent: inherit!important;
    }

    label{
        all:unset;
    }
    hr{
        margin-top:1px;
        margin-bottom: 10px;
    }
    .section-title {
        text-align: left;
        background-color: transparent;
        box-shadow: 0 0px 0px #CCCCCC;
        color: #2176CE;
        font-size: 13px;
        margin: 10px 0;
        padding: 10px 0;
    }

</style>

<div class="control-group col-md-12">
    <div class="row">
        <div class="form-group col-md-12">
            <?php if (validation_errors()): ?>
                <strong style="color:red">* <?php echo validation_errors(); ?></strong>
            <?php endif ?>
            <?php if (!empty($error_message)): ?>
                <br>
                <strong style="color:red">* <?= $error_message ?></strong>
            <?php endif ?>
        </div>
    </div>
</div>
<input type="hidden" value="<?= $get_group_statuses_url ?>" id="ajax_get_group_statuses" name="ajax_get_group_statuses">
<input type="hidden" value="<?= $get_closing_reasons_url ?>" id="ajax_get_closing_reasons" name="ajax_get_closing_reasons">
<input type="hidden" value="<?= $get_group_supporters_url ?>" id="ajax_get_group_supporters" name="ajax_get_group_supporters">
<input type="hidden" value="<?= $ajax_problem_url ?>" id="ajax_problem_url" name="ajax_problem_url">
<input type="hidden" value="" id="pop_sla" name="pop_sla">

<?php echo form_open_multipart('tickets/create_ticket', "id='create_ticket_form'") ?>
<div class="custom_field_grid row">
    <div class="form-group col-md-12">
        <div class="col-md-12">
        <?php echo form_label('Please Select Your group if you are joined in multiple groups', 'my_group'); ?>
        </div>
        <div class="form-group col-md-6">
        <div class='col-md-4'>
            <?php echo form_label('My Group', 'my_group', "class='tdform'"); ?>
        </div>
        <div class="col-md-8">
            <?php echo form_dropdown("my_group", $my_groups_values, '' ,"class='tdformIndent formField' id='my_group' "); ?>
        </div>
        </div>
    </div>

    <div class="form-group col-md-6">
        <div class='col-md-4'>
            <?php echo form_label('Ticket Title', 'item_title', "class='tdform'"); ?>
        </div>
        <div class='col-md-8'>
            <?php echo form_input("item_title", $_POST['item_title'], "class='tdformIndent formField' required"); ?>
        </div>
    </div>
    <div class="form-group col-md-6">
        <div class='col-md-4'>
            <?php echo form_label('Creator', 'ticket_creator_name', "class='tdform'"); ?>
        </div>
        <div class='col-md-8'>
            <?php echo form_input("ticket_creator_name", $user_info->user_name, "class='tdformIndent formField' disabled") ?>
            <?php echo form_hidden("creator_security", $user_info->user_id) ?>
        </div>
    </div>
    <div class="form-group col-md-6">
        <div class='col-md-4'>
            <?php echo form_label('Supporter Group', 'group_security', "class='tdform'"); ?>
        </div>
        <div class="col-md-8">
            <?php echo form_dropdown("group_security", $group_values, $default_group_val, "onchange='get_group_statues(this, $default_group_val)' class='tdformIndent formField' id = 'group_security' ") ?>
        </div>
    </div>
    <div class="form-group col-md-6">
        <div class='col-md-4'>
            <?php echo form_label('Ticket Manager', 'user_security', "class='tdform'"); ?>
        </div>
        <div class="col-md-8">
            <?php echo form_dropdown("user_security", $supporter_values, $user_info->user_id, "class='tdformIndent formField'"); ?>
        </div>
    </div>
    <div class="form-group col-md-12" style="padding-left: 15px">
        <label class="section-title">User Info</label>
        <hr style="border-top: 1px solid #D9D9D9;"/>
    </div>
    <?php
    foreach ($custom_fields as $custom_field) {
        switch ($custom_field['custom_field_id']) {
            case '19':

                $default_platform_val = "";
                if (empty($_POST['custom_field_19'])) {
                    $default_platform_val = $default_platform;
                } else {
                    $default_platform_val = $_POST['custom_field_19'];
                }

                echo "<div class='form-group col-md-6' style='display:" . $custom_field['display'] . "'>";
                echo "<div class='col-md-4'>";
                echo form_label($custom_field['custom_field_name'], 'custom_field_19', "class='tdform'");
                echo "</div>";
                echo "<div class='col-md-8'>";
                if ($platform_id == 5) {

                    echo form_dropdown("custom_field_19", $platform_values, $default_platform_val, " class='tdformIndent formField ' id = 'custom_field_19' style='float:left;width:60%' " . $custom_field['readonly'] . " " . $custom_field['required']);
                    echo form_dropdown("userType", array('Registered' => 'Registered', 'Un-Registered' => 'Un-Registered'), ((empty($_POST['userType'])) ? 'Registered' : $_POST['userType']), "id='userType' class='tdformIndent formField' style='float:left;width:40%'");
                } else {
                    echo form_dropdown("custom_field_19", $platform_values, $default_platform_val, " class='tdformIndent formField' id = 'custom_field_19'" . $custom_field['readonly'] . " " . $custom_field['required']);
                }
                echo "</div>";
                echo "</div>";
				 break;
			case '18':
                echo "<div class='form-group col-md-6' style='display:" . $custom_field['display'] . "'>";
                echo "<div class='col-md-4'>";
                echo form_label('Problem', 'custom_field_18', "class='tdform'");
                echo "</div>";
                echo "<div class='col-md-8''>";
                echo form_dropdown("custom_field_18", $problem_values, ((empty($_POST['custom_field_18'])) ? $default_problem : $_POST['custom_field_18']), "class='tdformIndent formField' id='custom_field_18' required");
                echo "</div>";
                echo "</div>";
                break;

            case '22':

                echo "<div class='form-group col-md-6' style='display:" . $custom_field['display'] . "'>";
                echo "<div class='col-md-4'>";
                echo form_label($custom_field['custom_field_name'], 'custom_field_22', "class='tdform'");
                echo "</div>";
                echo "<div class='col-md-8'>";
                if ($platform_id == 5) {
                    echo form_input("custom_field_22", $_POST['custom_field_22'], "id='custom_field_22' onchange='reset_create_form(custom_field_22);' class='tdformIndent formField' " . $custom_field['readonly'] . " " . $custom_field['required']);
                } elseif ($platform_id == 2) {
                    echo form_input("custom_field_22", $_POST['custom_field_22'], "id='custom_field_22' onchange='reset_create_form(custom_field_22);' class='tdformIndent formField' style='float:left;width:74%' " . $custom_field['readonly'] . " " . $custom_field['required']);
                    echo "<input type='button' name='search_online' value='Search' class='tdformIndent formButton' onclick='get_customer_data();' style='float:left;width:24%;margin-top: 2px;margin-left: 2px;' />";
                    echo "<div style='display:none;float:left;width:25%' class='search_loading_image'><img src='" . base_url() . "assets/images/loading.gif'/></div>";
                } else {
                    echo form_input("custom_field_22", $_POST['custom_field_22'], "id='custom_field_22' onchange='reset_create_form(custom_field_22);' class='tdformIndent formField' style='float:left;width:53%' " . $custom_field['readonly'] . " " . $custom_field['required']);
                    echo "<input type='button' name='search_online' value='Search' class='tdformIndent formButton' onclick='get_customer_data();' style='float:left;width:21%;margin-top: 2px;margin-left: 2px;'/>";
                    echo "<input type='button' name='search_offline' value='Offline' class='tdformIndent formButton' onclick='get_customer_data_offline();' style='float:left;width:22%;margin-top: 2px;margin-left: 2px;'/>";
                    echo "<div style='display:none;float:left;width:43%' class='search_loading_image'><img src='" . base_url() . "assets/images/loading.gif'/></div>";
                }
                echo "</div>";
                echo "</div>";

                break;

            case '25':

                echo "<div class='form-group col-md-6' style='display:" . $custom_field['display'] . "'>";
                echo "<div class='col-md-4'>";
                echo form_label($custom_field['custom_field_name'], 'custom_field_25', "class='tdform'");
                echo "</div>";
                echo "<div class='col-md-8'>";
                if ($platform_id == '2') {
                    echo form_input("custom_field_25", $_POST['custom_field_25'], " id='custom_field_25' onchange='reset_create_form(custom_field_25);' class='tdformIndent formField' " . $custom_field['readonly'] . " " . $custom_field['required']);
                } elseif ($platform_id == '5') {
                    echo form_input("areacode", $_POST['areacode'], " id='areacode' class='tdformIndent formField' style='float:left;width:20%'");
                    echo form_input("custom_field_25", $_POST['custom_field_25'], " id='custom_field_25' onchange='reset_create_form(custom_field_25);' class='tdformIndent formField' style='float:left;width:80%' " . $custom_field['readonly'] . " " . $custom_field['required']);
                } else {
                    echo form_input("areacode", $_POST['areacode'], " id='areacode' class='tdformIndent formField' style='float:left;width:20%'");
                    echo form_input("custom_field_25", $_POST['custom_field_25'], " id='custom_field_25' onchange='reset_create_form(custom_field_25);' class='tdformIndent formField' style='float:left;width:33%' " . $custom_field['readonly'] . " " . $custom_field['required']);
                    echo "<input type='button' name='search_online' value='Search' class='tdformIndent formButton' onclick='get_customer_data();' style='float:left;width:21%;margin-top: 2px;margin-left: 2px;'>";
                    echo "<input type='button' name='search_offline' value='Offline' class='tdformIndent formButton' onclick='get_customer_data_offline();' style='float:left;width:22%;margin-top: 2px;margin-left: 2px;'>";
                    echo "<div style='display:none;float:left;width:43%' class='search_loading_image'><img src='" . base_url() . "assets/images/loading.gif'/></div>";
                }
                echo "</div>";
                echo "</div>";

                break;

            case '9':

                echo "<div class='form-group col-md-6' style='display:" . $custom_field['display'] . "'>";
                echo "<div class='col-md-4'>";
                echo form_label($custom_field['custom_field_name'], 'custom_field_9', "class='tdform'");
                echo "</div>";
                echo "<div class='col-md-8'>";

                if ($platform_id == '2') {
                    echo form_input("custom_field_9", $_POST['custom_field_9'], " class='tdformIndent formField' style='float:left;width:73%' " . $custom_field['readonly'] . " " . $custom_field['required']);
                    echo "<input type='button' name='search_online' value='Search' class='tdformIndent formButton' onclick='get_customer_data();' style='float:left;width:25%;margin-top: 2px;margin-left: 2px;' />";
                    echo "<div style='display:none;float:left;width:25%' class='search_loading_image'><img src='" . base_url() . "assets/images/loading.gif'/></div>";
                } else {
                    echo form_input("custom_field_9", $_POST['custom_field_9'], " id='custom_field_9' class='form-control' " . $custom_field['readonly'] . " " . $custom_field['required']);
                }
                echo "</div>";

                echo "</div>";

                break;

            case '28':

                echo "<div class='form-group col-md-6' style='display:" . $custom_field['display'] . "'>";
                echo "<div class='col-md-4'>";
                echo form_label($custom_field['custom_field_name'], 'custom_field_28', "class='tdform'");
                echo "</div>";
                echo "<div class='col-md-8'>";

                if ($platform_id == '5') {
                    echo form_input("custom_field_28", $_POST['custom_field_28'], " class='tdformIndent formField' style='float:left;width:73%' " . $custom_field['readonly'] . " " . $custom_field['required']);
                    echo "<input type='button' name='search_online' value='Search' class='tdformIndent formButton' onclick='get_customer_data();' style='float:left;width:25%;margin-top: 2px;margin-left: 2px;' />";
                    echo "<div style='display:none;float:left;width:25%' class='search_loading_image'><img src='" . base_url() . "assets/images/loading.gif'/></div>";
                } else {
                    echo form_input("custom_field_28", $_POST['custom_field_28'], " id='custom_field_28' class='tdformIndent formField' " . $custom_field['readonly'] . " " . $custom_field['required']);
                }
                echo "</div>";

                echo "</div>";

                break;

            case '45':

                echo "<div class='form-group col-md-6' style='display:" . $custom_field['display'] . "'>";
                echo "<div class='col-md-4'>";
                echo form_label($custom_field['custom_field_name'], 'custom_field_45', "class='tdform'");
                echo "</div>";
                echo "<div class='col-md-8'>";

                if ($platform_id == '5') {
                    echo form_input("custom_field_45", $_POST['custom_field_45'], " class='tdformIndent formField' style='float:left;width:73%' " . $custom_field['readonly'] . " " . $custom_field['required']);
                    echo "<input type='button' 'search_online' value='Search' class='tdformIndent formButton' onclick='get_customer_data();' style='float:left;width:25%;margin-top: 2px;margin-left: 2px;'/>";
                    echo "<div style='display:none;float:left;width:25%' class='search_loading_image'><img src='" . base_url() . "assets/images/loading.gif'/></div>";
                } else {
                    echo form_input("custom_field_45", $_POST['custom_field_45'], " id='custom_field_45' class='tdformIndent formField' " . $custom_field['readonly'] . " " . $custom_field['required']);
                }
                echo "</div>";

                echo "</div>";

                break;

            case '3':

                echo "<div class='form-group col-md-6' style='display:" . $custom_field['display'] . "'>";
                echo "<div class='col-md-4'>";
                echo form_label($custom_field['custom_field_name'], 'custom_field_3', "class='tdform'");
                echo "</div>";
                echo "<div class='col-md-8'>";
                echo form_dropdown("custom_field_3", $status_values, $_POST['custom_field_3'], "class='tdformIndent formField' " . $custom_field['readonly'] . " " . $custom_field['required']);
                echo "</div>";
                echo "</div>";

                break;

            case '64':

                echo "<div class='form-group col-md-6' style='display:" . $custom_field['display'] . "'>";
                echo "<div class='col-md-4'>";
                echo form_label($custom_field['custom_field_name'], 'custom_field_64', "class='tdform'");
                echo "</div>";
                echo "<div class='col-md-8'>";
                if (in_array(40, $user_groups)) {
                    echo form_input("custom_field_64", $_POST['custom_field_64'], " class='tdformIndent formField datetimepicker' " . $custom_field['readonly'] . " " . $custom_field['required']);
                } else {
                    echo form_input("custom_field_64", $_POST['custom_field_64'], " class='tdformIndent formField datetimepicker' disabled " . $custom_field['required']);
                }
                echo "</div>";
                echo "</div>";

                break;

            case '35':

                echo "<div class='form-group col-md-6' style='display:" . $custom_field['display'] . "'>";
                echo "<div class='col-md-4'>";
                echo form_label($custom_field['custom_field_name'], 'custom_field_35', "class='tdform'");
                echo "</div>";
                echo "<div class='col-md-8'>";
//CR#25908
                echo form_input("custom_field_35", $_POST['custom_field_35'], " class='tdformIndent formField datetimepicker' " . $custom_field['readonly'] . " " . $custom_field['required']);
                echo "</div>";
                echo "</div>";

                break;

            case '52':

                echo "<div class='form-group col-md-6' style='display:" . $custom_field['display'] . "'>";
                echo "<div class='col-md-4'>";
                echo form_label($custom_field['custom_field_name'], 'custom_field_52', "class='tdform'");
                echo "</div>";
                echo "<div class='col-md-8'>";
                $input = array('columns' => '*', 'condition' => array('custom_field_id' => '52'));
                $custom_field_values = $this->custom_fields->get_custom_field_values($input);
                $custom_field_menu_values = array();

                foreach ($custom_field_values as $value) {
                    $key = "";
                    if ($value['menu_value'] == 'Yes') {
                        $key = '1';
                    } elseif ($value['menu_value'] == 'No') {
                        $key = '0';
                    }
                    $custom_field_menu_values[$key] = $value['menu_value'];
                }
                echo form_dropdown("custom_field_52", $custom_field_menu_values, ((empty($_POST['custom_field_52'])) ? $custom_field['default_value'] : $_POST['custom_field_52']), "class='tdformIndent formField' " . $custom_field['readonly'] . " " . $custom_field['required']);
                echo "</div>";
                echo "</div>";

                break;

            case '47':

                echo "<div class='form-group col-md-6' style='display:" . $custom_field['display'] . "'>";
                echo "<div class='col-md-4'>";
                echo form_label($custom_field['custom_field_name'], 'custom_field_47', "class='tdform'");
                echo "</div>";
                echo "<div class='col-md-8'>";
                $input = array('columns' => '*', 'condition' => array('custom_field_id' => '47'));
                $custom_field_values = $this->custom_fields->get_custom_field_values($input);
                $custom_field_menu_values = array();
                foreach ($custom_field_values as $value) {
                    $key = "";
                    if ($value['menu_value'] == 'Yes') {
                        $key = '1';
                    } elseif ($value['menu_value'] == 'No') {
                        $key = '0';
                    }
                    $custom_field_menu_values[$key] = $value['menu_value'];
                }
                echo form_dropdown("custom_field_47", $custom_field_menu_values, ((empty($_POST['custom_field_47'])) ? $custom_field['default_value'] : $_POST['custom_field_47']), "class='tdformIndent formField' " . $custom_field['readonly'] . " " . $custom_field['required']);
                echo "</div>";
                echo "</div>";

                break;
                
            case '68': // edited by tareq

                echo "<div class='form-group col-md-6' style='display:" . $custom_field['display'] . "'>";
                echo "<div class='col-md-4'>";
                echo form_label($custom_field['custom_field_name'], 'custom_field_68', "class='tdform'");
                echo "</div>";
                echo "<div class='col-md-8'>";
                $input = array('columns' => '*', 'condition' => array('custom_field_id' => '68'));
                $custom_field_values = $this->custom_fields->get_custom_field_values($input);
                $custom_field_menu_values = array();
                foreach ($custom_field_values as $value) {
                    $key = "";
                    if ($value['menu_value'] == 'BES') {
                        $key = 'BES';
                    } elseif ($value['menu_value'] == 'SIMBA') {
                        $key = 'SIMBA';
                    }
                    $custom_field_menu_values[$key] = $value['menu_value'];
                }
                echo form_dropdown("custom_field_68", $custom_field_menu_values, ((empty($_POST['custom_field_68'])) ? $custom_field['default_value'] : $_POST['custom_field_68']), "class='tdformIndent formField' " . $custom_field['readonly'] . " " . $custom_field['required']);
                echo "</div>";
                echo "</div>";

                break;
                
            case '42':

                    echo "<div class='form-group col-md-6' style='display:" . $custom_field['display'] . "'>";
                    echo "<div class='col-md-4'>";
                    echo form_label($custom_field['custom_field_name']."<br/><span style='color:red'>* Max char (2000).</span>", 'custom_field_42', "class='tdform'");
                    echo "</div>";
                    echo "<div class='col-md-8'>";
                    echo form_textarea('custom_field_42', ((empty($_POST['custom_field_42'])) ? $custom_field['default_value'] : $_POST['custom_field_42']), " class='tdformIndent formField' dir='auto' style = 'resize: none;' maxlength='2000' " . $custom_field['readonly'] . " " . $custom_field['required']);
                    echo "</div>";
                    echo "</div>";

                break;
		case '66':

                    echo "<div class='form-group col-md-6' style='display:" . $custom_field['display'] . "'>";
                    echo "<div class='col-md-4'>";
                    echo form_label($custom_field['custom_field_name'], 'custom_field_66', "class='tdform'");
                    echo "</div>";
                    echo "<div class='col-md-8'>";
					$input = array('columns' => 'menu_value', 'condition' => array('custom_field_id' => '66'));
                    $noc_category_values = $this->custom_fields->get_custom_field_values($input);
					$noc_category_value = array();
					$noc_category_value[''] = 'Please Select';
						foreach ($noc_category_values as $noc_value) {
						    $noc_category_value[$noc_value['menu_value']] = $noc_value['menu_value'];
						}
						
                    if($default_group == 4 && in_array(4, $user_groups))
                    {
                        echo form_dropdown("custom_field_66", $noc_category_value, $_POST['custom_field_66'], "class='tdformIndent formField' " . $custom_field['required']);
                    }else{
                        echo form_dropdown("custom_field_66", $noc_category_value, $_POST['custom_field_66'], "class='tdformIndent formField' " . $custom_field['readonly'] . " " . $custom_field['required'] . " disabled");
                    }
                    echo "</div>";
                    echo "</div>";

                break;
                
              case '69': 
                        if( ($ticket_data['custom_field_19'] == 'VDSL' OR $ticket_data['custom_field_19'] == 'FTTH')  && $ticket_data['custom_field_68'] ==  'BES' &&  $ticket_data['custom_field_77'] == 'IPTV' ){
                            echo "<div class='form-group col-md-6' style='display:" . $custom_field['display'] . "'>";
                            echo "<div class='col-md-4'>";
                            echo form_label($custom_field['custom_field_name'], 'custom_field_69', "class='tdform'");
                            echo "</div>";
                            echo "<div class='col-md-8'>";
                            $scheduled_date = "";
                            echo form_input("custom_field_69", $ticket_data['custom_field_69'] , "id='custom_field_69' class='tdformIndent formField '  " . $custom_field['readonly']. " readonly");
                            echo "</div>";
                            echo "</div>";
                        }
                    break;
                case '70':
                if( ($ticket_data['custom_field_19'] == 'VDSL' OR $ticket_data['custom_field_19'] == 'FTTH')  && $ticket_data['custom_field_68'] ==  'BES' &&  $ticket_data['custom_field_77'] == 'IPTV' ){    
                    echo "<div class='form-group col-md-6' style='display:" . $custom_field['display'] . "'>";
                    echo "<div class='col-md-4'>";
                    echo form_label($custom_field['custom_field_name'], 'custom_field_70', "class='tdform'");
                    echo "</div>";
                    echo "<div class='col-md-8'>";
                    $scheduled_date = "";
                    echo form_input("custom_field_70", $ticket_data['custom_field_70'] , "id='custom_field_70' class='tdformIndent formField '  ". $custom_field['readonly']. " readonly" );
                    echo "</div>";
                    echo "</div>";
                }    
                    break;
                case '71':
                    if(($ticket_data['custom_field_19'] == 'VDSL' OR $ticket_data['custom_field_19'] == 'FTTH') && $ticket_data['custom_field_68'] ==  'BES' &&  $ticket_data['custom_field_77'] == 'IPTV' ){
                    echo "<div class='form-group col-md-6' style='display:" . $custom_field['display'] . "'>";
                    echo "<div class='col-md-4'>";
                    echo form_label($custom_field['custom_field_name'], 'custom_field_71', "class='tdform'");
                    echo "</div>";
                    echo "<div class='col-md-8'>";
                    $scheduled_date = "";
                    echo form_input("custom_field_71", $ticket_data['custom_field_71'] , "id='custom_field_71' class='tdformIndent formField '  " . $custom_field['readonly']. " readonly");
                    echo "</div>";
                    echo "</div>";
                    }
                    break;
                case '72':
                     if(($ticket_data['custom_field_19'] == 'VDSL' OR $ticket_data['custom_field_19'] == 'FTTH') && $ticket_data['custom_field_68'] ==  'BES' &&  $ticket_data['custom_field_77'] == 'IPTV' ){
                    echo "<div class='form-group col-md-6' style='display:" . $custom_field['display'] . "'>";
                    echo "<div class='col-md-4'>";
                    echo form_label($custom_field['custom_field_name'], 'custom_field_72', "class='tdform'");
                    echo "</div>";
                    echo "<div class='col-md-8'>";
                    $scheduled_date = "";
                    echo form_input("custom_field_72", $ticket_data['custom_field_72'] , "id='custom_field_72' class='tdformIndent formField '  " . $custom_field['readonly']. " readonly");
                    echo "</div>";
                    echo "</div>";
                     }
                    break;
                case '73':
                    if(  $ticket_data['custom_field_19'] == 'FTTH' && $ticket_data['custom_field_68'] ==  'BES' &&  $ticket_data['custom_field_77'] == 'IPTV' ){
                         echo "<div class='form-group col-md-6' style='display:" . $custom_field['display'] . "'>";
                         echo "<div class='col-md-4'>";
                         echo form_label($custom_field['custom_field_name'], 'custom_field_73', "class='tdform'");
                         echo "</div>";
                         echo "<div class='col-md-8'>";
                         $scheduled_date = "";
                         echo form_input("custom_field_73", $ticket_data['custom_field_73'] , "id='custom_field_73' class='tdformIndent formField '  ". $custom_field['readonly']. " readonly" );
                         echo "</div>";
                         echo "</div>";
                    }
                    break;
                case '74':
                    if(   $ticket_data['custom_field_19'] == 'FTTH' && $ticket_data['custom_field_68'] ==  'BES' &&  $ticket_data['custom_field_77'] == 'IPTV' ){
                    echo "<div class='form-group col-md-6' style='display:" . $custom_field['display'] . "'>";
                    echo "<div class='col-md-4'>";
                    echo form_label($custom_field['custom_field_name'], 'custom_field_74', "class='tdform'");
                    echo "</div>";
                    echo "<div class='col-md-8'>";
                    $scheduled_date = "";
                    echo form_input("custom_field_74", $ticket_data['custom_field_74'] , "id='custom_field_74' class='tdformIndent formField '  " . $custom_field['readonly']. " readonly");
                    echo "</div>";
                    echo "</div>";
                    }
                    break;
                case '75':
                     if($ticket_data['custom_field_19'] == 'FTTH' && $ticket_data['custom_field_68'] ==  'BES' &&  $ticket_data['custom_field_77'] == 'IPTV' ){
                    echo "<div class='form-group col-md-6' style='display:" . $custom_field['display'] . "'>";
                    echo "<div class='col-md-4'>";
                    echo form_label($custom_field['custom_field_name'], 'custom_field_75', "class='tdform'");
                    echo "</div>";
                    echo "<div class='col-md-8'>";
                    $scheduled_date = "";
                    echo form_input("custom_field_75", $ticket_data['custom_field_75'] , "id='custom_field_75' class='tdformIndent formField '  " . $custom_field['readonly']. " readonly");
                    echo "</div>";
                    echo "</div>";
                     }
                    break;
                case '76':
                     if($ticket_data['custom_field_19'] == 'FTTH' && $ticket_data['custom_field_68'] ==  'BES' &&  $ticket_data['custom_field_77'] == 'IPTV' ){
                    echo "<div class='form-group col-md-6' style='display:" . $custom_field['display'] . "'>";
                    echo "<div class='col-md-4'>";
                    echo form_label($custom_field['custom_field_name'], 'custom_field_76', "class='tdform'");
                    echo "</div>";
                    echo "<div class='col-md-8'>";
                    $scheduled_date = "";
                    echo form_input("custom_field_76", $ticket_data['custom_field_76'] , "id='custom_field_76' class='tdformIndent formField '  " . $custom_field['readonly']. " readonly");
                    echo "</div>";
                    echo "</div>";
                     }
                    break;
                     case '78':
                     if($ticket_data['custom_field_19'] == 'FTTH' && $ticket_data['custom_field_68'] ==  'BES' &&  $ticket_data['custom_field_77'] == 'IPTV' ){
                    echo "<div class='form-group col-md-6' style='display:" . $custom_field['display'] . "'>";
                    echo "<div class='col-md-4'>";
                    echo form_label($custom_field['custom_field_name'], 'custom_field_78', "class='tdform'");
                    echo "</div>";
                    echo "<div class='col-md-8'>";
                    $scheduled_date = "";
                    echo form_input("custom_field_78", $ticket_data['custom_field_78'] , "id='custom_field_78' class='tdformIndent formField '  " . $custom_field['readonly']. " readonly");
                    echo "</div>";
                    echo "</div>";
                     }
                    break;
                     case '79':
                     if($ticket_data['custom_field_19'] == 'FTTH' && $ticket_data['custom_field_68'] ==  'BES' &&  $ticket_data['custom_field_77'] == 'IPTV' ){
                    echo "<div class='form-group col-md-6' style='display:" . $custom_field['display'] . "'>";
                    echo "<div class='col-md-4'>";
                    echo form_label($custom_field['custom_field_name'], 'custom_field_79', "class='tdform'");
                    echo "</div>";
                    echo "<div class='col-md-8'>";
                    $scheduled_date = "";
                    echo form_input("custom_field_79", $ticket_data['custom_field_79'] , "id='custom_field_79' class='tdformIndent formField '  " . $custom_field['readonly']. " readonly");
                    echo "</div>";
                    echo "</div>";
                     }
                    break;
                 case '77':
                    if(($ticket_data['custom_field_19'] == 'VDSL' OR $ticket_data['custom_field_19']  == 'FTTH') && $ticket_data['custom_field_68'] ==  'BES' ){
                        echo "<div class='form-group col-md-6' style='display:" . $custom_field['display'] . "'>";
                        echo "<div class='col-md-4'>";
                        echo form_label($custom_field['custom_field_name'], 'custom_field_77', "class='tdform'");
                        echo "</div>";
                        echo "<div class='col-md-8'>";
                        echo form_input("custom_field_77", $ticket_data['custom_field_77'], " class='tdformIndent formField' style='float:left;width:69%' " . $custom_field['required'] . " readonly");
                       if( ($ticket_data['custom_field_19'] == 'VDSL' OR $ticket_data['custom_field_19']  == 'FTTH') && $ticket_data['custom_field_68'] ==  'BES' && $ticket_data['custom_field_77'] == "IPTV" ){
                        $data = array(
                                'name'          => 'get_iptv_data',
                                'value'         => 'get IPTV Data',
                                'type'         => 'button',
                                'id'       => 'get_iptv_data',
                                'style' => 'float:left;width:29%;margin-top: 2px;margin-left: 2px;'
                            );
                        echo form_input($data);
                       }
                        echo "</div>";
                        echo "</div>";
                      }
                break;
                
				case '81':  
                    echo "<div class='form-group col-md-6' style='display:" . $custom_field['display'] . "'>";  
                    echo "<div class='col-md-4'>";  
                    echo form_label($custom_field['custom_field_name'], 'follow_up_time', "class='tdform'");    
                    echo "</div>";  
                    echo "<div class='col-md-8'>";  
                    if(!empty($ticket_data['follow_up_time']) && is_numeric($ticket_data['follow_up_time'])){   
                          // $follow_up_time = date('Y/m/d g:i a', $ticket_data['follow_up_time']); 
                         $follow_up_time = date('Y/m/d g:i:s a', $ticket_data['follow_up_time']);   
                       }    
                       /******* check ediatble follow up for certain groups****fayrouz-21-10-2020*****/ 
                       $valid_groups=array(33,31,49,407,48,442,437,34,430,411,428,441,431,412,51);  
                       if( in_array($ticket_data['group_security'],$valid_groups))  
                       {    
                         echo form_input("follow_up_time", $follow_up_time, " class='tdformIndent formField datetimepicker'");  
                       }    
                       else {   
                         // code... 
                         echo form_input("follow_up_time", $follow_up_time, " class='tdformIndent formField datetimepicker' disabled ");    
                       }    
                    echo "</div>";  
                    echo "</div>";  
                    break;  
        case '82':  
                    echo "<div class='form-group col-md-6' style='display:" . $custom_field['display'] . "'>";  
                    echo "<div class='col-md-4'>";  
                    echo form_label($custom_field['custom_field_name'], 'om_order_id', "class='tdform'");   
                    echo "</div>";  
                    echo "<div class='col-md-8'>";  
                    echo form_input("om_order_id", $ticket_data['om_order_id'], " class='tdformIndent formField ' disabled ");  
                    echo "</div>";  
                    echo "</div>";  
                    break;  
        case '83':  
                    echo "<div class='form-group col-md-6' style='display:" . $custom_field['display'] . "'>";  
                    echo "<div class='col-md-4'>";  
                    echo form_label($custom_field['custom_field_name'], 'om_order_category', "class='tdform'"); 
                    echo "</div>";  
                    echo "<div class='col-md-8'>";  
                    echo form_input("om_order_category", $ticket_data['om_order_category'], " class='tdformIndent formField ' disabled ");  
                    echo "</div>";  
                    echo "</div>";  
                    break;
		case '84':  
                    echo "<div class='form-group col-md-6' style='display:" . $custom_field['display'] . "'>";  
                    echo "<div class='col-md-4'>";  
                    echo form_label($custom_field['custom_field_name'], 'customer_segment', "class='tdform'"); 
                    echo "</div>";  
                    echo "<div class='col-md-8'>";  
                    echo form_dropdown("customer_segment", $customer_segment_value, $ticket_data['customer_segment'], "class='tdformIndent formField'  disabled");  
                    echo "</div>";  
                    echo "</div>";  
                    break;	
		case '85':  
                    echo "<div class='form-group col-md-6' style='display:" . $custom_field['display'] . "'>";  
                    echo "<div class='col-md-4'>";  
                    echo form_label($custom_field['custom_field_name'], 'ClosedByTeamLead', "class='tdform'"); 
                    echo "</div>";  
                    echo "<div class='col-md-8'>";  
                    			if($ticket_data['ClosedByTeamLead'] == 1){
                                  $ticket_data['ClosedByTeamLead'] = "Yes";
                                }elseif($ticket_data['ClosedByTeamLead'] == 2){
                                  $ticket_data['ClosedByTeamLead'] = "No";
                                }
                    echo form_input("ClosedByTeamLead", $ticket_data['ClosedByTeamLead'], " class='tdformIndent formField ' disabled ");  
                    echo "</div>";  
                    echo "</div>";  
                    break;	
            default:

                $form_type = "form_" . $custom_field['type'];

                if ($custom_field['type'] == 'dropdown') {
                    echo "<div class='form-group col-md-6' style='display:" . $custom_field['display'] . "'>";
                    echo "<div class='col-md-4'>";
                    echo form_label($custom_field['custom_field_name'], 'custom_field_' . $custom_field['custom_field_id'], "class='tdform'");
                    echo "</div>";
                    $input = array('columns' => '*', 'condition' => array('custom_field_id' => $custom_field['custom_field_id']));
                    $custom_field_values = $this->custom_fields->get_custom_field_values($input);
                    $custom_field_menu_values = array();
                    foreach ($custom_field_values as $value) {
                        //group restriction
                        if ($custom_field['custom_field_id'] == 20 && $default_group_val !== '33') {
                            if ($value['menu_value'] == 'CCsupporters' OR $value['menu_value'] == 'Csupport' OR $value['menu_value'] == 'Reseller Support' OR $value['menu_value'] == 'Support' OR $value['menu_value'] == 'Bus-Vip') {
                                continue;
                            } else {
                                $custom_field_menu_values[$value['menu_value']] = $value['menu_value'];
                            }
                        } elseif (strtolower($value['menu_value']) == 'please select') {
                            $custom_field_menu_values[''] = $value['menu_value'];
                            if (strtolower($custom_field['default_value']) == 'please select') {
                                $custom_field['default_value'] = '';
                            }
                        } else {
                            $custom_field_menu_values[$value['menu_value']] = $value['menu_value'];
                        }
                    }
                    //group restriction
                    if ($custom_field['custom_field_id'] == 5 && $default_group_val == '33') {
                        $custom_field['default_value'] = 'Yes';
                    }

                    echo "<div class='col-md-8'>";
                    //group restriction
                    if ($custom_field['custom_field_id'] == 10) {
                        if ($default_group_val == 31 OR $default_group_val == 49 OR $default_group_val == 2 OR $default_group_val == 421 OR $default_group_val == 404 OR $default_group_val == 403 OR $default_group_val == 405 OR $default_group_val == 401) {
                            echo $form_type('custom_field_' . $custom_field['custom_field_id'], $custom_field_menu_values, ((empty($_POST['custom_field_' . $custom_field['custom_field_id']])) ? $custom_field['default_value'] : $_POST['custom_field_' . $custom_field['custom_field_id']]), "class='tdformIndent formField' " . $custom_field['required']);
                        } else {
                            echo $form_type('custom_field_' . $custom_field['custom_field_id'], $custom_field_menu_values, ((empty($_POST['custom_field_' . $custom_field['custom_field_id']])) ? $custom_field['default_value'] : $_POST['custom_field_' . $custom_field['custom_field_id']]), "class='tdformIndent formField' disabled" . $custom_field['required']);
                        }
                    } else {
                        echo $form_type('custom_field_' . $custom_field['custom_field_id'], $custom_field_menu_values, ((empty($_POST['custom_field_' . $custom_field['custom_field_id']])) ? $custom_field['default_value'] : $_POST['custom_field_' . $custom_field['custom_field_id']]), "class='tdformIndent formField' " . $custom_field['readonly'] . " " . $custom_field['required']);
                    }
                    echo "</div>";
                    echo "</div>";
                } elseif ($custom_field['type'] == 'checkbox') {
                    echo "<div class='form-group col-md-6' style='display:" . $custom_field['display'] . "'>";
                    echo "<div class='col-md-4'>";
                    echo form_label($custom_field['custom_field_name'], 'custom_field_' . $custom_field['custom_field_id'], "class='tdform'");
                    echo "</div>";
                    echo "<div class='col-md-8'>";
                    echo $form_type('custom_field_' . $custom_field['custom_field_id'], 1, $_POST['custom_field_' . $custom_field['custom_field_id']], $custom_field['required']);
                    echo "</div>";
                    echo "</div>";
                } elseif ($custom_field['type'] == 'hidden') {
                    echo $form_type('custom_field_' . $custom_field['custom_field_id'], ((empty($_POST['custom_field_' . $custom_field['custom_field_id']])) ? $custom_field['default_value'] : $_POST['custom_field_' . $custom_field['custom_field_id']]));
                } elseif ($custom_field['type'] == 'textarea') {
                    echo "<div class='form-group col-md-6' style='display:" . $custom_field['display'] . "'>";
                    echo "<div class='col-md-4'>";
                    echo form_label($custom_field['custom_field_name'], 'custom_field_' . $custom_field['custom_field_id'], "class='tdform'");
                    echo "</div>";
                    echo "<div class='col-md-8'>";
                    echo $form_type('custom_field_' . $custom_field['custom_field_id'], ((empty($_POST['custom_field_' . $custom_field['custom_field_id']])) ? $custom_field['default_value'] : $_POST['custom_field_' . $custom_field['custom_field_id']]), " class='tdformIndent formField' dir='auto' style = 'resize: none;'" . $custom_field['readonly'] . " " . $custom_field['required']);
                    echo "</div>";
                    echo "</div>";
                } else {
                    echo "<div class='form-group col-md-6' style='display:" . $custom_field['display'] . "'>";
                    echo "<div class='col-md-4'>";
                    echo form_label($custom_field['custom_field_name'], 'custom_field_' . $custom_field['custom_field_id'], "class='tdform'");
                    echo "</div>";
                    echo "<div class='col-md-8'>";
                    echo $form_type('custom_field_' . $custom_field['custom_field_id'], ((empty($_POST['custom_field_' . $custom_field['custom_field_id']])) ? $custom_field['default_value'] : $_POST['custom_field_' . $custom_field['custom_field_id']]), " class='tdformIndent formField' dir='auto' " . $custom_field['readonly'] . " " . $custom_field['required']);
                    echo "</div>";
                    echo "</div>";
                }
                break;
        }
    }
    ?>
    <div style="clear: both"></div>
    <div class='form-group col-md-6'>
        <div class='col-md-4 tdcHeadingBottomBorder'>
            <?php echo form_label('Upload Attachment', 'attachment', "class='tdform'"); ?>
        </div>
        <div style="clear: both"></div>
        <div class='col-md-8'>
            <?php echo form_upload("users_file", "", " style='width:100%' "); ?>
        </div>
    </div>
</div>

<div style="clear: both; text-align: left">
    <?php // echo "<input type='submit' name'add_ticket' value ='Add' class='' style='width: 7%' />"; ?>
    <?php echo form_submit('add_ticket', 'Add', "class='tdformIndent formButton' style='width: 7%'"); ?>
</div>
<?php form_close(); ?>
