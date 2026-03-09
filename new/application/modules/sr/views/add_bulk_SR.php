<style>
.table_header{
    font-size: 13px;
    font-weight: bold;
    text-align: center;
}
</style>
<?php echo form_open_multipart('sr/Sr_controller/add_bulk_SR',array('id'=>'pops_sla_update_form'));?>
    <div class="col-md-8">
        <div class="row">
        <div><?php echo lang('sr:upload_instructions')?></div>
        <br/>
        <input type="file" name="sr_file" size="20" accept=".csv" id="sr_file" required />
        </div>
        <br/><br/>
        <div class="row">
        <input type="submit" class="btn-md btn-primary" name="upload_button" value="<?php echo lang('sr:upload');?>" />
        </div>
    </div>
<?php echo form_close();?>

<?php if(sizeof($excel_result) > 0 ): ?>

      <table class="table table-bordered">
				<thead class="thead-inverse">
                <tr>
                <th class="table_header" colspan="9"><?php echo $file_name." result"?></th>
                </tr>
					<tr>
                    	<th class="table_header">sr id</th>
						
						<th class="table_header">platform</th>
						<th class="table_header">from group</th>
                                                <th class="table_header">to group</th>
						<th class="table_header">status</th>
						<th class="table_header">problem</th>
                                                <th class="table_header">service type</th>
                                                <th class="table_header">result</th>
						<th class="table_header">message</th>
                    </tr>
                </thead>
            	<tbody>
            	<?php 
	            	  foreach($excel_result as $sr): ?>
						    <tr class="odd gradeX">
							<td><?=$sr['sr_id']?></td>
							<td><?=$sr['platform']?></td>
                                                        <td><?=$sr['creator_group']?></td>
							<td><?=$sr['supporter_group']?></td>
                                                        <td><?=$sr['status']?></td>
							<td><?=$sr['problem']?></td>
                                                        <td><?=$sr['service_type']?></td>
							<td class="<?= (($sr['result'] == 'succeed')?'success':'danger') ?>"><?=$sr['result']?></td>
                                                        <td>
                                                            <?php 
                                                            $st='';
                                                            foreach ($sr['msg'] as $value) {
                                                              $st.= $value." <br> ";
                                                            }
                                                           
                                                              echo $st;      
                                                            ?>
                                                        </td>
						</tr>
				<?php 
					endforeach;
                    ?>
                </tbody>
            </table>
<?php endif;?>