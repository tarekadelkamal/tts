<style>
.table_header{
    font-size: 13px;
    font-weight: bold;
    text-align: center;
}
</style>
<?php echo form_open_multipart('users/modification_bulk_users',array('id'=>'add_bulk_users_to_group'));?>
    <div class="col-md-8">
        <div class="row">
        <div><?php echo lang('users:upload_file_instructions_for_modification')?></div>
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
                        <th class="table_header"><?=lang('users:old_user_name');?></th>
                    	<th class="table_header"><?=lang('users:new_user_name');?></th>
						
                    </tr>
                </thead>
            	<tbody>
            	<?php 
	            	  foreach($excel_result as $key=>$user): ?>
						    <tr class="odd gradeX">
                            <td><?=($key-1)?></td>
							<td><?=$user['user_name']?></td>
							<td><?=$user['groups']?></td>
							
						</tr>
				<?php 
					endforeach;
                    ?>
                </tbody>
            </table>
<?php endif;?>