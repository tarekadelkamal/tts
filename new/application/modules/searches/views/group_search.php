<?php
$ajax_problems_url = array(
    'type' => 'hidden',
    'name' => 'ajax_problems_url',
    'id' => 'ajax_problems_url',
    'value' => $ajax_problems_url,
);
echo form_input($ajax_problems_url);
$platform_values['Please Select'] = 'Please Select';
foreach ($platforms as $platform) {
        $platform_values[$platform['platform']] = $platform['platform'];
    }
$status_values[''] = 'Please Select';
foreach ($statuses as $status) {
        $status_values[$status->menu_value] = $status->menu_value;
    }
$yes_or_no_values[''] = '';
$yes_or_no_values['No'] = 'No';
$yes_or_no_values['Yes'] = 'Yes';
//print_r($status_values);die("view");
    echo form_open('searches/group_search/index');
    ?>
<div class="controls col-md-1">
    <?php echo form_label('Platform'); ?>
</div>
<div class="controls col-md-2">
    <?php 
    $platformDropDownAttributes = " class='form-control' id='custom_field_19' ";
	echo form_dropdown('custom_field_19', $platform_values, '', $platformDropDownAttributes);
	?>
</div>
<div class="controls col-md-1">
    <?php echo form_label('Problem'); ?>
</div>
<div class="controls col-md-2">
    <?php 
    $problemDropDownAttributes = " class='form-control' id='custom_field_18' ";
	echo form_dropdown('custom_field_18', '', '', $problemDropDownAttributes);
	?>
</div>
<div class="controls col-md-1">
    <?php echo form_label('Status'); ?>
</div>
<div class="controls col-md-2">
    <?php 
    $statusDropDownAttributes = " class='form-control' id='custom_field_3' ";
	echo form_dropdown('custom_field_3', $status_values, '', $statusDropDownAttributes);
	?>
</div>
<div class="controls col-md-1">
    <?php echo form_label('Is business'); ?>
</div>
<div class="controls col-md-2">
    <?php 
    $businessDropDownAttributes = " class='form-control' id='custom_field_5' ";
	echo form_dropdown('custom_field_5', $yes_or_no_values, '', $businessDropDownAttributes);
	?>
</div>
<div class="controls col-md-1">
    <?php echo form_label('Is Platinum?'); ?>
</div>
<div class="controls col-md-2">
    <?php 
    $platinumDropDownAttributes = " class='form-control' id='custom_field_23' ";
	echo form_dropdown('custom_field_23', $yes_or_no_values, '', $platinumDropDownAttributes);
	?>
</div>
<div class="col-lg-12 panel">
<?= form_submit(array('id' => 'submit', 'name' => 'submit','value' => 'Search', 'class' => 'btn btn-default')) ?>
</div>
<?= form_close() ?>
<?php if (isset($tickets)): ?>
	<div class="panel-body">
    <p><?= lang('index_subheading'); ?></p>
    <div id="infoMessage"><?= validation_errors(); ?></div>
    <div class="dataTable_wrapper">
        <table class="table table-striped table-bordered table-hover" id="datatable-report">
            <thead>
                <tr>
                    <th><?= 'ID'; ?></th>
                    <th><?= 'Ticket Title'; ?></th>
                    <th><?= 'Platform'; ?></th>
                    <th><?= 'Problem'; ?></th>
                    <th><?= 'Date Created'; ?></th>
                    <th><?= 'Status'; ?></th>
                    <th><?= 'DSL Exchange'; ?></th>
                    <th><?= 'Product Phone'; ?></th>
                    <th><?= 'Area Code'; ?></th>
                    <th><?= 'Is Platinum?'; ?></th>
                    <th><?= 'User Name'; ?></th>
                    <th><?= 'Mobile'; ?></th>
                    <th><?= 'Account Number'; ?></th>
                    <th><?= 'Manage'; ?></th>
                </tr>
            </thead>
            <tbody>
                <?php
                    foreach ($tickets as $ticket):
                        ?>
                        <tr class="odd gradeX">
                        	<td><a href="<?= base_url('index.php/tickets/edit_ticket?ticket_id=' . htmlspecialchars($ticket['item_id'], ENT_QUOTES, ENT_QUOTES, 'UTF-8')) ?>"><?= htmlspecialchars($ticket['item_id'], ENT_QUOTES, 'UTF-8'); ?></a></td>
                            <td><?= htmlspecialchars($ticket['item_title'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?= htmlspecialchars($ticket['custom_field_19'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?= htmlspecialchars($ticket['custom_field_18'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?= htmlspecialchars(date($this->config->item('log_date_format'), $ticket['create_date']), ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?= htmlspecialchars($ticket['custom_field_3'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?= htmlspecialchars($ticket['custom_field_31'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?= htmlspecialchars($ticket['custom_field_25'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?= htmlspecialchars($ticket['areacode'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?= htmlspecialchars($ticket['custom_field_23'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?= htmlspecialchars($ticket['custom_field_45'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?= htmlspecialchars($ticket['custom_field_28'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?= htmlspecialchars($ticket['custom_field_22'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td>
                            	<a href='#' target='myWindow' onclick='OpenPopUpWindow("<?= base_url('index.php/logs/core_log/get_all_ticket_logs?ticket_id=' . htmlspecialchars($ticket['item_id'], ENT_QUOTES, ENT_QUOTES, 'UTF-8')) ?>");
                                                        return false;'><?= 'Logs'; ?></a> -
                                <a href='#' target='myWindow' onclick='OpenPopUpWindow("<?= base_url('index.php/tickets/attach_file/attach?ticket_id=' . $ticket['item_id']) ?>");
                                                        return false;'><?= 'Attachments'; ?></a> -
                                <a href='' target='myWindow' onclick='OpenPopUpWindow("<?= $this->config->item('tts_url') ?>index.php?controller=app_oneorzeroreportmanager_main&subcontroller=app_oneorzeroreportmanager_manage&option=log_Speed&type_id=<?= $old_report_id ?>&id=<?= $ticket['item_id'] ?>&account=<?= $ticket['custom_field_22'] ?>");
                                                        return false;' ><?= 'log_at_speed'; ?></a> 
                            </td>
                        </tr>
                    <?php endforeach;
                ?>
            </tbody>
        </table>
    </div>
</div>
</div>
<?php endif; ?>
   