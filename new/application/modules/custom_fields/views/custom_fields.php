<?php
/**
 * Created by PhpStorm.
 * User: Tarek.Kamaleldin
 * Date: 5/15/2018
 * Time: 12:57 PM
 */

 
if($this->session->flashdata("success")){  echo "<div class='alert alert-success'> " .  $this->session->flashdata("success")  . "  </div> "; }

//platform dropdown list
$platform_values = array();
$platform_values[''] = '';
foreach ($platforms as $platform) {
    $platform_values[$platform['id']] = $platform['platform'];
}

//group dropdown list
$group_values = array();
$group_values[''] = '';
foreach ($groups as $group) {
    $group_values[$group->group_id] = $group->group_name;
}

echo form_open('custom_fields/add_new');?>
<?php if (validation_errors()): ?>
    <div class="alert alert-danger">
        <?=validation_errors()?>
    </div>
<?php endif; ?>
    <div class="well col-lg-12">
        <div class="col-lg-4">
            <?php
                echo form_label('Platform');
                echo form_dropdown(array("name"=> "platform", "id" => "platform_id"), $platform_values);
            ?>
        </div>
        <div class="col-lg-4">
            <?php
                echo form_label('From Group');
                echo form_dropdown(array("name"=>"group", "id" => "from_group" ), $group_values);
            ?>
        </div>
    </div>

    <div id="ajax_load"></div>
<?=form_close()?>