<?php defined('BASEPATH') OR exit('No direct script access allowed');
if (validation_errors()):
    ?>
    <div class="alert alert-danger">
        <?= validation_errors() ?>
    </div>
    <?php
endif;
echo form_open('',array('method'=>'get'));
?>



<div style="clear: both;"></div>
<h1>
    <?php echo form_label('Filter By:'); ?>
</h1>


<?php
$ajax_pops_url = array(
    'type' => 'hidden',
    'name' => 'ajax_pops_url',
    'id' => 'ajax_pops_url',
    'value' => $ajax_pops_url,
);
echo form_input($ajax_pops_url);


$ajax_problems_url = array(
    'type' => 'hidden',
    'name' => 'ajax_problems_url',
    'id' => 'ajax_problems_url',
    'value' => $ajax_problems_url,
);
echo form_input($ajax_problems_url);

if ($get_access_fields):


    foreach ($get_access_fields as $value_access_field):
        $data_form = array(
            'name' => $value_access_field['name'],
            'id' => (!empty($value_access_field['field_id'])) ? $value_access_field['field_id'] : $value_access_field['name'],
            'value' => $this->form_validation->set_value($value_access_field['name']),
            'class' => 'form-control'
        );
        ($value_access_field['name'] == 'type_id') ? $data_form['disabled'] = 'disabled' : '';
        $form_type = 'form_' . $value_access_field['type'];
        foreach ($groups as $group) {
            $group_values[$group->group_id] = $group->group_name;
        }
        $NOC_category_values[''] = '';
        foreach ($NOC_categories as $NOC_category) {
            $NOC_category_values[$NOC_category->menu_value] = $NOC_category->menu_value;
        }
        ?>
        <div class="col-lg-3">
        <?php
        echo form_label($value_access_field['label']);
        if ($value_access_field['type'] == 'dropdown'):
            $view_values = array();
            $view_values[''] = '';
            $selected_val = '';
            if (!empty($$value_access_field['name'])):
                foreach ($$value_access_field['name'] as $val):
                    switch ($value_access_field['name']):
                        case 'custom_field_19':
                            //$selected_val = 'ADSL';
                            break;
                    endswitch;
                    $view_values [$val->id] = $val->name;
                endforeach;
            endif;
            echo $form_type($data_form, $view_values, $selected_val);
        else:
            echo $form_type($data_form);
        endif;
        ?>
        </div>
            <?php
        endforeach;
        ?>


    <div class="col-lg-12 panel">
    <?= form_submit(array('id' => 'submit', 'value' => 'Search', 'class' => 'btn btn-default')) ?>
    </div>

    <?= form_close() ?>
