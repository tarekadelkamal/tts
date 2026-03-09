<style>
.table_header{
    font-size: 13px;
    font-weight: bold;
    text-align: center;
}
</style> 
<?php echo form_open_multipart('tickets/bulk_update/close_bulk_tickets',array('id'=>'add_bulk_tickets'));?>
    <div class="col-md-10">
        <div class="row">
        <pre><?php echo lang('tickets:close_upload_instructions')?></pre>
        <br/>
        <input type="file" name="users_file" size="20" accept=".csv" id="users_file" required />
        </div>
        <br/><br/>
        <div class="row">
        <input type="submit" class="btn-md btn-primary" name="upload_button" value="<?php echo lang('tickets:upload');?>" />
        </div>
    </div>
<?php echo form_close();?>

<?php if(sizeof($excel_result) > 0 ): ?>

      <table class="table table-bordered">
				<thead class="thead-inverse">
                <tr>
                <th class="table_header" colspan="5"><?php echo $file_name." ".lang('tickets:number_of_rows')."(<span style='color:red;font-weight:bold;font-size:14px'>".sizeof($excel_result)."</span>)"?></th>
                </tr>
					<tr>
                        <th class="table_header"><?=lang('tickets:number');?></th>
                        <th class="table_header"><?=lang('tickets:result');?></th>
						<th class="table_header"><?=lang('tickets:message');?></th>
                    	
                    </tr>
                </thead>
            	<tbody>
            	<?php 
	            	  foreach($excel_result as $key=>$user): ?>
						<tr class="odd gradeX">
                            <td><?=($key-1)?></td>
                            <td class="<?= ((stripos($user['result'], 'ss with') || $user['result'] == 'success') ? 'success' : 'danger') ?>"><?=$user['result']?></td>
							<td><?=$user['msg']?></td>
							
						</tr>
				<?php 
					endforeach;
                    ?>
                </tbody>
            </table>
<?php endif;?>