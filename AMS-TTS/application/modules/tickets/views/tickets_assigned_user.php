<div class="panel-body">
	<p><?php echo lang('index_subheading');?></p>
	<div id="infoMessage"><?php echo validation_errors(); ?></div>
		<div class="dataTable_wrapper">
			<table class="table table-striped table-bordered table-hover" id="dataTables-example">
				<thead>
					<tr>
                    	<th><?php echo lang('tickets:id');?></th>
						<th><?php echo lang('tickets:customer_name');?></th>
						<th><?php echo lang('tickets:compound_name');?></th>
						<th><?php echo lang('tickets:villa_no');?></th>
						<th><?php echo lang('tickets:stb_mac_address');?></th>
						<th><?php echo lang('tickets:edit');?></th>
                    </tr>
                </thead>
            	<tbody>
            	<?php foreach ($tickets_by_user as $ticket_by_user):?>
					<tr class="odd gradeX">
						<td><?php echo anchor("tickets/edit/".$ticket_by_user->ticket_id, htmlspecialchars($ticket_by_user->ticket_id,ENT_QUOTES,'UTF-8'));?></td>
						<td><?php echo htmlspecialchars($ticket_by_user->customer_name,ENT_QUOTES,'UTF-8');?></td>
						<td><?php echo htmlspecialchars($ticket_by_user->compound_name,ENT_QUOTES,'UTF-8');?></td>
						<td><?php echo htmlspecialchars($ticket_by_user->villa_no,ENT_QUOTES,'UTF-8');?></td>
						<td><?php echo htmlspecialchars($ticket_by_user->villa_no,ENT_QUOTES,'UTF-8');?></td>
						<td><?php echo anchor("tickets/edit/".$ticket_by_user->ticket_id, 'Edit') ;?></td>
					</tr>
				<?php endforeach;?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<!-- /.panel-body -->