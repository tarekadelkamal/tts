<?php




if($this->session->flashdata("success")){  echo "<div class='alert alert-success'> " .  $this->session->flashdata("success")  . "  </div> "; }

//group dropdown list
$group_values = array();
$group_values[''] = '';
foreach ($groups as $group) {
    $group_values[$group->group_id] = $group->group_name;
}

//reports dropdown list
$report_values = array();
$report_values[''] = '';
foreach ($reports as $report) {
    $report_values[$report->id] = $report->name;
}


$ajax_url =  $this->config->item('base_url') . "searches/admin/Report_parameter/show";
// This URL using in ajax file
$ajax_url_data = array(
    'type'  => 'hidden',
    'name'  => 'ajax_url',
    'id'    => 'ajax_url',
    'value' => $ajax_url,
);
echo form_input($ajax_url_data);
//uri_string()
echo form_open($this->config->item('base_url') ."searches/admin/Report_parameter/save");?>
    <div class="well col-lg-12">
        <?=lang('workflows:introduction_create')?>
    </div>
<?php if (validation_errors()): ?>
    <div class="alert alert-danger">
        <?=validation_errors()?>
    </div>
<?php endif;?>
            <?php
            echo form_label('From Group');
            echo form_dropdown($from_group, $group_values, null , 'id="from_group" , name="group"' );
            
            
             echo form_label('Reports');
             echo form_dropdown(null, $report_values, null , 'id="report" , name="report"' );
            ?>
             <div id="ajax_load"></div>
        </div>

    </div>

<?php  echo form_close()  ?>