<?php endif; ?>
<?php if (isset($search_tickets)): ?>
    <?php
    echo form_open('tickets/tickets/bulk_update_ticket');
    ?>
    <div class="col-lg-8">

        <div style="clear: both;"></div>
        <h1>
    <?php echo form_label('Update Option:'); ?>
        </h1>
        <div class="row">
            <div class="form-group col-lg-4" >
    <?php
    echo form_label(lang('reports:group') . ": ", 'drpGroup');
    $groupDropDownAttributes = " class='form-control' id='drpGroup' onChange='get_supporters(this);get_group_statues(this," . $report_group_id . ", \"" . $selected_platform . "\")' required ";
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
            <div class="form-group col-lg-4">
    <?php
    echo form_label(lang('reports:comment') . ": ", 'status');
    $commentDropDownAttributes = " class='form-control' id='comment' ";
    echo form_input('comment', '', $commentDropDownAttributes);
    ?>
            </div>
        </div>
    <?php if ($report_id == '17'): ?>
            <div class="row">
                <div class="form-group col-lg-4" >
        <?php
        echo form_label("NOC Category: ", 'NOC Category');
        $noc_categoryAttributes = " class='form-control' id='noc_category' ";
        echo form_dropdown('noc_category', $NOC_category_values, '', $noc_categoryAttributes);
        ?>
                </div>
            </div>
    <?php endif; ?>
    </div>
    <div class="col-lg-12">
        <div class="panel-body">
            <h1 class="page-header">Results</h1>
            <div class="dataTable_wrapper">
                <table class="table table-striped table-bordered table-hover" id="datatable-report">
                    <thead>
                        <tr>
    <?php
    $reports_ids = array(14,19,15,16,18);
	
    foreach ($search_result_name as $val):
       // if (array_key_exists($val['name'], $search_tickets[0])):
            echo "<th>";
            echo $val['label'];
            
            if(in_array($report_id, $reports_ids)  && $val['label'] == "Group Count" ){
                 echo "<th>";
                 echo "Last Log Message";
                 echo "</th>";
            }
       // endif;
                ?>
                                </th>
                                <?php
                            endforeach;
							?>
							
							<?php
                            echo "<th>";
                            if(  $_SESSION['access_role_id'] == 1){
                            echo "Action".form_checkbox('check_all',"", FALSE, "id='fcc_check_all'");
                            }
                            ?>
                            </th>
                           
                        </tr>
                    </thead>
                    <tbody>

    <?php 
    $platform_cat = '';
	//echo "<tr style='background-color:SteelBlue'>";echo form_label($search_ticket[custom_field_19]); echo "</th>";echo "</br>";
	//print_r($data_search_columns);die;
	foreach ($search_tickets as $key=>$search_ticket):
	$count = count($search_result_name)-1;
	
	
	$colspan_count = count($search_result_name)+1;
	if($platform_cat != $search_ticket[custom_field_19] && $report_id==17)
	{
		echo "<tr><td colspan='".$colspan_count."' style='color:SteelBlue'>";echo form_label($search_ticket[custom_field_19]);echo " </td><td style='display:none'>Platform</td>"; 
		
		for($i=0;$i<$count;$i++){
			echo "<td style='display:none'></td>";	
		}
		echo "</tr>";
	} 
	$platform_cat = $search_ticket[custom_field_19];?>
	
                            <tr class="odd gradeX">
                            <?php
                            
                            foreach ($data_search_columns as $key => $data_search_column):
								
                                if(in_array($report_id, $reports_ids)  &&  $data_search_column == "aims_items.core_log_updated" ){
                                    echo "<td>";
                                    
                                    echo "</td>";
                                }
