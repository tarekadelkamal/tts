<?php defined('BASEPATH') OR exit('No direct script access allowed');?> 
	<p><?php echo lang('index_subheading');?></p>
	<div id="infoMessage"><?=validation_errors(); ?></div>
		<div class="dataTable_wrapper">
			<table class="table table-striped table-bordered table-hover" id="dataTables-example">
				<thead>
					<tr>
                    	<th><?=lang('tickets:id');?></th>
						<th><?=lang('tickets:title');?></th>
						<th><?=lang('tickets:created_on');?></th>
						<th><?=lang('tickets:transfer_date');?></th>
						<th><?=lang('tickets:product');?></th>
						<th><?=lang('tickets:category');?></th>
						<th><?=lang('tickets:status');?></th>
						<th><?=lang('tickets:product_phone');?></th>
						<th><?=lang('tickets:exchange');?></th>
						<th><?=lang('tickets:manage');?></th>
						<?php if ( $follow_up == TRUE):?>
						<th><?=lang('tickets:follow_up');?></th>
						<?php endif;?>
                    </tr>
                </thead>
            	<tbody>
            	<?php
            	if ( ! empty($results)):
	            	foreach ($results as $result): ?>
						<tr class="odd gradeX">
							<td><?=anchor(base_url('index.php/tickets/edit_ticket?ticket_id='.$result->item_id), htmlspecialchars($result->item_id,ENT_QUOTES,'UTF-8'), 
							array('target' => '_blank'));?></td>
							<td><?=htmlspecialchars($result->item_title,ENT_QUOTES,'UTF-8');?></td>
							<td><?=htmlspecialchars(date($this->config->item('log_date_format'), $result->create_date),ENT_QUOTES,'UTF-8');?></td>
							<td><?=htmlspecialchars(date($this->config->item('log_date_format'), $result->transfareDate),ENT_QUOTES,'UTF-8');?></td>
							<td><?=htmlspecialchars($result->custom_field_19,ENT_QUOTES,'UTF-8');?></td>
							<td><?=htmlspecialchars($result->custom_field_18,ENT_QUOTES,'UTF-8');?></td>
							<td><?=htmlspecialchars($result->custom_field_3,ENT_QUOTES,'UTF-8');?></td>
							<td><?=htmlspecialchars($result->custom_field_25,ENT_QUOTES,'UTF-8');?></td>
							<td><?=htmlspecialchars($result->custom_field_31,ENT_QUOTES,'UTF-8');?></td>
							<td><?php
									echo anchor(base_url("index.php/tickets/attach_file/attach?ticket_id=" . $result->item_id), lang('tickets:attachments')); 
									echo '-'.anchor_popup(base_url('index.php/logs/core_log/get_all_ticket_logs?ticket_id='.$result->item_id.'&log_entry=1'), lang('tickets:logs'), $popup_atts);
									//echo anchor($this->config->item('tts_url').'index.php?controller=item_management_main&subcontroller=item_management_manage&option=show_attachments&item_id='.$result->item_id, lang('tickets:attachments')); 
									//echo '-'.anchor_popup($this->config->item('tts_url').'index.php?controller=item_management_main&subcontroller=item_management_manage&option=log_entry&item_id='.$result->item_id, lang('tickets:logs'), $popup_atts);
								?>
							</td>
							<?php if ( $follow_up == TRUE):?>
							<td>
							<?php
							$follow_up_date = $result->custom_field_35;
							if(!empty($follow_up_date) && is_numeric($follow_up_date)){
								$follow_up_date = date('Y/m/d g:i A',$follow_up_date);
							}
							?>
							<?=htmlspecialchars($follow_up_date,ENT_QUOTES,'UTF-8');?>
							</td>
							<?php endif;?>
						</tr>
					<?php
					endforeach;
				endif;
				?>
                </tbody>
            </table>
        </div>
    </div>