<?php

defined('BASEPATH') OR exit('No direct script access allowed');




 
if ($ticket_data['custom_field_3'] == 'Closed') {
    $readonlyField = "readonly";
    $disabledField = "disabled";
}
//group dropdown list



if(isset($restricted_groups)  && $restricted_groups == "YES" ){ 
    $readonlyField = "readonly";    
     $disabledField = "disabled"; 
     
     $problems=array($ticket_data['custom_field_18']);
     $group_statuses=array($ticket_data['custom_field_3']);
     $groups=$current_group;
    // $close_codes=$ticket_close_code_data;

}

$group_values = array();
foreach ($groups as $group) {
   
    $group_values[$group->group_id] = $group->group_name;
}

//supporter dropdown list
$supporter_values = array();
foreach ($supporters as $supporter) {
    $supporter_values[$supporter['user_id']] = $supporter['user_name'];
}
$status_values = array();
if ($ticket_data['group_security'] == 20 && $ticket_data['custom_field_3'] == "Pending FCC") {
    $status_values["Pending FCC"] = "Pending FCC";
}
//status dropdown list
else {

    foreach ($group_statuses as $status) {
        $status_values[$status] = $status;
    }
}


//My Group dropdown list
$my_groups_values = array();
foreach ($my_groups as $my_group) {
    $my_groups_values[$my_group->group_id] = $my_group->group_name;
}
//platforms dropdown list
//$platform_values = array();
//foreach ($platforms as $platform)
//{
//    $platform_values[$platform['menu_value']] = $platform['menu_value'];
//}
//problems dropdown list
$problem_values = array();
foreach ($problems as $problem) {
    if ($problem == 'Please Select') {
//        $problem_values[''] = $problem;
        continue;
    } else {
        $problem_values[$problem] = $problem;
    }
}
$customer_segment_value[''] = 'Please Select';
foreach ($customer_segments as $customer_segment) {
    $customer_segment_value[$customer_segment['customer_segment_id']] = $customer_segment['customer_segment_name'];
}
//default group value

$default_group_val = $ticket_data['group_security'];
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

<input type="hidden" value="<?= $get_group_statuses_url ?>" id="ajax_get_group_statuses" name="ajax_get_group_statuses">
<input type="hidden" value="<?= $get_closing_reasons_url ?>" id="ajax_get_closing_reasons" name="ajax_get_closing_reasons">
<input type="hidden" value="<?= $get_ftth_sub_status_url ?>" id="ajax_get_ftth_sub_status_url" name="ajax_get_ftth_sub_status_url">
<input type="hidden" value="<?= $get_group_supporters_url ?>" id="ajax_get_group_supporters" name="ajax_get_group_supporters">
<input type="hidden" value="<?= $ajax_problem_url ?>" id="ajax_problem_url" name="ajax_problem_url">
<input type="hidden" value="<?= $default_group_val ?>" id="old_supporter_group_id" name="old_supporter_group_id">
<input type="hidden" value="<?= $pop_sla ?>" id="pop_sla" name="pop_sla">
<input type="hidden" value="<?= implode(',', $user_groups) ?>" id="user_groups" name="user_groups">

<div class="control-group col-md-12">

    <div style="clear: both; text-align: left">
        <div class="row">
            <div class="form-group col-md-6">
                <div class='col-md-8'>
                    <label>Ticket Open &nbsp;&nbsp;&nbsp;</label><?= date("F j, Y, h:i:s", $ticket_data['create_date']); ?>
                    <br>
                    <label>Last Update &nbsp;&nbsp;&nbsp;</label><?= date("F j, Y, h:i:s", $ticket_data['core_log_updated']); ?>
                </div>
                <div class='col-md-4'>

                </div>
            </div>
            <div class="form-group col-md-6">
            </div>
        </div>
    </div>
    <div style="clear: both" >
        <label class="section-title">Supporter Info</label>
        <hr style="border-top: 1px solid #D9D9D9;"/>
    </div>
    <script src="../../../../assets/tickets/js/edit_ticket.js" type="text/javascript"></script>
<?php echo form_open_multipart('tickets/update_ticket', "id='edit_ticket_form'") ?>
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
<?php echo form_dropdown("my_group", $my_groups_values, $default_group_val, "class='tdformIndent formField' id='my_group' "); ?>
                </div>
            </div>
        </div>
        <div class="form-group col-md-6">
            <div class='col-md-4'>
<?php echo form_label('Ticket Title', 'item_title', "class='tdform'"); ?>
            </div>
            <div class='col-md-8'>
<?php echo form_input("item_title", $ticket_data['item_title'], "class='tdformIndent formField' required $readonlyField"); ?>
            </div>
        </div>
        <div class="form-group col-md-6">
            <div class='col-md-4'>
<?php echo form_label('Creator', 'ticket_creator_name', "class='tdform'"); ?>
            </div>
            <div class='col-md-8'>
<?php echo form_input("ticket_creator_name", $ticket_creator_user_info->user_name, "tdformIndent formField' disabled") ?>
                <?php echo form_hidden("creator_security", $ticket_creator_user_info->user_id) ?>
            </div>
        </div>
        <div class="form-group col-md-6">
            <div class='col-md-4'>
<?php echo form_label('Supporter Group', 'group_security', "class='tdform'"); ?>
            </div>
            <div class="col-md-8">
                <?php echo form_dropdown("group_security", $group_values, $default_group_val, "onchange='get_group_statues(this, $default_group_val)' class='tdformIndent formField' id ='group_security' $disabledField") ?>
            </div>
        </div>
        <div class="form-group col-md-6">
            <div class='col-md-4'>
<?php echo form_label('Ticket Manager', 'user_security', "class='tdform'"); ?>
            </div>
            <div class="col-md-8">
