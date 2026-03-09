<?php

    if($search_type == "")
    {
        $search_type = "to_all_group";
    }

	// Fetch all groups
	if (isset($all_groups)) {
		$view_groups = array();
		foreach ($all_groups as $group) {
			$view_groups[$group -> group_id] = $group -> group_name;
		}
	}
	
	// Fetch all Status
	if (isset($all_status)) {
		$view_status = array();
		$view_status[''] = 'All';
		$js_platform = '';
		foreach ($all_status as $single_status) {
			$view_status[$single_status -> menu_value] = $single_status -> menu_value;
		}
	}

	// Fetch all zones
	if (isset($zones)) {
		$view_zones = array();
		$view_zones[''] = 'All';
		$js_problem_type = '';
		foreach ($zones as $zone_single) {
			$view_zones[$zone_single -> Id] = $zone_single -> zone;
		}
	}

    // Fetch all platforms
	if (isset($platforms)) {
		$view_platforms = array();
		$view_platforms[''] = 'All';
		$js_platforms = 'onchange="get_platform_problem(this)" id="platform"';
		foreach ($platforms as $platform_single) {
            $view_platforms[$platform_single['menu_value']] = $platform_single['menu_value'];
		}
	}

    //problems list
    $view_problems = array();
    $js_problems = 'id="problem" style="display:none"';
	
	$attributes = array('class' => '', 'id' => 'myform');
	echo form_open('reports/reports_info/no_of_transferred_tickets', $attributes);
	
	?>
<div class="container">
<div style="clear:both; color:red; font-size:150px"><?php echo validation_errors(); ?></div>

<div class="control-group row">
    <div class="controls col-md-4">
        <?php echo form_fieldset(lang('reports:search_criteria'));?>
    </div>
</div>

<div class="control-group row">
        <div class="controls col-md-3">
            <?php echo form_radio('search_type', 'to_all_group', (($search_type == 'to_all_group')?TRUE:FALSE),'class="search_type" required ');?>
            <?php echo form_label(lang('reports:from_my_group(s)_to_all_groups')).":";?>
        </div>
        <div class="controls col-md-3">
            <?php echo form_label(lang('reports:start_date')).":"?>
            <?php echo form_input('start_date', $start_date," class='some_class' id='start_date' readonly='readonly' ");?>
        </div>
    <div class="controls col-md-3">
        <?php echo form_label(lang('reports:status')).":";?>
        <?php echo form_dropdown('status', $view_status, $status, $js_platform);?>

    </div>
    <div class="controls col-md-3">
        <?php echo form_label(lang('reports:platform')).":"?>
        <?php echo form_dropdown('platform', $view_platforms, $platform, $js_platforms);?>
    </div>
</div>

<div class="control-group row">
    <div class="controls col-md-3">
        <?php echo form_radio('search_type', 'to_my_group', (($search_type == 'to_my_group')?TRUE:FALSE), 'class="search_type"');?>
        <?php echo form_label(lang('reports:from_all_groups_to_my_group(s)')).":";?>
    </div>
    <div class="controls col-md-3">
        <?php echo form_label(lang('reports:end_date')).":"?>
        <?php echo form_input('end_date', $end_date," class='some_class' id='end_date' readonly='readonly' ");?>
    </div>
    <div class="controls col-md-3">
        <?php echo form_label(lang('reports:zones')).":"?>
        <?php echo form_dropdown('zone', $view_zones, $zone);?>
    </div>
    <div class="controls col-md-3">
        <?php echo form_label(lang('reports:problem'),'problem_id', array('id' => 'problem_label', 'style' => 'display:none;')).":"?>
        <?php echo form_dropdown('problem', $view_problems, '', $js_problems);?>
    </div>
</div>

<div class="control-group row">
    <div class="controls col-md-4">
        <?php echo form_radio('search_type', 'one_to_one', (($search_type == 'one_to_one')?TRUE:FALSE), 'class="search_type"');?>
        <?php echo form_label(lang('reports:from_one_group_to_another_group')).":";?>
    </div>
    <br />
    <div class="row col-md-12" id="one_to_one_fields" style="display: none">
        <div class="col-md-2"></div>
        <div class="controls col-md-3">
            <?php echo form_label(lang('reports:from')).":"?>
            <?php echo form_dropdown('from_group_id', $view_groups, $from_group_id);?>
        </div>
        <div class="controls col-md-3">
            <?php echo form_label(lang('reports:to')).":"?>
            <?php echo form_dropdown('to_group_id', $view_groups, $to_group_id);?>
        </div>
    </div>
