<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<style>
.panel-body{
	
}
#page-wrapper{
	border: 1px solid #d3c3c3;
    margin-top: 38px;
    border-radius: 10px;
	padding:0;
}
.container-fluid{
	padding-left:0;
	
}
.navbar-default sidebar{
	    margin-top: 37px;
}
.panel-heading{
	all:initial;
}
.panel panel-info{
	all:initial;
	
}
.panel-info{
	    border-color: #ffffff;
		background-color:#fbfbfa;
}
.panel-body{
	all:initial;
	
}
.page-header{
	all:initial;
}
.get_data_botton{
	background-color:#ffffff00;
}
.table-title{
	border: 0px !important;
    font-size: 14px !important;
    color: #f20000 !important;
    padding: 10px 0px 10px 0px !important;
    height: auto !important; 
    font-weight: normal !important;
    text-indent: inherit !important;
}
#datatable-report_wrapper{
	    margin-top: 25px;
}
.head_table{
	    background-color: #EA3232;
    color: #FFF;
}
.sidebar{
	    margin-top: 35px;
}
.adsl_color_row{
	    background-color: #ffe3e0;
}
.col-lg-3 {
	width: 30%;
}
form .col-lg-3 select
{
	width:65%;
}
.hide{
	display:none;
}
.show{
	display:table-row-group;
}
form .col-lg-3  select{
	margin-left:20px;
}
.change_to{
	margin-left: 20px;
}
</style>
<?php if (validation_errors()): ?>
    <div class="alert alert-danger" style="background-color: #f2dede; border-color: #ebccd1; color: #a94442; padding: 15px; margin-bottom: 20px; border: 1px solid transparent; border-radius: 4px;">
        <?= validation_errors() ?>
    </div>
<?php endif; ?>

<?php echo form_open('', array('method' => 'get', 'style' => 'margin-bottom: 20px;')); ?>

<div style="clear: both;"></div>

<h1 style=" border-bottom: 2px solid #e7e7e7; padding: 8px 30px; font-size: 18px; color: #333;">
    <?php echo form_label('Filter By:', '', array('style' => 'color: #2176CE')); ?>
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
				/*echo "<pre>";
				print_r($get_access_fields);
				echo "</pre>";
				die('oki');*/
    foreach ($get_access_fields as $value_access_field):
				if($value_access_field['label'] == "Ticket Manager")
				{
					$value_access_field['label'] = "Manager";
				}
				if($value_access_field['label'] == "DSL Exchange")
				{
					$value_access_field['label'] = "Exchange";
				}
				if($value_access_field['label'] == "Ticket Category")
				{
					$value_access_field['label'] = "Category";
				}
				if($value_access_field['label'] == "Platform")
				{
					$value_access_field['label'] = "Product";
				}
        $data_form = array(
            'name' => $value_access_field['name'],
            'id' => (!empty($value_access_field['field_id'])) ? $value_access_field['field_id'] : $value_access_field['name'],
            'value' => $this->form_validation->set_value($value_access_field['name']),
            //'class' => 'form-control', 
            //'style' => 'margin-bottom: 10px; padding: 8px; width: 100%; border: 1px solid #ccc;'
        );

        if ($value_access_field['name'] == 'type_id') {
            $data_form['disabled'] = 'disabled';
        }

        $form_type = 'form_' . $value_access_field['type'];

        foreach ($groups as $group) {
            $group_values[$group->group_id] = $group->group_name;
        }

        $NOC_category_values[''] = '';
        foreach ($NOC_categories as $NOC_category) {
            $NOC_category_values[$NOC_category->menu_value] = $NOC_category->menu_value;
        }
        ?>

        <div class="col-lg-3 " style="padding: 10px;">
            <?php
            echo form_label($value_access_field['label'], '', array('style' => ''));

            if ($value_access_field['type'] == 'dropdown'):
                $view_values = array();
                $view_values[''] = 'Please Select...';
                $selected_val = '';

                if (!empty($$value_access_field['name'])):
				
                    foreach ($$value_access_field['name'] as $val):
                        switch ($value_access_field['name']):
                            case 'custom_field_19':
                                break;
                        endswitch;
                        $view_values[$val->id] = $val->name;
                    endforeach;
                endif;

                echo $form_type($data_form, $view_values, $selected_val);

            else:
                echo $form_type($data_form);
            endif;
            ?>
        </div>

    <?php endforeach; ?>

    <div class="col-lg-12 panel get_data_botton">
        <?= form_submit(array('id' => 'submit', 'value' => 'Get Data', 'class' => 'btn btn-default')) ?>
    </div>

    <?= form_close() ?>

<?php endif; ?>