<?php echo form_dropdown("user_security", $supporter_values, $ticket_manager_user_info->user_id, "class='tdformIndent formField' $disabledField"); ?>
            </div>
        </div>
        <div class="form-group col-md-12" style="padding-left: 15px">
            <label class="section-title">Attachments</label>
            <hr style="border-top: 1px solid #D9D9D9;"/>
<?php if ($ticket_data['custom_field_3'] != 'Closed') { ?>
                <a class="link" href="<?= base_url("index.php/tickets/attach_file/attach?ticket_id=" . $ticket_data['item_id']) ?>" target="_parent">Manage Attachments</a>
            <?php } ?>
            <?php
            if (!empty($attached_files_files) || !empty($old_attached_files_files)) :
                echo "<br/>Download :";
                foreach ($attached_files_files as $file):
                    $filename = htmlspecialchars($file->filename, ENT_QUOTES, 'UTF-8');
                    $file_name = substr($filename, strpos($filename, ',,') + 2);
                    ?>
                    <br/><a download href='<?= $filename ?>'><?= $file_name; ?></a>
                    <?php
                endforeach;
                foreach ($old_attached_files_files as $file_old):
                    $filename = htmlspecialchars($file_old->file_name, ENT_QUOTES, 'UTF-8');
                    $file_name = $file_old->file_name;
                    if(strpos( $file_old->file_name, '_' ) !== false )
                    {
                      $file_name = explode('_', $file_old->file_name);
                      $file_name = $file_name[1];
                    }
                    // $file_name = substr($filename, strpos($filename, ',,') + 2);
                    //for TTS type
                    $path = "writeable/itemAttachments/newattach";
                    if($file_old->type == 'SSP')
                    {
                      $path = "writeable/itemAttachments/sspattach/";
                    }
                    ?>
                    <br/><a download href='<?= $this->config->item('tts_url') . $path . $filename ?>'><?= $file_name ?></a>
                    <?php
                endforeach;
            else:
                echo "<br/>Download : NO Attachment Found";
            endif;
            ?>

        </div>
        <div class="form-group col-md-12" style="padding-left: 15px">
            <label class="section-title">Ticket Info</label>
            <hr style="border-top: 1px solid #D9D9D9;"/>
        </div>
