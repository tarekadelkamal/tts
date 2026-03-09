<style>
.table_header{
    font-size: 13px;
    font-weight: bold;
    text-align: center;
}
</style>
<?php echo form_open_multipart('users/bulk_remove_user_from_groups',array('id'=>'bulk_remove_user_from_groups'));?>
    <div class="col-md-8">
        <div class="row">
        <div><?php echo lang('users:upload_file_instructions_for_remove_groups')?></div>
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

      <table class="table table-bordered">
				<thead class="thead-inverse">
                <tr>
                <th class="table_header" colspan="5"><?php echo $file_name." ".lang('users:number_of_rows')."(<span style='color:red;font-weight:bold;font-size:14px'>".sizeof($excel_result)."</span>)"?></th>
                </tr>
					<tr>
                        <th class="table_header"><?=lang('users:number');?></th>
                    	<th class="table_header"><?=lang('users:user_name');?></th>
						<th class="table_header"><?='groups';?></th>
						<th class="table_header"><?=lang('users:result');?></th>
						<th class="table_header"><?=lang('users:message');?></th>
                    </tr>
                </thead>
            	<tbody>
            	<?php 
	            	  foreach($excel_result as $key=>$user): ?>
						    <tr class="odd gradeX">
                            <td><?=($key-1)?></td>
							<td><?=$user['user_name']?></td>
							<td><?=$user['groups']?></td>
							<td class="<?= (($user['result'] == 'Succeed')?'success':'danger') ?>"><?=$user['result']?></td>
							<td><?=$user['msg']?></td>
						</tr>
				<?php 
					endforeach;
                    ?>
                </tbody>
            </table>
<?php endif;?> 