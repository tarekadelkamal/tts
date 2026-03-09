<style>
.table_header{
    font-size: 13px;
    font-weight: bold;
    text-align: center;
}
</style>
<?php echo form_open_multipart('pops/pops_sla_bulk_update',array('id'=>'pops_sla_update_form'));?>
    <div class="col-md-8">
        <div class="row">
        <div><?php echo lang('pops:upload_instructions')?></div>
        <br/>
        <input type="file" name="pops_file" size="20" accept=".csv" id="pops_file" required />
        </div>
        <br/><br/>
        <div class="row">
        <input type="submit" class="btn-md btn-primary" name="upload_button" value="<?php echo lang('pops:upload');?>" />
        </div>
    </div>
<?php echo form_close();?>

<?php if(sizeof($excel_result) > 0 ): ?>

      <table class="table table-bordered">
				<thead class="thead-inverse">
                <tr>
                <th class="table_header" colspan="4"><?php echo $file_name." ".lang('pops:result')?></th>
                </tr>
					<tr>
                    	<th class="table_header"><?=lang('pops:pop_id');?></th>
						<th class="table_header"><?=lang('pops:pop_sla');?></th>
						<th class="table_header"><?=lang('pops:result');?></th>
						<th class="table_header"><?=lang('pops:message');?></th>
                    </tr>
                </thead>
            	<tbody>
            	<?php 
	            	  foreach($excel_result as $pop): ?>
						    <tr class="odd gradeX">
							<td><?=$pop['popId']?></td>
							<td><?=$pop['sla']?></td>
							<td class="<?= (($pop['result'] == 'Succeed')?'success':'danger') ?>"><?=$pop['result']?></td>
							<td><?=$pop['msg']?></td>
						</tr>
				<?php 
					endforeach;
                    ?>
                </tbody>
            </table>
<?php endif;?>