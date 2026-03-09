<?php if(validation_errors()) : ?>
    <div class="alert alert-info">
    <?=validation_errors();?>
    </div>    
<?php endif;
$formAttributes = array('class' => 'report_search_form','autocomplete'=>'off');

echo form_open('reports/tickets_sla/get_tickets_exceed_sla', $formAttributes);

if ( ! empty($status)):
	$status_values = array();
	$status_values[0] = lang('reports:please_select');
	foreach ($status as $status_key => $status_val):
		$status_values[$status_val] = $status_val;
	endforeach;
endif;

$supporter_group_values = array('' => lang('reports:please_select'),  '20' => 'IU Maintenance', '4' => 'NOC', '23' => 'Data Center Unit - DCU', '40' => 'Maintenance Visits', '3' => 'MCU Field Support');

$DropDownAttributes = " class='formField' id='drpExch' style='height: 25px' ";

?>
<div class="control-group row">
    <?php if ( ! empty($status)): ?>
    <div class="controls col-md-2">
        <?php echo form_label(lang('reports:supporter_group') . ':', 'supporter group'); ?>
    </div>
    <div class="controls col-md-4">
        <?php echo form_dropdown('group_security', $supporter_group_values, '', $DropDownAttributes); ?>
    </div>
    <?php endif; 
    if ( ! empty($status)): ?>
    <div class="controls col-md-1">
        <?php echo form_label(lang('reports:status') . ':', 'status'); ?>
    </div>
    <div class="controls col-md-4">
        <?php echo form_dropdown('status', $status_values, '', $DropDownAttributes); ?>
    </div>
    <?php endif; ?>
</div>

<div class="control-group row">
    <div class="controls col-md-2">
        <?php
        echo form_submit('search', 'Search');
        echo form_close();
        ?>
    </div>
</div>

<?php if (!empty($reportRes)): ?>
<div class="panel-body" style="width: " >
    <h4><?= lang('index_subheading'); ?></h4>

    <div class="dataTable_wrapper">
        <table class="table table-striped table-bordered table-hover" id="dataTables-example">
            <thead>
                <tr>
                    <th><?= lang('tickets:id'); ?></th>
                    <th><?= lang('reports:status'); ?></th>
                    <th><?= lang('reports:category'); ?></th>
                    <th><?= lang('reports:sla'); ?></th>
                    

                </tr>
            </thead>
            <tbody>
                <?php foreach ($reportRes as $ticket): ?>
                        <tr class="odd gradeX">
                            <td><?= $ticket["itemId"]; ?></td>
                            <td><?= $ticket["status"]; ?></td>
                            <td><?= $ticket["problem"]; ?></td>
                            <td>
                                <?php 
                                    $sla_date = date('Y-m-d h:i:s', $ticket["slaTime"]);
                                    $CI =& get_instance();
                                    echo $controller->dateDiff($sla_date);
                                ?>
                            </td>
                        </tr>
                        <?php
                    endforeach;
                ?>
            </tbody>
        </table>
    </div>
</div>
<?php 
else :
    echo lang('reports:there_are_no_matched_results');
endif; ?>