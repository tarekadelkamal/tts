<?php
echo validation_errors('<div class="alert alert-warning">', '</div>');
$formAttributes = array('class' => 'report_search_form','autocomplete'=>'off','method'=>'get');
echo form_open('reports/get_report_search_form/'.$report_id,  $formAttributes);
//report parameters
//echo form_hidden('hidden_group_id', $report_parameters['group_id']);
//echo form_hidden('hidden_status', $report_parameters['status']);
//echo form_hidden('hidden_SDM', $report_parameters['SDM']);
//echo form_hidden('hidden_FCC', $report_parameters['FCC']);
echo form_hidden('hidden_report_id', $report_parameters['id']);

$zoneDropDownAttributes = " class='formField' id='zones' onChange='getZonePops(this)' ";

$zone_values[''] = lang('reports:please_select');
foreach ($zones as $zone)
{
    $zone_values[$zone->Id] = $zone->zone;
}
$exchange_values = array();
if (sizeof($exchanges) > 0)
{
    $exchange_values[0] = lang('reports:please_select');
    foreach ($exchanges as $exchange)
    {
        $exchange_values[$exchange->POPId] = $exchange->POPName;
    }
}
$exchDropDownAttributes = " class='formField' id='drpExch' style='height: 235px' ";

if ( ! empty($status)):
	$status_values = array();
	$status_values[0] = lang('reports:please_select');
	foreach ($status as $status_key => $status_val):
		$status_values[$status_val] = $status_val;
	endforeach;
endif;
$statusDropDownAttributes = " class='formField' id='drpExch' style='height: 150px' ";

//platform
if (sizeof($platforms) > 0) {
    foreach ($platforms as $platform) {
        $platform_values[$platform['menu_value']] = $platform['menu_value'];
    }
}

$platformDropDownAttributes = " class='formField' id='platform' ";
?>
<div class="control-group row">
    <?php if (sizeof($platform) > 0) { ?>
        <div class="controls col-md-1">
            <?php echo form_label(lang('reports:platform') . ':', 'platform'); ?>
        </div>
        <div class="controls col-md-2">
            <?php echo form_multiselect('platform[]', $platform_values, $selected_platform, $platformDropDownAttributes); ?>
        </div>
    <?php } ?>
    <div class="controls col-md-1">
        <?php echo form_label(lang('reports:filter_by') . ':', 'drpFilter'); ?>
    </div>
    <div class="controls col-md-2">
        <?php echo form_dropdown('drpFilter', $zone_values, $selected_zone, $zoneDropDownAttributes); ?>
    </div>
</div>
<div class="control-group row">
    <div class="controls col-md-1">
        <?php echo form_label(lang('reports:exchange') . ':', 'drpExch'); ?>
    </div>
    <div class="controls col-md-5">
        <?php echo form_multiselect('drpExch[]', $exchange_values, $selected_exchanges, $exchDropDownAttributes); ?>
    </div>
    <?php if ( ! empty($status)): ?>
    <div class="controls col-md-2">
        <?php echo form_label(lang('reports:status') . ':', 'status'); ?>
    </div>
    <div class="controls col-md-5">
        <?php echo form_multiselect('status[]', $status_values, $selected_statuses, $statusDropDownAttributes); ?>
    </div>
    <?php endif; ?>
</div>

<div class="control-group row">
    <div class="controls col-md-2">
        <?php
        echo form_hidden('reportId', 5);
        echo form_submit('search', 'Search');
        echo form_close();
        ?>
    </div>
</div>
<input type="hidden" value="<?=$get_exchange_url?>" id="ajax_exchange_url" name="ajax_exchange_url">