<?php
foreach ($custom_fields as $custom_field) {
    switch ($custom_field['custom_field_id']) {
        case '19':

            echo "<div class='form-group col-md-6' style='display:" . $custom_field['display'] . "'>";
            echo "<div class='col-md-4'>";
            echo form_label($custom_field['custom_field_name'], 'custom_field_19', "class='tdform'");
            echo "</div>";
            echo "<div class='col-md-8''>";
            echo form_dropdown("custom_field_19", array($ticket_data['custom_field_19'] => $ticket_data['custom_field_19']), $ticket_data['custom_field_19'], " class='tdformIndent formField' id = 'custom_field_19' disabled " . $custom_field['required']);
            echo "</div>";
            echo "</div>";


            



            break;

            case '300':
                
                if($ticket_data['custom_field_19']== 'FTTH'||$ticket_data['custom_field_19']== 'VDSL'||$ticket_data['custom_field_19']== 'ADSL'){

                    echo "<div class='form-group col-md-6' style='display: readonly'>";
                    echo "<div class='col-md-4'>";
                    echo form_label($custom_field['custom_field_name'], 'msan_hostname', "class='tdform'");

                    echo "</div>";
                    echo "<div class='col-md-8'>";
                    echo form_input("msan_hostname", $ticket_data['msan_hostname'], " id='msan_hostname' class='form-control' readonly" );
                    echo "</div>";
                    echo "</div>";
                    
                
                
               }


                break;

                case '305':
                
                    if($ticket_data['custom_field_19']== 'FTTH'||$ticket_data['custom_field_19']== 'VDSL'||$ticket_data['custom_field_19']== 'ADSL'){
    
                     
                        echo "<div class='form-group col-md-6' style='display: readonly'>";
                        echo "<div class='col-md-4'>";
                        echo form_label($custom_field['custom_field_name'], 'msan_tedata_ip', "class='tdform'");
                        echo "</div>";
                        echo "<div class='col-md-8'>";
                        echo form_input("msan_tedata_ip", $ticket_data['msan_tedata_ip'], " id='msan_tedata_ip' class='form-control' readonly" );
                        echo "</div>";
                        echo "</div>";
                    
                    
                   }
    
    
                    break;
        case '18':
            echo "<div class='form-group col-md-6' style='display:" . $custom_field['display'] . "'>";
            echo "<div class='col-md-4'>";
            echo form_label('Problem', 'custom_field_18', "class='tdform'");
            echo "</div>";
            echo "<div class='col-md-8''>";
            if (!in_array(20, $user_groups) && $ticket_data['group_security'] == 20 && $ticket_data['custom_field_3'] != 'Closed') {
                echo form_dropdown("custom_field_18", $problem_values, $ticket_data['custom_field_18'], "class='tdformIndent formField' id ='custom_field_18' required disabled");
            } else {
                echo form_dropdown("custom_field_18", $problem_values, $ticket_data['custom_field_18'], "class='tdformIndent formField' id ='custom_field_18' required $disabledField");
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
                echo form_input("custom_field_25", $ticket_data['custom_field_25'], " id='custom_field_25' class='tdformIndent formField' readonly" . $custom_field['required']);
            } else {
                echo form_input("areacode", $ticket_data['areacode'], " id='areacode' class='tdformIndent formField' style='float:left;width:30%' readonly");
                echo form_input("custom_field_25", $ticket_data['custom_field_25'], " id='custom_field_25' class='tdformIndent formField' style='float:left;width:70%' " . $custom_field['required'] . " readonly");
            }
            echo "</div>";
            echo "</div>";

            break;

        case '56':

            if ($ticket_data['custom_field_18'] == 'Surveillance ADSL Bundle') {
                echo "<div class='form-group col-md-6'>";
            } else {
                echo "<div class='form-group col-md-6' style='display:" . $custom_field['display'] . "'>";
            }
            echo "<div class='col-md-4'>";
            echo form_label($custom_field['custom_field_name'], 'custom_field_56', "class='tdform'");
            echo "</div>";
            echo "<div class='col-md-8'>";
            echo form_input('custom_field_56', $ticket_data['custom_field_56'] . $disabledField, " class='tdformIndent formField' dir='auto' readonly " . $custom_field['required']);
            echo "</div>";
            echo "</div>";

            break;

        case '28':

                    echo "<div class='form-group col-md-6' style='display:" . $custom_field['display'] . "'>";
                    echo "<div class='col-md-4'>";
                    echo form_label($custom_field['custom_field_name'], 'custom_field_28', "class='tdform'");
                    echo "</div>";
					$custom_field_28_encrypt = $this->encryption->encrypt($ticket_data['custom_field_28']);
                    echo "<div class='col-md-8 v_mobile'>";
                    $this->load->module('sms/sms');
                    //if($ticket_data['custom_field_3'] != 'Closed')
                    {
                    	echo form_input("custom_field_28", $custom_field_28_encrypt, " id='custom_field_28' class='tdformIndent formField' " . $custom_field['required'] . " readonly");
						
                        if ($this->sms->check_sms_auth() && $ticket_data['custom_field_3'] != 'Closed') {
                            echo '<input type="button" value="Send SMS" onclick="javascript:return smsForm(\'' . base_url("index.php/sms/create_sms?item_id=" . $ticket_data['item_id'] . "&mobile_num=" . $custom_field_28_encrypt) . '\')" class="tdformIndent formButton" style="float:right;width:29%;margin-top: 2px;margin-left: 2px;"/>';
                        } 
						if($ticket_data['custom_field_3'] != 'Closed'){
							echo '<input type="button"  value="display mobile" class="tdformIndent formButton ency" style="float:left;width:50%;margin-top: 2px;margin-left: 2px;" ticket_num='. $ticket_data['item_id'].' />';
						}
						
                        if ($ticket_data['custom_field_3'] == 'Closed' && $mobile_user_access == true) {
                    		echo '<input type="button"  value="display mobile" class="tdformIndent formButton ency" style="float:left;width:50%;margin-top: 2px;margin-left: 2px;" ticket_num='. $ticket_data['item_id'].' />';
						}
                    }
                   
                        
                    echo "</div>";

                    echo "</div>";

                    break;
					case '54':

                    echo "<div class='form-group col-md-6' style='display:" . $custom_field['display'] . "'>";
                    echo "<div class='col-md-4'>";
                    echo form_label($custom_field['custom_field_name'], 'custom_field_54', "class='tdform'");
                    echo "</div>";
                    if($ticket_data['custom_field_54'])
					{
						$custom_field_54_value = $this->encryption->encrypt($ticket_data['custom_field_54']);
                    }
else{
	$custom_field_54_value = $ticket_data['custom_field_54'];
}
                    echo "<div class='col-md-8 v_smobile'>";
                   // if($ticket_data['custom_field_3'] != 'Closed')
                    {
                    	echo form_input("custom_field_54", $custom_field_54_value, " id='custom_field_54' class='tdformIndent formField' " . $custom_field['required']);
                       
                    }
                   
                        
                    echo "</div>";

            echo "</div>";

            break;

        case '42':

            echo "<div class='form-group col-md-6' style='display:" . $custom_field['display'] . "'>";
            echo "<div class='col-md-4'>";
            echo form_label($custom_field['custom_field_name'], 'custom_field_42', "class='tdform'");
            echo "</div>";
            echo "<div class='col-md-8'>";
            echo form_textarea("custom_field_42", $ticket_data['custom_field_42'], " id='custom_field_42' class='tdformIndent formField' style='resize: none;' readonly " . $custom_field['required']);
            echo "</div>";
            echo "</div>";

            break;

        case '3':

                    echo "<div class='form-group col-md-6' style='display:" . $custom_field['display'] . "'>";
                    echo "<div class='col-md-4'>";
                    echo form_label($custom_field['custom_field_name'], 'custom_field_3', "class='tdform'");
                    echo "</div>";
                    echo "<div class='col-md-8'>";
                    if(!in_array(20, $user_groups) && $ticket_data['group_security'] == 20 && $ticket_data['custom_field_3'] != 'Closed')
                    {
                        echo form_dropdown("custom_field_3", $status_values, $ticket_data['custom_field_3'], "class='tdformIndent formField' " . $custom_field['readonly'] . " " . $custom_field['required'] . " disabled");
                    }
                      elseif($ticket_data['group_security'] == 20 &&$ticket_data['custom_field_3']=="Pending FCC")
                    {
                                                  echo form_dropdown("custom_field_3", $status_values, $ticket_data['custom_field_3'], "class='tdformIndent formField' " . $custom_field['readonly'] . " " . $custom_field['required'] . " disabled");

                    }
                    
                    
                    
                    else{
                        echo form_dropdown("custom_field_3", $status_values, $ticket_data['custom_field_3'], "class='tdformIndent formField' " . $custom_field['readonly'] . " " . $custom_field['required'] . " " . $disabledField);
                    }
                    echo "</div>";
                    echo '</div>';
					if($ticket_data['ftth_sub_status'] && !empty($ticket_data['ftth_sub_status']))
					{
						echo '<div id="ftth_load_sub_status_has_value">';
					}	
					else
					{
					echo '<div id="ftth_load_sub_status" style="display:none">';	
					}
					echo '<div class="form-group col-md-6">
<div class="col-md-4">
<label for="ftth_sub_status">Sub Status</label>
</div>
<div class="col-md-8">
	<select name="ftth_sub_status" id="ftth_sub_status" class="tdformIndent formField" >';
		foreach($ftth_sub_status as $item)
		{
			$selected = "";
				if($ticket_data['ftth_sub_status'] == $item['sub_status']) $selected="selected";
					echo "<option value='".$item['sub_status']."' ".$selected.">".$item['sub_status']."</option>";
		}
	echo '</select>
</div>
</div>
					</div>';

            break;

        case '64':

            echo "<div class='form-group col-md-6' style='display:" . $custom_field['display'] . "'>";
            echo "<div class='col-md-4'>";
            echo form_label($custom_field['custom_field_name'], 'custom_field_64', "class='tdform'");
            echo "</div>";
            echo "<div class='col-md-8'>";
            $scheduled_date = "";
            if (!empty($ticket_data['custom_field_64']) && $ticket_data['custom_field_64'] != 0) {
                $scheduled_date = date('Y/m/d g:i a', $ticket_data['custom_field_64']);
            }
            if (in_array(40, $user_groups) && $ticket_data['custom_field_3'] != 'Closed') {
                echo form_input("custom_field_64", $scheduled_date, " class='tdformIndent formField datetimepicker' " . $disabledField . ' ' . $custom_field['readonly'] . " " . $custom_field['required']);
            } else {
                echo form_input("custom_field_64", $scheduled_date, " class='tdformIndent formField datetimepicker' disabled " . $custom_field['required']);
            }
            echo "</div>";
            echo "</div>";

            break;

        case '35':
            if ($ticket_data['group_security'] == '31' OR $ticket_data['group_security'] == '49' OR $ticket_data['group_security'] == '428' OR $ticket_data['group_security'] == '439') {
                echo "<div class='form-group col-md-6' style='display:" . $custom_field['display'] . "'>";
                echo "<div class='col-md-4'>";
                echo form_label($custom_field['custom_field_name'], 'custom_field_35', "class='tdform'");
                echo "</div>";
                echo "<div class='col-md-8'>";
                $needFollowUp = ($ticket_data['custom_field_35'] == 0) ? "" : $ticket_data['custom_field_35'];
                if (!empty($ticket_data['custom_field_35']) && is_numeric($ticket_data['custom_field_35'])) {
                    $needFollowUp = date('Y/m/d g:i a', $needFollowUp);
                }

                echo form_checkbox('need_follow_up', $needFollowUp, "", "class='formField' id='need_follow_up' $disabledField");
                //CR#25908
                echo form_input("custom_field_35", $needFollowUp, " class='tdformIndent formField datetimepicker' style='display:none' id='custom_field_35' " . $custom_field['readonly'] . " " . $custom_field['required'] . " " . $disabledField);
                echo "</div>";
                echo "</div>";
            }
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
            echo form_dropdown("custom_field_52", $custom_field_menu_values, $ticket_data['custom_field_52'], "class='tdformIndent formField' disabled " . $custom_field['required']);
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
            echo form_dropdown("custom_field_47", $custom_field_menu_values, $ticket_data['custom_field_47'], "class='tdformIndent formField' disabled " . $custom_field['required']);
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
            echo form_dropdown("custom_field_68", $custom_field_menu_values, $ticket_data['custom_field_68'], "class='tdformIndent formField'" . $custom_field['readonly']);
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

            if ($ticket_data['group_security'] == 4 && in_array(4, $user_groups)) {
                echo form_dropdown("custom_field_66", $noc_category_value, $ticket_data['custom_field_66'], "class='tdformIndent formField' " . $custom_field['required']);
            } else {
                echo form_dropdown("custom_field_66", $noc_category_value, $ticket_data['custom_field_66'], "class='tdformIndent formField' " . $custom_field['readonly'] . " " . $custom_field['required'] . " disabled");
            }
            echo "</div>";
            echo "</div>";

            break;
        case '15':

           echo "<div class='form-group col-md-6' style='display:" . $custom_field['display'] . "'>";
            echo "<div class='col-md-4'>";
            echo form_label($custom_field['custom_field_name'], 'custom_field_15', "class='tdform'");
            echo "</div>";
            /*if ($ticket_data['custom_field_19'] == 'FTTH' && $ticket_data['custom_field_68'] == 'BES') {
                echo "<div class='form-group col-md-3'>";
                $data = array(
                    'name' => 'get_ftth_address',
                    'value' => 'get FTTH Data',
                    'type' => 'button',
                    'id' => 'get_ftth_address'
                );
                echo form_input($data);
                echo "</div>";
            }*/ 

            echo "<div class='col-md-8'>";
            $scheduled_date = "";
            echo form_input("custom_field_15", $ticket_data['custom_field_15'], "id='custom_field_15' class='tdformIndent formField '  " . $custom_field['required']);
            echo "</div>";
            echo "</div>";

            break;





        case '51':

            echo "<div class='form-group col-md-6' style='display:" . $custom_field['display'] . "'>";
            echo "<div class='col-md-4'>";
            echo form_label($custom_field['custom_field_name'], 'custom_field_51', "class='tdform'");
            echo "</div>";
            echo "<div class='col-md-8'>";
            $scheduled_date = "";
            echo form_input("custom_field_51", $ticket_data['custom_field_51'], "id='custom_field_51' class='tdformIndent formField '  " . $custom_field['required']);
            echo "</div>";
            echo "</div>";

            break;

        case '49':

            echo "<div class='form-group col-md-6' style='display:" . $custom_field['display'] . "'>";
            echo "<div class='col-md-4'>";
            echo form_label($custom_field['custom_field_name'], 'custom_field_49', "class='tdform'");
            echo "</div>";
            echo "<div class='col-md-8'>";
            $scheduled_date = "";
            echo form_input("custom_field_49", $ticket_data['custom_field_49'], "id='custom_field_49' class='tdformIndent formField '  " . $custom_field['required']);
            echo "</div>";
            echo "</div>";

            break;

        case '69':
            if (($ticket_data['custom_field_19'] == 'VDSL' OR $ticket_data['custom_field_19'] == 'FTTH') && $ticket_data['custom_field_68'] == 'BES' && $ticket_data['custom_field_77'] == 'IPTV') {
                echo "<div class='form-group col-md-6' style='display:" . $custom_field['display'] . "'>";
                echo "<div class='col-md-4'>";
                echo form_label($custom_field['custom_field_name'], 'custom_field_69', "class='tdform'");
                echo "</div>";
                echo "<div class='col-md-8'>";
                $scheduled_date = "";
                echo form_input("custom_field_69", $ticket_data['custom_field_69'], "id='custom_field_69' class='tdformIndent formField '  " . $custom_field['readonly'] . " readonly");
                echo "</div>";
                echo "</div>";
            }
            break;
        case '70':
            if (($ticket_data['custom_field_19'] == 'VDSL' OR $ticket_data['custom_field_19'] == 'FTTH') && $ticket_data['custom_field_68'] == 'BES' && $ticket_data['custom_field_77'] == 'IPTV') {
                echo "<div class='form-group col-md-6' style='display:" . $custom_field['display'] . "'>";
                echo "<div class='col-md-4'>";
                echo form_label($custom_field['custom_field_name'], 'custom_field_70', "class='tdform'");
                echo "</div>";
                echo "<div class='col-md-8'>";
                $scheduled_date = "";
                echo form_input("custom_field_70", $ticket_data['custom_field_70'], "id='custom_field_70' class='tdformIndent formField '  " . $custom_field['readonly'] . " readonly");
                echo "</div>";
                echo "</div>";
            }
            break;
        case '71':
            if (($ticket_data['custom_field_19'] == 'VDSL' OR $ticket_data['custom_field_19'] == 'FTTH') && $ticket_data['custom_field_68'] == 'BES' && $ticket_data['custom_field_77'] == 'IPTV') {
                echo "<div class='form-group col-md-6' style='display:" . $custom_field['display'] . "'>";
                echo "<div class='col-md-4'>";
                echo form_label($custom_field['custom_field_name'], 'custom_field_71', "class='tdform'");
                echo "</div>";
                echo "<div class='col-md-8'>";
                $scheduled_date = "";
                echo form_input("custom_field_71", $ticket_data['custom_field_71'], "id='custom_field_71' class='tdformIndent formField '  " . $custom_field['readonly'] . " readonly");
                echo "</div>";
                echo "</div>";
            }
            break;
        case '72':
            if (($ticket_data['custom_field_19'] == 'VDSL' OR $ticket_data['custom_field_19'] == 'FTTH') && $ticket_data['custom_field_68'] == 'BES' && $ticket_data['custom_field_77'] == 'IPTV') {
                echo "<div class='form-group col-md-6' style='display:" . $custom_field['display'] . "'>";
                echo "<div class='col-md-4'>";
                echo form_label($custom_field['custom_field_name'], 'custom_field_72', "class='tdform'");
                echo "</div>";
                echo "<div class='col-md-8'>";
                $scheduled_date = "";
                echo form_input("custom_field_72", $ticket_data['custom_field_72'], "id='custom_field_72' class='tdformIndent formField '  " . $custom_field['readonly'] . " readonly");
                echo "</div>";
                echo "</div>";
            }
            break;
        case '73':
            if ($ticket_data['custom_field_19'] == 'FTTH' && $ticket_data['custom_field_68'] == 'BES' && $ticket_data['custom_field_77'] == 'IPTV') {
                echo "<div class='form-group col-md-6' style='display:" . $custom_field['display'] . "'>";
                echo "<div class='col-md-4'>";
                echo form_label($custom_field['custom_field_name'], 'custom_field_73', "class='tdform'");
                echo "</div>";
                echo "<div class='col-md-8'>";
                $scheduled_date = "";
                echo form_input("custom_field_73", $ticket_data['custom_field_73'], "id='custom_field_73' class='tdformIndent formField '  " . $custom_field['readonly'] . " readonly");
                echo "</div>";
                echo "</div>";
            }
            break;
        case '74':
            if ($ticket_data['custom_field_19'] == 'FTTH' && $ticket_data['custom_field_68'] == 'BES' && $ticket_data['custom_field_77'] == 'IPTV') {
                echo "<div class='form-group col-md-6' style='display:" . $custom_field['display'] . "'>";
                echo "<div class='col-md-4'>";
                echo form_label($custom_field['custom_field_name'], 'custom_field_74', "class='tdform'");
                echo "</div>";
                echo "<div class='col-md-8'>";
                $scheduled_date = "";
                echo form_input("custom_field_74", $ticket_data['custom_field_74'], "id='custom_field_74' class='tdformIndent formField '  " . $custom_field['readonly'] . " readonly");
                echo "</div>";
                echo "</div>";
            }
            break;
        case '75':
            if ($ticket_data['custom_field_19'] == 'FTTH' && $ticket_data['custom_field_68'] == 'BES' && $ticket_data['custom_field_77'] == 'IPTV') {
                echo "<div class='form-group col-md-6' style='display:" . $custom_field['display'] . "'>";
                echo "<div class='col-md-4'>";
                echo form_label($custom_field['custom_field_name'], 'custom_field_75', "class='tdform'");
                echo "</div>";
                echo "<div class='col-md-8'>";
                $scheduled_date = "";
                echo form_input("custom_field_75", $ticket_data['custom_field_75'], "id='custom_field_75' class='tdformIndent formField '  " . $custom_field['readonly'] . " readonly");
                echo "</div>";
                echo "</div>";
            }
            break;
        case '76':
            if ($ticket_data['custom_field_19'] == 'FTTH' && $ticket_data['custom_field_68'] == 'BES' && $ticket_data['custom_field_77'] == 'IPTV') {
                echo "<div class='form-group col-md-6' style='display:" . $custom_field['display'] . "'>";
                echo "<div class='col-md-4'>";
                echo form_label($custom_field['custom_field_name'], 'custom_field_76', "class='tdform'");
                echo "</div>";
                echo "<div class='col-md-8'>";
                $scheduled_date = "";
                echo form_input("custom_field_76", $ticket_data['custom_field_76'], "id='custom_field_76' class='tdformIndent formField '  " . $custom_field['readonly'] . " readonly");
                echo "</div>";
                echo "</div>";
            }
            break;
        case '78':
            if ($ticket_data['custom_field_19'] == 'FTTH' && $ticket_data['custom_field_68'] == 'BES' && $ticket_data['custom_field_77'] == 'IPTV') {
                echo "<div class='form-group col-md-6' style='display:" . $custom_field['display'] . "'>";
                echo "<div class='col-md-4'>";
                echo form_label($custom_field['custom_field_name'], 'custom_field_78', "class='tdform'");
                echo "</div>";
                echo "<div class='col-md-8'>";
                $scheduled_date = "";
                echo form_input("custom_field_78", $ticket_data['custom_field_78'], "id='custom_field_78' class='tdformIndent formField '  " . $custom_field['readonly'] . " readonly");
                echo "</div>";
                echo "</div>";
            }
            break;
        case '79':
            if ($ticket_data['custom_field_19'] == 'FTTH' && $ticket_data['custom_field_68'] == 'BES' && $ticket_data['custom_field_77'] == 'IPTV') {
                echo "<div class='form-group col-md-6' style='display:" . $custom_field['display'] . "'>";
                echo "<div class='col-md-4'>";
                echo form_label($custom_field['custom_field_name'], 'custom_field_79', "class='tdform'");
                echo "</div>";
                echo "<div class='col-md-8'>";
                $scheduled_date = "";
                echo form_input("custom_field_79", $ticket_data['custom_field_79'], "id='custom_field_79' class='tdformIndent formField '  " . $custom_field['readonly'] . " readonly");
                echo "</div>";
                echo "</div>";
            }
            break;
        case '77':
            if (($ticket_data['custom_field_19'] == 'VDSL' OR $ticket_data['custom_field_19'] == 'FTTH') && $ticket_data['custom_field_68'] == 'BES') {
                echo "<div class='form-group col-md-6' style='display:" . $custom_field['display'] . "'>";
                echo "<div class='col-md-4'>";
                echo form_label($custom_field['custom_field_name'], 'custom_field_77', "class='tdform'");
                echo "</div>";
                echo "<div class='col-md-8'>";
                echo form_input("custom_field_77", $ticket_data['custom_field_77'], " class='tdformIndent formField' style='float:left;width:69%' " . $custom_field['required'] . " readonly");
                if (($ticket_data['custom_field_19'] == 'VDSL' OR $ticket_data['custom_field_19'] == 'FTTH') && $ticket_data['custom_field_68'] == 'BES' && $ticket_data['custom_field_77'] == "IPTV") {
                    $data = array(
                        'name' => 'get_iptv_data',
                        'value' => 'get IPTV Data',
                        'type' => 'button',
                        'id' => 'get_iptv_data',
                        'style' => 'float:left;width:29%;margin-top: 2px;margin-left: 2px;'
                    );
                    echo form_input($data);
                }
                echo "</div>";
                echo "</div>";
                echo"<input type='hidden' id='iptv_check_data' value='0' name='iptv_check_data'/>";
            }
            break;




        case '67':

            echo "<div class='form-group col-md-6' style='display:" . $custom_field['display'] . "'>";
            echo "<div class='col-md-4'>";
            echo form_label($custom_field['custom_field_name'], 'custom_field_67');
            echo "</div>";
            echo "<div class='col-md-8'>";
            echo form_input("fcc_id", $ticket_data['fcc_id'], " id='fcc_id' class='form-control' " . $custom_field['readonly']);
            echo "</div>";
            echo "</div>";

            break;
        case '80':
            echo "<div class='form-group col-md-6' style='display:" . $custom_field['display'] . "'>";
            echo "<div class='col-md-4'>";
            echo form_label($custom_field['custom_field_name'], 'close_code_id', "class='tdform'");
            echo "</div>";
            echo "<div class='col-md-8'>";
            $close_code_value[''] = 'Please Select';
            foreach ($close_codes as $close_code) {
                $close_code_value[$close_code['close_code_id']] = $close_code['close_code_name'];
            }
            $fo_group = array('20', '40', '416', '426', '433');
            if (in_array($ticket_data['group_security'], $fo_group) && (in_array(20, $user_groups) OR in_array(40, $user_groups) OR in_array(416, $user_groups) OR in_array(426, $user_groups) OR in_array(433, $user_groups))) {
                echo form_dropdown("close_code_id", $close_code_value, $ticket_data['close_code_id'], "class='tdformIndent formField' ");
            } else {
                echo form_dropdown("close_code_id", $close_code_value, $ticket_data['close_code_id'], "class='tdformIndent formField'  disabled");
            }
            echo "</div>";
            echo "</div>";
            break;
        case '81':
            echo "<div class='form-group col-md-6' style='display:" . $custom_field['display'] . "'>";
            echo "<div class='col-md-4'>";
            echo form_label($custom_field['custom_field_name'], 'follow_up_time', "class='tdform'");
            echo "</div>";
            echo "<div class='col-md-8'>";
            if (!empty($ticket_data['follow_up_time']) && is_numeric($ticket_data['follow_up_time'])) {
                // $follow_up_time = date('Y/m/d g:i a', $ticket_data['follow_up_time']); 
                $follow_up_time = date('Y/m/d g:i:s a', $ticket_data['follow_up_time']);
            }
            /*             * ***** check ediatble follow up for certain groups****fayrouz-21-10-2020**** */
            $valid_groups = array(33, 31, 49, 407, 48, 442, 437, 34, 430, 411, 428, 441, 431, 412, 51);
            if (in_array($ticket_data['group_security'], $valid_groups)) {
                echo form_input("follow_up_time", $follow_up_time, " class='tdformIndent formField datetimepicker'");
            } else {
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
            echo form_dropdown("customer_segment", $customer_segment_value, $ticket_data['customer_segment'], "class='tdformIndent formField'" . $custom_field['readonly']);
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
                if ($ticket_data['custom_field_3'] == 'Closed' && $custom_field['custom_field_id'] == 48) {
                    echo "<div class='form-group col-md-6'>";
                } else {
                    echo "<div class='form-group col-md-6' style='display:" . $custom_field['display'] . "'>";
                }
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
                    if (($default_group_val == 31 OR $default_group_val == 49 OR $default_group_val == 2 OR $default_group_val == 421 OR $default_group_val == 404 OR $default_group_val == 403 OR $default_group_val == 405 OR $default_group_val == 401 OR $default_group_val == 4) && $ticket_data['custom_field_3'] != 'Closed') {
                        echo $form_type('custom_field_' . $custom_field['custom_field_id'], $custom_field_menu_values, $ticket_data['custom_field_' . $custom_field['custom_field_id']], "class='tdformIndent formField' " . $custom_field['required']);
                    } else {
                        echo $form_type('custom_field_' . $custom_field['custom_field_id'], $custom_field_menu_values, $ticket_data['custom_field_' . $custom_field['custom_field_id']], "class='tdformIndent formField' disabled" . $custom_field['required']);
                    }
                } elseif (($custom_field['custom_field_id'] == 34 || $custom_field['custom_field_id'] == 13 || $custom_field['custom_field_id'] == 20 || $custom_field['custom_field_id'] == 44 || $custom_field['custom_field_id'] == 2 || $custom_field['custom_field_id'] == 5 || $custom_field['custom_field_id'] == 14) && $ticket_data['custom_field_3'] != 'Closed') {
                    if ($custom_field['custom_field_id'] == 14) {
                        if (!in_array($ticket_data['group_security'], array('31', '49'))) {
                            unset($custom_field_menu_values['No']);
                        }
                        if (is_numeric($ticket_data['custom_field_14'])) {
                            if ($ticket_data['custom_field_14'] == 0) {
                                $ticket_data['custom_field_14'] = "No";
                            } elseif ($ticket_data['custom_field_14'] == 1) {
                                $ticket_data['custom_field_14'] = "Yes";
                            } else {
                                $ticket_data['custom_field_14'] = "No answer";
                            }
                        }
                        echo $form_type('custom_field_14', $custom_field_menu_values, $ticket_data['custom_field_14'], "class='tdformIndent formField' " . $custom_field['readonly'] . $disabledField . " " . $custom_field['required']);
                    } else {
                        if ($custom_field['custom_field_id'] == 2) {
                            if ($modify) {
                                
                                echo $form_type('custom_field_' . $custom_field['custom_field_id'], $custom_field_menu_values, $ticket_data['custom_field_' . $custom_field['custom_field_id']], "class='tdformIndent formField' " . $custom_field['required']);
                            } else {
                               
                                echo $form_type('custom_field_' . $custom_field['custom_field_id'], $ticket_data['custom_field_' . $custom_field['custom_field_id']], $ticket_data['custom_field_' . $custom_field['custom_field_id']], "class='tdformIndent formField'disabled " . $disabledField . $custom_field['readonly'] . " " . $custom_field['required']);
                            }
                        } else {
                            
                            echo $form_type('custom_field_' . $custom_field['custom_field_id'], $custom_field_menu_values, $ticket_data['custom_field_' . $custom_field['custom_field_id']], "class='tdformIndent formField' " . $disabledField . $custom_field['readonly'] . " " . $custom_field['required']);
                        }
                    }
                } elseif ($custom_field['custom_field_id'] == 48) {
                    if ($ticket_data['custom_field_3'] == 'Closed') {
                        echo "<input type='text' value='" . $ticket_data['custom_field_' . $custom_field['custom_field_id']] . "' class='form-control' readonly />";
                    } else {
                        echo $form_type('custom_field_' . $custom_field['custom_field_id'], $custom_field_menu_values, $ticket_data['custom_field_' . $custom_field['custom_field_id']], "class='tdformIndent formField'" . $custom_field['required'] . " " . $disabledField);
                    }
                } else {
                    echo $form_type('custom_field_' . $custom_field['custom_field_id'], $custom_field_menu_values, $ticket_data['custom_field_' . $custom_field['custom_field_id']], "class='tdformIndent formField' disabled " . $custom_field['required']);
                }
                echo "</div>";
                echo "</div>";
            } elseif ($custom_field['type'] == 'checkbox') {
                echo "<div class='form-group col-md-6' style='display:" . $custom_field['display'] . "'>";
                echo "<div class='col-md-4'>";
                echo form_label($custom_field['custom_field_name'], 'custom_field_' . $custom_field['custom_field_id'], "class='tdform'");
                echo "</div>";
                echo "<div class='col-md-8'>";
                echo $form_type('custom_field_' . $custom_field['custom_field_id'], 1, $ticket_data['custom_field_' . $custom_field['custom_field_id']], $custom_field['required'] . " disabled");
                echo "</div>";
                echo "</div>";
            } elseif ($custom_field['type'] == 'hidden') {
                echo $form_type('custom_field_' . $custom_field['custom_field_id'], $ticket_data['custom_field_' . $custom_field['custom_field_id']]);
            } else {
                if ($ticket_data['custom_field_3'] == 'Closed' && $custom_field['custom_field_id'] == 63) {
                    echo "<div class='form-group col-md-6'>";
                } else {
                    echo "<div class='form-group col-md-6' style='display:" . $custom_field['display'] . "'>";
                }

                        echo "<div class='col-md-4'>";
                        echo form_label($custom_field['custom_field_name'], 'custom_field_' . $custom_field['custom_field_id'], "class='tdform'");
                        echo "</div>";
                        echo "<div class='col-md-8'>";
                        if (( $custom_field['custom_field_id'] == '30') && $ticket_data['custom_field_3'] != 'Closed') {
                             echo $form_type('custom_field_' . $custom_field['custom_field_id'], $ticket_data['custom_field_' . $custom_field['custom_field_id']], " class='tdformIndent formField' dir='auto' " . $custom_field['readonly'] . ' ' . $disabledField . " " . $custom_field['required']);
                        }

                        



                        elseif($custom_field['custom_field_id'] == '26' ){
                             echo $form_type('custom_field_' . $custom_field['custom_field_id'], $ticket_data['custom_field_' . $custom_field['custom_field_id']], " class='tdformIndent formField' id='custom_field_26' dir='auto' readonly " . $custom_field['required']);
                        } else {
                            echo $form_type('custom_field_' . $custom_field['custom_field_id'], $ticket_data['custom_field_' . $custom_field['custom_field_id']], " class='tdformIndent formField' dir='auto' readonly " . $custom_field['required']);
                        }
                        echo "</div>";
                        echo "</div>";
                    }
                    break;
            }
        }
        
        ?>
        <div class='form-group col-md-12'>
            <div class='col-md-6'>
                Add Log Entry (<span style="color:red">* Max char 2000</span>)-
                  <?php
                  if($ticket_data['custom_field_3'] == 'Pending FCC' && $ticket_data['group_security']=='20' && $this->session->access_role_id < 5)
                  {
                    echo '<input type="button" value="Send note to FCC" onclick="javascript:return fccForm(\'' . $this->config->item('tts_url') . 'index.php?controller=item_management_main&subcontroller=item_management_manage&option=fcc_form&itemID=' . $ticket_data['item_id'] . '\')" class="tdformIndent formButton" style="width:116px;margin-top: 2px;margin-left: 2px;"/>';
                  }
                    ?>
            </div>
        </div>
        <div class='form-group col-md-12'>
            <div class='col-md-6'>
                <textarea name="log_entry" rows="10" cols="80" class="tdformIndent formField" id="log_entry" style="resize: none;" maxlength="2000" <?php if ($ticket_data['custom_field_3'] != 'Closed'){ }else{echo $disabledField ;} ?>></textarea>
            </div>
            <div class='col-md-6'>
        <?php
        $ssp_group_id = $this->config->item('ssp_group_id');
        if (in_array($ssp_group_id, $user_groups)) {
            ?>
                    <textarea name="comment_entry" rows="10" cols="80" style="resize: none;" class="tdformIndent formField" id="comment_entry" placeholder="Type a comment to the customer" dir="auto" <?php echo $disabledField ?>></textarea>
        <?php } ?>
            </div>
        </div>
    </div>

