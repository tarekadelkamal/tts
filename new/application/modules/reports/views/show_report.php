<?php 
//group dropdown list
$group_values[''] = lang('reports:please_select');
foreach ($groups as $group)
{
    $group_values[$group->group_id] = $group->group_name;
}


?>

<div class="col-lg-12">
    <?php
    echo form_fieldset(lang('reports:report_search_form'));
    $this->load->view(report_search_form, array('selected_platform' => $selected_platform, 'selected_zone' => $selected_zone, 'selected_exchanges' => $selected_exchanges, 'selected_statuses' => $selected_statuses));
    echo form_fieldset_close();
    ?>
</div>
<div style="clear: both;"></div>
<h1>
    <?php echo lang('reports:update_options') . ": "; ?>
</h1>
<br/>

<?php
echo form_open('tickets/tickets/bulk_update_ticket');
?>
<div class="col-lg-8">


    <div class="row">
        <div class="form-group col-lg-4" >
            <?php
            echo form_label(lang('reports:group') . ": ", 'drpGroup');
            $groupDropDownAttributes = " class='form-control' id='drpGroup' onChange='get_supporters(this);get_group_statues(this," . $report_group_id . ", \"".$selected_platform."\",".$report_id.")' required ";
            echo form_dropdown('group_security', $group_values, '', $groupDropDownAttributes);
            ?>
        </div>
        <div class="form-group col-lg-4">
            <?php
            echo form_label(lang('reports:status') . ": ", 'status');
            $statusDropDownAttributes = " class='form-control' id='status' required ";
            echo form_dropdown('custom_field_3', '', '', $statusDropDownAttributes);
            ?>
        </div>
    </div>
    <div class="row">
        <div class="form-group col-lg-4" >
            <?php
            echo form_label(lang('reports:supporter') . ": ", 'supporter');
            $supportDropDownAttributes = " class='form-control' id='supporter' ";
            echo form_dropdown('user_security', '', '', $supportDropDownAttributes);
            ?>
        </div>

       <?php  if(!empty($close_codes)){?>
                        
         <div class="form-group col-lg-4">
         <?php
        echo form_label('Select Close Code :' ,'class=col-form-label');
        echo"<select name='close_code_id'  class='form-control' required><option value=''>Select Close Code</option>";
        foreach ($close_codes as $code){
                           // var_dump($code["close_code_name"]);
        echo"<option value=".$code['close_code_id'].">".$code['close_code_name']."</option>";
                          
         }
         echo"</select>";?>
          </div>
                    
           <?php } ?>
                  
                             
               

       
        <div class="form-group col-lg-4">
            <?php
            echo form_label(lang('reports:comment') . ": ", 'status');
            $commentDropDownAttributes = " class='form-control' id='comment' ";
            echo form_input('comment', '', $commentDropDownAttributes);
            ?>
        </div>
    </div>
</div>
<div style="clear:both"></div>
<?php if ($view_all_last_update == 1): ?>
    <div clas="col-log-12" style="text-align: right">
        <a href="#" onclick="view_all_last_update();
                return false;" id="view_all_last_update">View All Last Update</a>
    </div>
