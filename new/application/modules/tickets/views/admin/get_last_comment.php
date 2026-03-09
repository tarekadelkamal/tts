<style>
.table_header{
    font-size: 13px;
    font-weight: bold;
    text-align: center;
}
</style>
<?php echo form_open_multipart('tickets/admin/get_bulk_last_comment/get_last_comment',array('id'=>'bulk_users_active_deactivate'));?>
    <div class="col-md-8">
        <div class="row">
        <div><?php echo lang('tickets:upload_instructions_last_comment')?></div>
        <br/>
        <input type="file" name="users_file" size="20" accept=".csv" id="users_file" required />
        </div>
        <br/><br/>
        <div class="row">
        <input type="submit" class="btn-md btn-primary" name="upload_button" value="<?php echo lang('users:upload');?>" />
        </div>
    </div>
<?php echo form_close();?>

<?php if(sizeof($excel_result) > 0 ): ?>
<div class="col-lg-12">
	<div class="panel-body">
		<div class="dataTable_wrapper">
	      <table class="table table-striped table-bordered table-hover" id="datatable-report">
					<thead>
						<tr>
	                        <th class="table_header"><?=lang('tickets:number');?></th>
	                    	<th class="table_header"><?=lang('tickets:ticket_number');?></th>
							<th class="table_header"><?=lang('tickets:user_name');?></th>
							<th class="table_header"><?=lang('tickets:last_comment');?></th>
	                    </tr>
	                </thead>
	            	<tbody>
	            	<?php 
		            	  foreach($excel_result as $key=>$comment): ?>
							    <tr class="odd gradeX">
	                            <td><?=($key-1)?></td>
								<td><?=$comment['ticket_id']?></td>
								<td><?=$comment['user_name']?></td>
								<td><?=$comment['result']?></td>
							</tr>
					<?php 
						endforeach;
	                    ?>
	                </tbody>
	            </table>
	    </div>
	 </div>
	 <input type="hidden" value="<?=uri_string()?>" id="uri_string" name="uri_string">
 </div>
<?php endif;?>