<?php  if(!empty($schedualing_info->id)){  ?>

<h1 style="margin-bottom:20px;"> <span class="">Schedualing Info</span></h1>
<input type="button" id="all_schedual_info" value="Get All Schedualing Info"  style="width:15%;margin-top: 2px: 2px;display:inline-block">

<div id= "schedualing_info_data">
<table id="schedualing_info"  class="table table-striped">
  <thead>
    <tr> 
      <th scope="col">Preferred From</th>
      <th scope="col">Preferred To</th>
      <th scope="col">Schedualing From</th>
      <th scope="col">Schedualing To</th>
      <th scope="col">Action Source</th>
      <th scope="col">Action Date</th>
    </tr>
  </thead>
  <tbody id ="schedualing_info_body">
    <tr>
      <th scope="row"><?php echo $schedualing_info->preferred_from  ?></th>
      <td><?php echo $schedualing_info->preferred_to  ?></td>
      <td><?php echo $schedualing_info->scheduling_from  ?></td>
      <td><?php echo $schedualing_info->scheduling_to  ?></td>
      <td><?php echo $schedualing_info->action_source  ?></td>
      <td><?php echo $schedualing_info->action_date  ?></td>
    </tr>
  </tbody>
</table>
</div>      
<?php  } ?>


    <div style="clear: both; text-align: left">
