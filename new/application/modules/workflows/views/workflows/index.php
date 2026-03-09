<?php
if($this->session->flashdata("success")){  echo "<div class='alert alert-success'> " .  $this->session->flashdata("success")  . "  </div> "; }
//platform dropdown list
$platform_values = array();
$platform_values[''] = '';
foreach ($platforms as $platform) {
    $platform_values[$platform['menu_value']] = $platform['menu_value'];
}

//group dropdown list
$group_values = array();
$group_values[''] = '';
foreach ($groups as $group) {
    $group_values[$group->group_id] = $group->group_name;
}

// This URL using in ajax file 
$ajax_url_data = array(
        'type'  => 'hidden',
        'name'  => 'ajax_url',
        'id'    => 'ajax_url',
        'value' => $ajax_url,
);
echo form_input($ajax_url_data);
//uri_string()
echo form_open('workflows/update_checked');?>
<?php if (validation_errors()): ?>
<div class="alert alert-danger">
	<?=validation_errors()?>
</div>
<?php endif;?>
<div class="well col-lg-12">
	<div class="col-lg-4">
	<?php 
		echo form_label('Platform');
		echo form_dropdown($platform_id, $platform_values);
	?>
	</div>
	<div class="col-lg-4">
	<?php 
		echo form_label('From Group');
		echo form_dropdown($from_group, $group_values);
	?>
	</div>
	
</div>


<div id="ajax_load"></div>
<?=form_close()?>