<style>
.table_header{
    font-size: 13px;
    font-weight: bold;
    text-align: center;
}
</style>
<?php echo form_open_multipart('permissions/admin/add/add_permission',array('id'=>'add_permission'));?>
    <div class="col-md-8">
        <div class="row">
        <div><?php echo lang('permissions:upload_instructions_add_permission')?></div>
        <br/>
        <input type="file" name="users_file" size="20" accept=".csv" id="users_file" required />
        </div>
        <br/><br/>
        <div class="row">
        <input type="submit" class="btn-md btn-primary" name="upload_button" value="<?php echo lang('permissions:upload');?>" />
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
	                        <th class="table_header"><?='ID';?></th>
	                    	<th class="table_header"><?='User Name';?></th>
							<th class="table_header"><?='Link Name';?></th>
							<th class="table_header"><?='Result';?></th>
						<th class="table_header"><?='Message';?></th>
	                    </tr>
	                </thead>
	            	<tbody>
	            	<?php 
		            	  foreach($excel_result as $key=>$permission): ?>
							    <tr class="odd gradeX">
	                            <td><?=($key-1)?></td>
								<td><?=$permission['user_name']?></td>
								<td><?=$permission['rule_name']?></td>
								<td class="<?= (($permission['result'] == 'Succeed')?'success':'danger') ?>"><?=$permission['result']?></td>
								<td><?=$permission['msg']?></td>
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