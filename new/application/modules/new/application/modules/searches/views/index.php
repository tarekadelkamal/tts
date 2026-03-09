
<?php defined('BASEPATH') OR exit('No direct script access allowed');
if (validation_errors()):
    ?>
    <div class="alert alert-danger">
        <?= validation_errors() ?>
    </div>
    <?php
endif;
echo form_open();
?>
<div style="clear: both;"></div>
<input type="hidden" value="<?= $report_id ?>" id="hidden_report_id" name="hidden_report_id">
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
        if( ! empty($value_access_field['field_type'])):
                    if($value_access_field['field_type'] == 'multiselect'):
                        $data_form['size'] = '10';
                    endif;
                    $value_access_field['type'] = $value_access_field['field_type'];
                endif;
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
                if ($value_access_field['type'] == 'dropdown' OR $value_access_field['type'] == 'multiselect'):
            $view_values = array();
            $view_values[''] = 'Please Select';
            //$selected_val = '';
            if (!empty($$value_access_field['name'])):
                foreach ($$value_access_field['name'] as $val):
//                  switch ($value_access_field['name']):
//                  case 'custom_field_19':
//                      //$selected_val = 'ADSL';
//                      break;
//                  endswitch;
                    $view_values [$val->id] = $val->name;
                endforeach;
            endif;
            echo $form_type($data_form, $view_values, $value_access_field['selected_value']);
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
    <?php endif;?>
    </div>
    <div class="col-lg-12">
        <?php if ($view_all_last_update == 1): ?>
    <div clas="col-log-12" style="text-align: right">
        <a href="#" onclick="view_all_last_update();
                return false;" id="view_all_last_update">View All Last Update</a>
    </div>
<?php endif; ?>
        <div class="panel-body">
            <h1 class="page-header">Results</h1>
            <div class="dataTable_wrapper">
                <table class="table table-striped table-bordered table-hover" id="datatable-report">
                    <thead>
                        <tr>
<th>
            <?php
                        $count_title = count($search_result_name) ;
                        $cou = array();
            foreach ($search_result_name as $key => $val):
                           $cou[] = $val['label'];
                                    echo  $val['label'] ;
                                                                                        
            ?>
        </th>
        <th>
        <?php
                                    
            endforeach;
            echo "Action";
        ?>
        </th>
                        </tr>
                    </thead>
                    <tbody>

    <?php foreach ($search_tickets as $search_ticket): ?>
                            <tr class="odd gradeX">
                            <?php
                            $count_result = count($data_search_columns);
                            foreach ($data_search_columns as $key => $data_search_column):
//print_r($data_search_column[Count(aims_item_group_transfare.item_id)]);die;
                                $data_search_column_res = $data_search_column;
                                if ($data_search_column == 'Count(aims_item_group_transfare.item_id)') {
                                    $data_search_column_res = $data_search_column;
                                } else {
                                    $data_search_column_res = substr($data_search_column, strpos($data_search_column, '.') + 1);
                                }
                                // if ($data_search_column_res == 'custom_field_28') {
                                //     echo form_hidden('primary_mobile[' . $search_ticket['item_id'] . ']', $search_ticket["custom_field_28"]);
                                // } elseif ($data_search_column_res == 'custom_field_54') {
                                //     echo form_hidden('secandary_mobile[' . $search_ticket['item_id'] . ']', $search_ticket["custom_field_54"]);
                                // } else {
                                    ?>
                                        <td>
                                        <?php
                                        if ($data_search_column_res == 'transfareDate' OR $data_search_column_res == 'create_date' OR ( $data_search_column_res == 'custom_field_64' && $search_ticket["custom_field_64"] != '0' )) {
                                            echo htmlspecialchars(date($this->config->item('log_date_format'), $search_ticket[$data_search_column_res]), ENT_QUOTES, 'UTF-8');
                                        } elseif ($data_search_column_res == 'item_id') {
                                            ?><a href="<?= base_url('index.php/tickets/edit_ticket?ticket_id=' . htmlspecialchars($search_ticket[$data_search_column_res], ENT_QUOTES, 'UTF-8')) ?>"><?= htmlspecialchars($search_ticket[$data_search_column_res], ENT_QUOTES, 'UTF-8'); ?></a><?php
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
                                                <?php
                                            } else {
                                                echo htmlspecialchars($search_ticket[$data_search_column_res], ENT_QUOTES, 'UTF-8');
                                            }
                                            ?>
                                        </td>
                                            <?php
                                        // }
                                        ?>

                                           <?php
                                       endforeach;
                                         $add_column = count($cou) - $count_result ;
                                                        for($i=0;$i<$add_column;$i++){
                                                            if(in_array('last Log Message', $cou)){
                                                               echo "<td id='last_log_message'></td>"; 
                                                            }
                                                        }
                                       ?>
                                <td>
                                       <?php echo form_checkbox('action[]', $search_ticket['item_id'], FALSE, " id='action[]' ") ?>
                                </td>
                            </tr>
                                       <?php
                                   endforeach;
                                   ?>
                    </tbody>
                </table>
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
<input type="hidden" value="<?= $get_group_statuses_url ?>" id="ajax_get_group_statuses" name="ajax_get_group_statuses">
<input type="hidden" value="<?= $report_group_id ?>" id="report_group_id" name="report_group_id">
<input type="hidden" value="<?= $get_ticket_last_log_url ?>" id="ajax_get_ticket_last_log" name="ajax_get_ticket_last_log">
<input type="hidden" value="<?=$get_exchange_url?>" id="ajax_exchange_url" name="ajax_exchange_url" />
<?= form_close(); ?>
<?php $this->load->view('templates/partials/template_modal', array('templates' => $report_templates, 'user_roles' => $user_roles, 'get_template_url' => $get_template_url, 'ticket_apply_template_url' => $ticket_apply_template_url));?>
