<?php



if($this->session->flashdata("success")){  echo "<div class='alert alert-success'> " .  $this->session->flashdata("success")  . "  </div> "; }

//platform dropdown list
$report_values = array();
$report_values[''] = '';
foreach ($reports as $report) {
    $report_values[$report->id] = $report->name;
}

//group dropdown list
$group_values = array();
$group_values[''] = '';
foreach ($groups as $group) {
    $group_values[$group->group_id] = $group->group_name;
}
$ajax_url =  $this->config->item('base_url') . "searches/admin/Custom_field_groups_result/show_result";
// This URL using in ajax file
$ajax_url_data = array(
    'type'  => 'hidden',
    'name'  => 'ajax_url',
    'id'    => 'ajax_url',
    'value' => $ajax_url,
);
echo form_input($ajax_url_data);
echo form_open($this->config->item('base_url') ."searches/admin/Custom_field_groups_result/save");?>
    <div class="well col-lg-12">
        <?=lang('workflows:introduction_create')?>
    </div>
<?php if (validation_errors()): ?>
    <div class="alert alert-danger">
        <?=validation_errors()?>
    </div>
<?php endif;?>
    <div class="well col-lg-12">
        <div class="col-lg-4">
            <?php
            echo form_label('Reports');
            echo form_dropdown( null, $report_values, null , 'id="report_id"  name="report"  style="border: 1px solid #d4d1d194;padding:5px;" ');
            ?>
        </div>
        
        

    <div id="ajax_load"></div>
<?php  echo form_close()  ?>