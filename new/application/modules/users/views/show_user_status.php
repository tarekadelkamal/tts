<style> 
.table_header{
    font-size: 13px;
    font-weight: bold;
    text-align: center;
}
</style>
<?php echo form_fieldset(lang('users:get_user_status'));?>
<?php echo form_open('users/show_user_status');?>
<div class="col-md-8">
    <div class="row">
        <div class="col-md-2">
        <label for="user_name"><?= lang('users:user_name')?>:</label>
            </div>
        <div class="col-md-4">
        <input type="text" name="user_name" value="<?= $user_name?>" required />
            </div>
    </div>
    <div class="row">
        <div class="col-md-2">
        <label for="user_name"><?= lang('users:user_status')?>:</label>
        </div>
        <div class="col-md-4">
        <input type="text" name="user_status" value="<?=$user_status?>" readonly/>
            </div>
    </div>
    <div class="row">
        <div class="col-md-3">
        <input type="submit" class="btn-md btn-primary" name="get_user_status" value="<?php echo lang('users:user_status');?>" />
            </div>
    </div>
</div>
<?php echo form_close();?>
<?php echo form_fieldset_close();?>
<br/>
<?php echo form_fieldset(lang('users:upload_excel_sheet'));?>
<?php echo form_open_multipart('users/show_user_status');?>
    <div class="col-md-8">
        <div class="row">
        <div><?php echo lang('users:upload_file_instructions_for_show_user_status')?></div>
        <br/>
        <input type="file" name="users_file" size="20" accept=".csv" id="users_file" required />
        </div>
        <br/><br/>
        <div class="row">
        <input type="submit" class="btn-md btn-primary" name="upload_button" value="<?php echo lang('users:upload');?>" />
        </div>
    </div>
<?php echo form_close();?>
<?php echo form_fieldset_close();?>
<?php if(sizeof($excel_result) > 0 ): ?>

      <table class="table table-bordered" id="table_user_status">
				<thead class="thead-inverse">
                <tr>
                <th class="table_header" colspan="5"><?php echo $file_name." ".lang('users:number_of_rows')."(<span style='color:red;font-weight:bold;font-size:14px'>".sizeof($excel_result)."</span>)"?></th>
                </tr>
					<tr>
                        <th class="table_header"><?=lang('users:number');?></th>
                    	<th class="table_header"><?=lang('users:user_name');?></th>
						<th class="table_header"><?=lang('users:result');?></th>
                    </tr>
                </thead>
            	<tbody>
            	<?php 
	            	  foreach($excel_result as $key=>$user): ?>
						    <tr class="odd gradeX">
                            <td style="text-align: center"><?=($key-1)?></td>
							<td style="text-align: center"><?=$user['user_name']?></td>
							<td class="<?= (($user['result'] == 'Active')?'success':'danger') ?>" style="text-align: center"><?=$user['result']?></td>
						</tr>
				<?php 
					endforeach;
                    ?>
                </tbody>
            </table>
<?php endif;?>