<?php endif; ?>
<div class="panel-body" style="width: " >
    <h4><?= lang('index_subheading'); ?></h4>

    <div class="dataTable_wrapper">
        <table class="table table-striped table-bordered table-hover" id="datatable-report">
            <thead>
            <tr>
                <th><?= lang('reports:account_number'); ?></th>
                <th><?= lang('reports:transfer_date'); ?></th>
                <th><?= lang('reports:dsl'); ?></th>
                <th><?= lang('reports:area_code'); ?></th>
                <th><?= lang('reports:exchange'); ?></th>
                
                <th><?= lang('reports:f'); ?></th>
                <th><?= lang('reports:d'); ?></th>
                <th><?= lang('reports:c'); ?></th>
                <th><?= lang('reports:p'); ?></th>
                <th><?= lang('reports:category'); ?></th>
                <th><?= lang('reports:tckt'); ?></th>
                <th><?= lang('reports:ticket_count'); ?></th>
                <th><?= lang('reports:activation_date'); ?></th>
                <th><?= 'Universal' ?></th>
                <th><?= lang('reports:platform'); ?></th>
                <th><?= lang('reports:priority'); ?></th>
                <th><?= 'Last mile'; ?></th>
                <th><?= 'FCC'; ?></th>
                <?php if ($report_group_id == '20'): ?>
                    <th><?= lang('reports:dead_line'); ?></th>
                <?php endif; ?>
                <?php if ($report_id == '1' OR $report_id == '2' OR $report_id == '4' OR $report_id == '5'): ?>
                    <th><?= lang('reports:fcc_ticket_id'); ?></th>
                <?php endif; ?>
                <?php if ($report_id == '7' OR $report_id == '8' OR $report_id == '11'): ?>
                    <th><?= lang('reports:scheduled_date'); ?></th>
                <?php endif; ?>
                <th><?= lang('reports:last_log_message'); ?></th>
                <th><?= lang('reports:last_update'); ?></th>
                <th><?= lang('reports:ticket_Compound'); ?></th>
                <th><?php 
                 if(  $_SESSION['access_role_id'] == 1){
                echo "Check All ".form_checkbox('check_all',"", FALSE, "id='fcc_check_all'"); 
                 }
                ?></th>

            </tr>
            </thead>
            <tbody>
            <?php
            if (!empty($reportRes)):
                foreach ($reportRes as $ticket):
                    ?>
                    <tr class="odd gradeX">
                        <td><?= $ticket["Account Number"]; ?></td>
                        <td><?= ((!empty($ticket["transfer_date"]))? date('Y-m-d h:i A', $ticket["transfer_date"]) : ""); ?></td>
                        <td><?= $ticket["DSL"]; ?></td>
                        <td><?= $ticket["Area Code"]; ?></td>
                        <td><?= $ticket['Exchange']; ?></td>
                        
                        <td><?= $ticket["Frame"]; ?></td>
                        <td><?= $ticket["Dslam"]; ?></td>
                        <td><?= $ticket["Card"]; ?></td>
                        <td><?= $ticket["Port"]; ?></td>
                        <td><?= $ticket["Category"]; ?></td>
                        <td><a href="<?= base_url('index.php/tickets/edit_ticket?ticket_id='.$ticket["Ticket"])?>"><?= $ticket["Ticket"]; ?></a></td>
                        <td><?php if (in_array($report_parameters['id'], $mv_reports_ids)) { echo $ticket["mv_count"]; } else { echo $ticket["IU Count"]; } ?></td>
                        <td><?= $ticket["Activation Date"]; ?></td>
                        <td><?php  if($ticket["universal"]  == 0 ){ echo "NO";} elseif($ticket["universal"]  == 1 ) {echo "Yes";} ?></td>
                        <td><?= $ticket["platform"]; ?></td>
                        <td><?= $ticket["Priority"]; ?></td>
                        <td><?= $ticket["custom_field_43"]; ?></td>
                        <td><?php if ($ticket["FCC"] == '1'):
										echo "True";
									elseif ($ticket["FCC"] == '0'):
										echo "FALSE";
									endif; ?></td>
                        <?php if ($report_group_id == 20): ?>
                            <td><?= ((!empty($ticket["sla_date"]))? date('Y-m-d h:i A', $ticket["sla_date"]) : ""); ?></td>
                        <?php endif; ?>
                        <?php if ($report_id == '1' OR $report_id == '2' OR $report_id == '4' OR $report_id == '5'): ?>
                            <td><?php
                                $keys = null;
								$keys = array_search($ticket["Ticket"], array_column($AllFCCIds, 'item_id'));
                                if($keys || $keys === 0) echo $AllFCCIds[$keys]['return_id'];
                                ?></td>
                        <?php endif; ?>
                        <?php if ($report_id == '7' OR $report_id == '8' OR $report_id == '11'): ?>
                            <td><?= ((!empty($ticket["scheduled_date"]))? date('Y/m/d h:i A', $ticket["scheduled_date"]) : ""); ?></td>
                        <?php endif; ?>
                        <td></td>
                        <td><a href='#' target='myWindow' onclick='OpenPopUpWindow("<?= base_url('index.php/logs/core_log/get_all_ticket_logs?ticket_id='.$ticket["Ticket"])?>");
                                return false;'><?= lang('reports:view_all_updates'); ?></a> |
                            <a href='#' data-toggle='modal' data-target='#myModal' onclick='show_template_modal(<?= $report_id ?>, <?=$ticket["Ticket"]?>, <?= $ticket["Account Number"]?>,this);
                                return false;'><?= lang('reports:comment'); ?></a> |
                            <a href='' target=myWindow onclick='OpenPopUpWindow("<?= $this->config->item('tts_url') ?>index.php?controller=app_oneorzeroreportmanager_main&subcontroller=app_oneorzeroreportmanager_manage&option=log_Speed&type_id=<?= $old_report_id ?>&id=<?= $ticket["Ticket"] ?>&account=<?= $ticket["Account Number"] ?>");
                                return false;' ><?= lang('reports:log_at_speed'); ?></a> |
                            <?php if ($old_report_id == '14567'): ?>
                                <a href='' target=myWindow onclick='OpenPopUpWindow("<?= $this->config->item('tts_url') ?>index.php?controller=item_management_main&subcontroller=item_management_manage&option=fcc_form&itemID=<?= $ticket["Ticket"] ?>");
                                    return false;' ><?= lang('reports:send_fcc_note'); ?></a> |
                            <?php else: ?>
                                <a href='' target=myWindow onclick='OpenPopUpWindow("<?= $this->config->item('tts_url') ?>index.php?controller=item_management_main&subcontroller=app_oneorzeroreportmanager_manage&option=sendTech&type_id=<?= $old_report_id ?>&id=<?= $ticket["Ticket"] ?>");
                                    return false;' ><?= lang('reports:sms_technician'); ?></a> |
                            <?php endif; ?>
                            <a href='#' onclick="get_last_log('<?php echo $ticket["Ticket"]; ?>', this);
                                return false;"><?= lang('reports:last_log_message'); ?></a>
                        </td>
                        <td><?= $ticket["custom_field_15"]; ?></td>
                        <td>
                            <?php echo form_checkbox('action[]', $ticket['Ticket'], FALSE, "class='checkBoxClass' id='action[]' ") ?>
                        </td>
                    </tr>
                <?php
                endforeach;
            endif;
            ?>
            </tbody>
        </table>

        <?php if (isset($links)) { ?>
                <?php echo $links ?>
		<?php } ?>
    </div>