</div>

    <div class="control-group row">
        <div class="controls col-md-4">
            <?php echo form_radio('search_type', 'all_to_one', (($search_type == 'all_to_one')?TRUE:FALSE), 'class="search_type"');?>
            <?php echo form_label(lang('reports:from_all_groups_to_certain_group')).":";?>
        </div>
        <div class="row col-md-12" id="all_to_one_fields" style="display: none">
            <div class="col-md-2"></div>
            <div class="controls col-md-4">
                <?php echo form_label(lang('reports:to')).":"?>
                <?php echo form_dropdown('all_to_one_group_id', $view_groups, $all_to_one_group_id);?>
            </div>
        </div>
    </div>

    <div class="control-group row">
        <div class="controls col-md-4">
            <?php echo form_radio('search_type', 'one_to_all', (($search_type == 'one_to_all')?TRUE:FALSE), 'class="search_type"');?>
            <?php echo form_label(lang('reports:from_certain_group_to_all_groups')).":";?>
        </div>
        <br />
        <div class="row col-md-12" id="one_to_all_fields" style="display: none">
            <div class="col-md-2"></div>
            <div class="controls col-md-4">
                <?php echo form_label(lang('reports:from')).":"?>
                <?php echo form_dropdown('from_group_id_to_all', $view_groups, $from_group_id_to_all);?>
            </div>
        </div>
    </div>

    <?php echo form_fieldset_close()?>

    <div class="row">
        <div class="line-sp"></div>
    </div>
    <br/>
    <div class="control-group row">
        <div class="controls col-md-4">
            <?php echo form_fieldset(lang('reports:group_by_fields'));?>
        </div>
    </div>
    <div class="control-group row">
        <div class="controls col-md-3">
            <?php echo form_label(lang('reports:group')).":";?>
            <?php echo form_dropdown('group_by_group', array(null => null, 'fromGroupId' => 'From Group', 'toGroupId' => 'To group'), $group_by_group);?>
        </div>
        <div class="controls col-md-2">
            <?php echo form_label(lang('reports:status')).":"?>
            <?php echo form_dropdown('group_by_status', array(null => null, 'status' => 'status'), $group_by_status);?>
        </div>
        <div class="controls col-md-2">
            <?php echo form_label(lang('reports:agent')).":"?>
            <?php echo form_dropdown('group_by_agent', array(null => null, 'agents' => 'agents'), $group_by_agent);?>
        </div>
        <div class="controls col-md-2">
            <?php echo form_label(lang('reports:date')).":"?>
            <?php echo form_dropdown('group_by_date', array(null => null, 'date' => 'date'), $group_by_date);?>
        </div>
        <div class="controls col-md-2">
            <?php echo form_label(lang('reports:zone')).":"?>
            <?php echo form_dropdown('group_by_zone', array(null => null, 'zone' => 'zone'), $group_by_zone);?>
        </div>
    </div>

    <div class="control-group row">
        <div class="controls col-md-3">
            <?php echo form_label(lang('reports:platform')).":";?>
            <?php echo form_dropdown('group_by_platform', array(null => null, 'platform' => 'platform'), $group_by_platform);?>
        </div>
        <div class="controls col-md-2">
            <?php echo form_label(lang('reports:problem')).":";?>
            <?php echo form_dropdown('group_by_problem', array(null => null, 'problem' => 'problem'), $group_by_problem);?>
        </div>
        <div class="controls col-md-3">
            <?php echo form_label(lang('reports:ticket_number')).":";?>
            <?php echo form_dropdown('group_by_ticket_number', array(null => null, 'ticket_number' => 'Ticket Number'), $group_by_ticket_number);?>
        </div>
    </div>

    <?php echo form_fieldset_close()?>

    <div class="control-group row" style="text-align: center">
        <br />
        <?php echo form_submit('search', lang('reports:search'), "class='btn-lg'")?>
    </div>


    <p id="container"></p>
    </div>

    <input type="hidden" value="<?=$get_platform_problem_url?>" id="ajax_platform_problem_url" name="ajax_platform_problem_url">
    <input type="hidden" value="<?=$search_type?>" id="search_type">
    <input type="hidden" value="<?=$problem?>" id="problem_value">

<div class="row">
    <div class="line-sp"></div>
</div>
<br/>
    <?php
        if (isset($table)) {
            echo $table;
        } else {
            echo lang('reports:there_are_no_matched_results');
        }
    ?>

    </div>