<?php if (isset($search_tickets)): ?>

    <?php echo form_open('tickets/tickets/bulk_update_ticket'); ?>

    <div class="col-lg-8">
        <div style="clear: both;"></div>
        <h1 style="color: #2176CE; border-bottom: 2px solid #e7e7e7; padding: 8px 30px; font-size: 18px; margin-bottom:20px;">
		 
            <?php echo form_label('Update Option:'); ?>
        </h1>

        <div class="row">
            <div class="form-group col-lg-4">
                <?php
                echo form_label(lang('reports:group') . ": ", 'drpGroup');
                $groupDropDownAttributes = " class='change_to' id='drpGroup' onChange='get_supporters(this);get_group_statues(this," . $report_group_id . ", \"" . $selected_platform . "\")' required ";
                echo form_dropdown('group_security', $group_values, '', $groupDropDownAttributes);
                ?>
            </div>

            <div class="form-group col-lg-4">
                <?php
                echo form_label(lang('reports:status') . ": ", 'status');
                $statusDropDownAttributes = " class='change_to' id='status' required ";
                echo form_dropdown('custom_field_3', $all_status , '', $statusDropDownAttributes);
                ?>
            </div>
        </div> 
 
        <div class="row">
            <div class="form-group col-lg-10">
                <?php
                echo form_label(lang('reports:comment') . ": ", 'status');
                $commentDropDownAttributes = " class='change_to' id='comment' style='width:30%;' ";
                echo form_input('comment', '', $commentDropDownAttributes);
                ?>
            </div>
        </div>
 
    </div>

    <div class="col-lg-12">
        <div class="panel-body">
            <h1 class="page-header table-title">Total Selected Tickets : <?php echo count($search_tickets); ?> ( <button id="toggletable" style="color:blue;" type="button" onclick="toggletablebudy()" >Show \ Hide </button> Tickets)</h1>
            <div class="dataTable_wrapper" style="">
                <table class="table table-striped table-bordered table-hover" id="datatable-report">
                    <thead>
                        <tr class="head_table">
                            <?php
                            $reports_ids = array(14, 19, 15, 16, 18);
							
                            foreach ($search_result_name as $val):
                                echo "<th>";
                                echo $val['label'];

                                if (in_array($report_id, $reports_ids) && $val['label'] == "Group Count") {
                                    echo "<th>";
                                    echo "Last Log Message";
                                    echo "</th>";
                                }

                                echo "</th>";
                            endforeach;

                            echo "<th>";
                            echo "Action" . form_checkbox('check_all', "", FALSE, "id='fcc_check_all'");
                            echo "</th>";
                            ?>
                        </tr>
                    </thead>
                    <tbody id="tableBody" class="">
                        <?php
                        $platform_cat = '';
						$arr = array();
						$arr_data = array();
						 foreach($search_tickets as $key => $val)
						 {
							
							 foreach($val as $ky => $vl)
							 {
							 
								 if($ky == "count(`aims_item_group_transfare`.`toGroupid`)")
								 {
									$arr_data['log_supporter_sequence'] = $vl;
									unset($ky);
								 }
								  $arr_data[$ky] = $vl;
							 }
							 $arr[$key] =  $arr_data;
						 }
						/*echo "<pre>";		
						print_r($arr);  
						echo "</pre>";die; */ 
                        foreach ($arr as $search_ticket):
                            $count = count($search_result_name) - 1;
                            $colspan_count = count($search_result_name) + 1;

                            if ($platform_cat != $search_ticket['custom_field_19'] && $report_id == 17) {
                                echo "<tr><td colspan='" . $colspan_count . "' style='color:#f20000'>";
                                echo form_label($search_ticket['custom_field_19']);
                                echo "</td><td style='display:none'>Platform</td>";

                                for ($i = 0; $i < $count; $i++) {
                                    echo "<td style='display:none'></td>";
                                }

                                echo "</tr>";
                            }

                            $platform_cat = $search_ticket['custom_field_19'];
                            ?>
							 
						<?php$color = ''// if($search_ticket['custom_field_19'] == "ADSL"){ $color = "adsl_color_row";} ?>
                            <tr class="odd gradeX <?= $color ?>">
                                <?php
							     ///[17] => msan_hostname
								//[18] => msan_tedata_ip
								/* echo "<pre>";
								 print_r($data_search_columns);
								 echo "</pre>";
								 die;*/
                                foreach ($data_search_columns as $key => $data_search_column):
								/*if($key == 17  OR $key == 18 )
								{
									if($data_search_column['msan_hostname']  or $data_search_column['msan_tedata_ip'] )
									{
										continue;
									}
								}*/
                                    if (in_array($report_id, $reports_ids) && $data_search_column == "aims_items.core_log_updated") {
                                        echo "<td></td>";
                                    }

                                    $data_search_column_res = $data_search_column;

                                    if ($data_search_column == 'Count(aims_item_group_transfare.item_id)') {
                                        $data_search_column_res = $data_search_column;
                                    } else {
                                        $data_search_column_res = substr($data_search_column, strpos($data_search_column, '.') + 1);
                                    }

                                    echo form_hidden('primary_mobile[' . $search_ticket['item_id'] . ']', $search_ticket["custom_field_28"]);
                                    echo form_hidden('secandary_mobile[' . $search_ticket['item_id'] . ']', $search_ticket["custom_field_54"]);

                                    ?>
                                    <td>
                                        <?php
                                        if ($data_search_column_res == 'custom_field_67') {
                                            echo $search_ticket['FCC_ID'];
                                        }

                                        if ($search_ticket["ClosedByTeamLead"] == '2') {
                                            $search_ticket["ClosedByTeamLead"] = 'N';
                                        } elseif ($search_ticket["ClosedByTeamLead"] == '1') {
                                            $search_ticket["ClosedByTeamLead"] = 'Y';
                                        }

                                        if (in_array($data_search_column_res, ['transfareDate', 'custom_field_7', 'create_date']) || ($data_search_column_res == 'custom_field_64' && $search_ticket["custom_field_64"] != '0')) {
                                            echo htmlspecialchars(date($this->config->item('log_date_format'), $search_ticket[$data_search_column_res]), ENT_QUOTES, 'UTF-8');
                                        } elseif ($data_search_column_res == 'item_id') {
                                            ?>
                                            <a href="<?= base_url('index.php/tickets/edit_ticket?ticket_id=' . htmlspecialchars($search_ticket[$data_search_column_res], ENT_QUOTES, 'UTF-8')) ?>">
                                                <?= htmlspecialchars($search_ticket[$data_search_column_res], ENT_QUOTES, 'UTF-8'); ?>
                                            </a>
                                            <?php
                                        } elseif ($data_search_column_res == 'toGroupId') { 
                                            echo $search_ticket['Group Count'];
                                        } elseif ($data_search_column_res == 'core_log_updated') {
                                            ?>
                                            <a href='#' target='myWindow' onclick='OpenPopUpWindow("<?= base_url('index.php/logs/core_log/get_all_ticket_logs?ticket_id=' . $search_ticket['item_id']) ?>");
                                                    return false;'><?= lang('reports:view_all_updates'); ?></a> |
                                            <a href='#' data-toggle='modal' data-target='#myModal' onclick='show_template_modal(1, <?= $search_ticket['item_id'] ?>, <?= $search_ticket['custom_field_22'] ?>, this); return false;'><?= lang('reports:comment'); ?></a> |
                                            <a href='' target=myWindow onclick='OpenPopUpWindow("<?= $this->config->item('tts_url') ?>index.php?controller=app_oneorzeroreportmanager_main&subcontroller=app_oneorzeroreportmanager_manage&option=log_Speed&type_id=<?= $old_report_id ?>&id=<?= $search_ticket['item_id'] ?>&account=<?= $search_ticket['custom_field_22'] ?>"); return false;'><?= lang('reports:log_at_speed'); ?></a> |
                                            <a href='' target=myWindow onclick='OpenPopUpWindow("<?= $this->config->item('tts_url') ?>index.php?controller=item_management_main&subcontroller=app_oneorzeroreportmanager_manage&option=sendTech&type_id=<?= $old_report_id ?>&id=<?= $search_ticket['item_id'] ?>"); return false;'><?= lang('reports:sms_technician'); ?></a>
                                            <?php if (in_array($report_id, $reports_ids)): ?>
                                                <a href='#' onclick="get_last_log('<?= $search_ticket['item_id'] ?>', this); return false;">last_log_message</a>
                                            <?php endif; ?>
                                            <?php
                                        } else {
                                            echo htmlspecialchars($search_ticket[$data_search_column_res], ENT_QUOTES, 'UTF-8');
                                        }
                                        ?>
                                    </td>
                                <?php  endforeach; ?>

                                <td>
                                    <?= form_checkbox('action[]', $search_ticket['item_id'], FALSE, " id='action[]' ") ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <?php if (isset($links)) {
                    echo $links;
                } ?>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="control-group">
            <div class="controls">
                <input type="hidden" value="<?= $report_id ?>" id="hidden_report_id" name="hidden_report_id">
                <?= form_submit(array('id' => 'update', 'name' => 'update', 'value' => 'Update', 'class' => 'btn-primary btn-lg')); ?>
             </div>
        </div>
    </div>

    <?= form_close() ?>
<?php endif; ?>
 
<input type="hidden" value="<?= $get_group_supporters_url ?>" id="ajax_get_group_supporters" name="ajax_get_group_supporters">
<input type="hidden" value="<?= $get_ticket_last_log_url ?>" id="ajax_get_ticket_last_log" name="ajax_get_ticket_last_log">
<input type="hidden" value="<?= $get_group_statuses_url ?>" id="ajax_get_group_statuses" name="ajax_get_group_statuses">
<input type="hidden" value="<?= $report_group_id ?>" id="report_group_id" name="report_group_id">

<?= $this->load->view('templates/partials/template_modal', array('templates' => $report_templates, 'user_roles' => $user_roles, 'get_template_url' => $get_template_url, 'ticket_apply_template_url' => $ticket_apply_template_url)); ?>

<script>
function toggletablebudy()
{
	var tabletoggle = document.getElementById("tableBody");
	if(tabletoggle.style.display === "none")
	{
		tabletoggle.style.display = '';
	}else{
		tabletoggle.style.display = 'none';
	}
}
</script>