<?php if ($ticket_data['custom_field_3'] != 'Closed') { ?>
    <?php //echo "<input type='submit' name='edit_ticket' value='Update' class='tdformIndent formButton' style='width: 7%'/>";  ?>
                    <?= form_submit('edit_ticket', 'Update', "class='tdformIndent formButton' style='width: 7%'"); ?>
                <?php } ?>
        <input name="reset" type="reset" value="Reset" class="formButton">
    </div>
    <div style="clear: both; text-align: left">
        <a class="link" href="" onclick="OpenPopUpWindow('<?= base_url("index.php/logs/core_log/get_all_ticket_logs?ticket_id=" . $ticket_data['item_id']); ?>');return false;" target="_parent">Item Logs</a>
    </div>
    <input type="hidden" value="<?= $get_ftth_address_ajax ?>" id="get_ftth_address_url" name="get_ftth_address_url">
    <input type="hidden" value="<?= $get_iptv_url ?>" id="get_iptv_url" name="get_iptv_url">
    <input type="hidden" value="<?= $get_all_schedualing_data ?>" id="get_all_schedualing_data" name="get_all_schedualing_data"> 

    <input type="hidden" value="<?= $ticket_data['custom_field_22'] ?>" id="account_nu" name="account_nu">
    <input type="hidden" value="<?= $ticket_data['item_id'] ?>" id="item_id" name="item_id">
<?php form_close(); ?>



