<?php
$view_platforms  = array();
$view_platforms[''] = 'Please Select';
foreach ($platforms as $platform) {
        $view_platforms[$platform['platform']] = $platform['platform'];
}

$view_groups  = array();
$view_groups[''] = 'Please Select';
foreach ($groups as $group) {
        $view_groups[$group -> group_id] = $group -> group_name;
}

$view_statuses  = array();
$view_statuses[''] = 'Please Select';
foreach ($statuses as $status) {
        $view_statuses[$status -> menu_value] = $status -> menu_value;
}

$view_problems  = array();
$view_problems[''] = 'Please Select';
foreach ($problems as $problem) {
        $view_problems[$problem] = $problem;
}
$ajax_problems_url = array(
    'type' => 'hidden',
    'name' => 'ajax_problems_url',
    'id' => 'ajax_problems_url',
    'value' => $ajax_problems_url,
);
echo form_input($ajax_problems_url);
?>
<div id="infoMessage"><?=validation_errors(); ?></div>
<section class="title">
<?php if($this->router->fetch_method() == 'add'): ?>
	<h4><?php echo lang('ivr:add_title'); $button = 'Add'; ?></h4>
<?php else: ?>
	<h4><?php echo lang('ivr:edit_title'); $button = 'Edit';?></h4>
<?php endif ?>
</section>

<section class="item">
    <div class="content">
        <?php echo form_open(uri_string(), 'class="crud"') ?>
            <ul>
            <li>                
                <?php 
                    echo form_label(lang('ivr:platform')); 
                    echo form_dropdown('platform', $view_platforms, $ivr_configurations['platform'],"id='custom_field_19' ");
                ?>
            </li>
            <hr>
            <li>
                <?php 
                    echo form_label(lang('ivr:group')); 
                    echo form_dropdown('group_id', $view_groups, $ivr_configurations['group_id']);
                ?>
            </li>
            <hr>
            <li>
                <?php 
                    echo form_label(lang('ivr:status')); 
                    echo form_dropdown('status', $view_statuses, $ivr_configurations['status']);
                ?>
            </li>
            <hr>
            <li>
                <?php 
                    echo form_label(lang('ivr:problem')); 
                    echo form_dropdown('problem', $view_problems, $ivr_configurations['problem'],"id='custom_field_18' ");
                ?>
            </li>
            </ul>

            <hr>

            <div class="buttons">
                <?=form_submit(array('id' => 'submit', 'value' => $button)); ?>
            </div>
        <?php echo form_close() ?>
    </div>
</section>