</div>

<div class="col-lg-8">
    <div class="control-group">
        <div class="controls">
            <input type="hidden" value="<?= $report_id ?>" id="hidden_report_id" name="hidden_report_id">
            <?= form_submit(array('id' => 'update', 'name' => 'update', 'value' => 'Update', 'class' => 'btn-primary btn-lg')) ?>
        </div>
    </div>
</div>
<input type="hidden" value="<?= $get_group_supporters_url ?>" id="ajax_get_group_supporters" name="ajax_get_group_supporters">
<input type="hidden" value="<?= $get_ticket_last_log_url ?>" id="ajax_get_ticket_last_log" name="ajax_get_ticket_last_log">
<input type="hidden" value="<?= $get_ticket_last_log_url ?>" id="ajax_get_ticket_last_log" name="ajax_get_ticket_last_log">
<input type="hidden" value="<?= $get_group_statuses_url ?>" id="ajax_get_group_statuses" name="ajax_get_group_statuses">
<input type="hidden" value="<?= $report_group_id ?>" id="report_group_id" name="report_group_id">

<?= form_close() ?>

<?php $this->load->view('templates/partials/template_modal', array('templates' => $report_templates, 'user_roles' => $user_roles, 'get_template_url' => $get_template_url, 'ticket_apply_template_url' => $ticket_apply_template_url));?>
