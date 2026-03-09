<style>
.table_header{
    font-size: 13px;
    font-weight: bold;
    text-align: center;
}
</style> 
<?php echo form_open_multipart('permissions/admin/Change_priority_users/add_remove_users_to_change_priority',array('id'=>'add_remove_users_to_change_priority'));?>
    <div class="col-md-8">
        <div class="row">
        <div><?php echo lang('permissions:upload_file_instructions_for_change_priority')?></div>
        <br/>
        <input type="file" name="users_file" size="20" accept=".csv" id="users_file"  />
        </div>
        <br/><br/>
        <div class="row">
        	<input type="submit" class="btn-md btn-primary" name="list_users" value="<?php echo lang('permissions:list_users');?>" />
        <input type="submit" class="btn-md btn-primary" name="upload_button" value="<?php echo lang('permissions:upload');?>" />
        </div>
    </div>
<?php echo form_close();?>

<?php if(sizeof($excel_result) > 0 ): ?>

      <table class="table table-bordered">
				<thead class="thead-inverse">
                <tr>
                <th class="table_header" colspan="5"><?php echo $file_name." ".lang('permissions:number_of_rows')."(<span style='color:red;font-weight:bold;font-size:14px'>".sizeof($excel_result)."</span>)"?></th>
                </tr>
					<tr>
                        <th class="table_header"><?=lang('permissions:number');?></th>
                    	<th class="table_header"><?=lang('permissions:user_name');?></th>
						<th class="table_header"><?=lang('permissions:status');?></th>
						<th class="table_header"><?=lang('permissions:result');?></th>
						<th class="table_header"><?=lang('permissions:message');?></th>
                    </tr>
                </thead>
            	<tbody>
            	<?php 
	            	  foreach($excel_result as $key=>$user): ?>
						    <tr class="odd gradeX">
                            <td><?=($key-1)?></td>
							<td><?=$user['user_name']?></td>
							<td><?=  (($user['active'] == '1')?'Active':'In-Active') ?></td>
							<td class="<?= (($user['result'] == 'Succeed')?'success':'danger') ?>"><?=$user['result']?></td>
							<td><?=$user['msg']?></td>
						</tr>
				<?php 
					endforeach;
                    ?>
                </tbody>
            </table>
<?php endif;?>
<?php 
if(isset($list_users) ): ?> 

      <table class="table table-bordered">
				<thead class="thead-inverse">
                
					<tr>
						<th class="table_header"><?=lang('permissions:user_id');?></th>
                    	<th class="table_header"><?=lang('permissions:user_name');?></th>
						<th class="table_header"><?=lang('permissions:status');?></th>
                    </tr>
                </thead>
            	<tbody>
            	<?php 
            	
	            	  foreach($list_users as $key=>$user): ?>
						    <tr class="odd gradeX">
						    <td><?=$user['user_id']?></td>
							<td><?=$user['user_name']?></td>
							<td><?=  (($user['active'] == '1')?'Active':'In-Active') ?></td>
						</tr>
				<?php 
					endforeach;
                    ?>
                </tbody>
            </table>
<?php endif;?>