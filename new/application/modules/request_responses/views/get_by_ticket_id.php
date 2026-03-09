<?php
	$service = array();
	foreach ($services as $key => $value) {
        $service[$value[id]] = $value[name];
    }
?>
<?php echo form_open_multipart('request_responses/get_request_response_by_ticket_id',array('id'=>'get_request_response_by_ticket_id'));?>
<div class="control-group row">
	<div class="controls col-md-3">
	    <?php echo form_label(lang('Request_respons:ticket_id')).":"?>
	    <?php echo form_input('ticket_id', $ticket_id,"class='form-control' id='ticket_id' ");?>
	</div>
	<div class="controls col-md-3">
	    <?php echo form_label(lang('Request_respons:service_name')).":"?>
	    <?php echo form_dropdown('service_name', $service, "class='form-control' id = 'service_name'");?>
	</div>
</div>

<div class="control-group row" >
	<div class="controls col-md-3">
	    <br />
	    <?php echo form_submit('search', lang('Request_respons:search'), "class='btn-lg' id = 'search'")?>

	</div>
</div>
<?php echo form_close();?>
<?php if(sizeof($requests_responses) > 0 ): ?>
	<div class="panel-body">
	    <p><?= lang('index_subheading'); ?></p>
	    <div class="dataTable_wrapper">
	      <table class="table table-striped table-bordered table-hover" id="datatable-report">
	            <thead>
	                <tr>
	                    <th><?= lang('Request_respons:id'); ?></th>
	                    <th><?= lang('Request_respons:services_logs_id'); ?></th>
	                    <th><?= lang('Request_respons:service_request'); ?></th>
	                    <th><?= lang('Request_respons:service_response'); ?></th>
	                    <th><?= lang('Request_respons:log_type'); ?></th>
	                    <th><?= lang('Request_respons:created'); ?></th>
	                </tr>
	            </thead>
	            <tbody>
	                <?php
	                if (!empty($requests_responses)):
	                    foreach ($requests_responses as $request_response):
	                        ?>
	                        <tr class="odd gradeX">
	                            <td><?= $request_response['id']; ?></td>
	                            <td><?= $request_response['services_logs_id']; ?></td>
	                            <td><?= htmlspecialchars($request_response['service_request'], ENT_QUOTES, 'UTF-8'); ?></td>
	                            <td><?= htmlspecialchars($request_response['service_response'], ENT_QUOTES, 'UTF-8'); ?></td>
	                            <td><?= (($request_response['log_type'] == '1') ? 'Success' : 'Fail'); ?></td>
	                            <td><?= htmlspecialchars(date($this->config->item('log_date_format'), $request_response['created']), ENT_QUOTES, 'UTF-8'); ?></td>
	                        </tr>
	                    <?php endforeach;
	                endif;
	                ?>
	            </tbody>
	        </table>
	    </div>
	</div>		
	
<?php endif;?>