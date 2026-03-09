<?php
//group dropdown list
$group_values = array();
$group_values[''] = '';
foreach ($groups as $group) {
    $group_values[$group->group_id] = $group->group_name;
}
echo form_open('');?>
<?php if (validation_errors()): ?>
<div class="alert alert-danger">
	<?=validation_errors()?>
</div>
<?php endif;?>
<div class="well col-lg-12">
	<div class="col-lg-4">
	<?php 
		echo form_label('Group');
		echo form_dropdown($group_id, $group_values);
	?>
	</div>
	<div class="col-lg-4">
	<?php 
		echo form_label('Same As Group');
		echo form_dropdown($same_as_group, $group_values);
	?>
	</div>
</div>

<?=form_submit("submit" , "submit");?>
<?=form_close()?>