//                              echo "<pre>";
//                                print_r($search_ticket);
//                            echo "</pre>";
//print_r($data_search_column[Count(aims_item_group_transfare.item_id)]);die;
                                $data_search_column_res = $data_search_column;
								
                                if ($data_search_column == 'Count(aims_item_group_transfare.item_id)') {
                                    $data_search_column_res = $data_search_column;
                                } else {
                                    $data_search_column_res = substr($data_search_column, strpos($data_search_column, '.') + 1);
                                }
								echo form_hidden('primary_mobile[' . $search_ticket['item_id'] . ']', $search_ticket["custom_field_28"]);
                                echo form_hidden('secandary_mobile[' . $search_ticket['item_id'] . ']', $search_ticket["custom_field_54"]);
								if ($data_search_column_res == 'custom_field_28') {
                                    //echo form_hidden('primary_mobile[' . $search_ticket['item_id'] . ']', $search_ticket["custom_field_28"]);
                                } elseif ($data_search_column_res == 'custom_field_54') {
                                    //echo form_hidden('secandary_mobile[' . $search_ticket['item_id'] . ']', $search_ticket["custom_field_54"]);
                                } else {
                                    ?>
                               
                                        <td>
										
                                        <?php
                                         if ($data_search_column_res == 'custom_field_67' ) {
                                            echo  $search_ticket['FCC_ID'];
                                        }
										 if($search_ticket["ClosedByTeamLead"] == '2')
											{
												$search_ticket["ClosedByTeamLead"]='N';
											}
											elseif ($search_ticket["ClosedByTeamLead"]=='1'){
												$search_ticket["ClosedByTeamLead"] = 'Y';
											}
                                        if ($data_search_column_res == 'transfareDate' OR $data_search_column_res == 'custom_field_7' OR $data_search_column_res == 'create_date' OR ( $data_search_column_res == 'custom_field_64' && $search_ticket["custom_field_64"] != '0' )) {
                                            echo htmlspecialchars(date($this->config->item('log_date_format'), $search_ticket[$data_search_column_res]), ENT_QUOTES, 'UTF-8');
                                        } elseif ($data_search_column_res == 'item_id') {
                                            ?><a href="<?= base_url('index.php/tickets/edit_ticket?ticket_id=' . htmlspecialchars($search_ticket[$data_search_column_res], ENT_QUOTES, 'UTF-8')) ?>"><?= htmlspecialchars($search_ticket[$data_search_column_res], ENT_QUOTES, 'UTF-8'); ?></a><?php
                                        } elseif ($data_search_column_res == 'toGroupId') {
                                            echo $search_ticket['Group Count'];
                                            
                                        } elseif ($data_search_column_res == 'core_log_updated') {
                                            ?>
                                                <a href='#' target='myWindow' onclick='OpenPopUpWindow("<?= base_url('index.php/logs/core_log/get_all_ticket_logs?ticket_id=' . $search_ticket['item_id']) ?>");
                                                        return false;'><?= lang('reports:view_all_updates'); ?></a> |
                                                <a href='#' data-toggle='modal' data-target='#myModal' onclick='show_template_modal(<?= '1' ?>, <?= $search_ticket['item_id'] ?>, <?= $search_ticket['custom_field_22'] ?>, this);
                                                        return false;'><?= lang('reports:comment'); ?></a> |
                                                <a href='' target=myWindow onclick='OpenPopUpWindow("<?= $this->config->item('tts_url') ?>index.php?controller=app_oneorzeroreportmanager_main&subcontroller=app_oneorzeroreportmanager_manage&option=log_Speed&type_id=<?= $old_report_id ?>&id=<?= $search_ticket['item_id'] ?>&account=<?= $search_ticket['custom_field_22'] ?>");
                                                        return false;' ><?= lang('reports:log_at_speed'); ?></a> |
                                                <a href='' target=myWindow onclick='OpenPopUpWindow("<?= $this->config->item('tts_url') ?>index.php?controller=item_management_main&subcontroller=app_oneorzeroreportmanager_manage&option=sendTech&type_id=<?= $old_report_id ?>&id=<?= $search_ticket['item_id'] ?>");
                                                        return false;' ><?= lang('reports:sms_technician'); ?></a> 
                                                      <?php if(in_array($report_id, $reports_ids)){   ?>
                                                        <a href='#' onclick="get_last_log('<?php echo $search_ticket['item_id'] ?>', this);
                                                            return false;">last_log_message</a>
                                                <?php
                                                      }
                                            } else {
                                                echo htmlspecialchars($search_ticket[$data_search_column_res], ENT_QUOTES, 'UTF-8');
                                            }
                                            ?>
                                        </td>
                                            <?php
                                        }
                                        ?>

                                           <?php
                                       endforeach;
                                       
                                       ?>
                                <td>
                                       <?php echo form_checkbox('action[]', $search_ticket['item_id'], FALSE, " id='action[]' class='perm' ") ?>
                                </td>
                            </tr>
                                       <?php
                                   endforeach;
                                   ?>
                    </tbody>
                </table>
                <?php if (isset($links)) { ?>
					<?php echo $links ?>
				<?php } ?>
            </div>
        </div>
    </div>
    <!-- /.panel-body -->
    <div class="col-lg-8">
        <div class="control-group">
            <div class="controls">
                <input type="hidden" value="<?= $report_id ?>" id="hidden_report_id" name="hidden_report_id">
                            <?php
                            echo form_submit(array('id' => 'update', 'name' => 'update', 'value' => 'Update', 'class' => 'btn-primary btn-lg'));
                            echo form_submit(array('id' => 'sms_button', 'name' => 'sms_button', 'value' => 'Send Bulk SMS', 'class' => 'btn-primary btn-lg'))
                            ?>
            </div>
        </div>
    </div>
    </div>
<?php endif; ?>

<input type="hidden" value="<?= $get_group_supporters_url ?>" id="ajax_get_group_supporters" name="ajax_get_group_supporters">
<input type="hidden" value="<?= $get_ticket_last_log_url ?>" id="ajax_get_ticket_last_log" name="ajax_get_ticket_last_log">
<input type="hidden" value="<?= $get_group_statuses_url ?>" id="ajax_get_group_statuses" name="ajax_get_group_statuses">
<input type="hidden" value="<?= $report_group_id ?>" id="report_group_id" name="report_group_id">
<?= form_close() ?>
<?php $this->load->view('templates/partials/template_modal', array('templates' => $report_templates, 'user_roles' => $user_roles, 'get_template_url' => $get_template_url, 'ticket_apply_template_url' => $ticket_apply_template_url)); ?>
